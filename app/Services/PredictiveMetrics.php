<?php

namespace App\Services;

use App\Models\User;
use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Predictive analytics for work orders, crew workload, and throughput.
 *
 * Forecasts are computed from historical work order data using plain PHP
 * and Carbon — no additional Composer packages are required.
 */
class PredictiveMetrics
{
    /**
     * @param  Collection<int, WorkOrder>  $workOrders
     */
    public function __construct(private readonly Collection $workOrders) {}

    /**
     * Build the predictive metrics for a work order query.
     */
    public static function for(Builder $query): self
    {
        return new self(
            (clone $query)
                ->select([
                    'id',
                    'status',
                    'priority',
                    'category',
                    'assigned_personnel_id',
                    'created_at',
                    'date_assigned',
                    'scheduled_at',
                    'completion_at',
                ])
                ->get(),
        );
    }

    /**
     * Average cycle days (raise to complete) by category and priority.
     *
     * @return array<string, float|null>
     */
    public function averageCycleByCategoryAndPriority(): array
    {
        $result = [];

        foreach ($this->workOrders->where('status', WorkOrder::STATUS_COMPLETED) as $workOrder) {
            if ($workOrder->created_at === null || $workOrder->completion_at === null) {
                continue;
            }

            $key = ($workOrder->category ?? 'general') . '|' . $workOrder->priority;
            $days = (int) $workOrder->created_at->diffInDays($workOrder->completion_at, true);

            $result[$key][] = $days;
        }

        foreach ($result as $key => $days) {
            $result[$key] = round(array_sum($days) / count($days), 1);
        }

        return $result;
    }

    /**
     * Open work orders at risk of missing their scheduled date.
     *
     * @return list<array{workOrder: WorkOrder, risk: string, score: float, daysElapsed: int, projectedCompletion: Carbon|null}>
     */
    public function overdueRisk(): array
    {
        $averages = $this->averageCycleByCategoryAndPriority();
        $risks = [];

        foreach ($this->workOrders->where('status', '!=', WorkOrder::STATUS_COMPLETED) as $workOrder) {
            if ($workOrder->scheduled_at === null) {
                continue;
            }

            $startedAt = $workOrder->date_assigned ?? $workOrder->created_at;
            if ($startedAt === null) {
                continue;
            }

            $daysElapsed = (int) $startedAt->diffInDays(now(), true);
            $key = ($workOrder->category ?? 'general') . '|' . $workOrder->priority;
            $avgCycle = $averages[$key] ?? null;

            $score = $avgCycle !== null ? $daysElapsed / $avgCycle : 0;

            $risk = $score >= 0.8 ? 'high' : ($score >= 0.5 ? 'medium' : 'low');

            $projected = $avgCycle !== null
                ? $startedAt->copy()->addDays((int) round($avgCycle))
                : null;

            $risks[] = [
                'workOrder' => $workOrder,
                'risk' => $risk,
                'score' => round($score, 2),
                'daysElapsed' => $daysElapsed,
                'projectedCompletion' => $projected,
            ];
        }

        usort($risks, fn (array $a, array $b) => $b['score'] <=> $a['score']);

        return $risks;
    }

    /**
     * Predicted completion date for a work order that is in progress.
     */
    public function predictedCompletion(WorkOrder $workOrder): ?Carbon
    {
        if ($workOrder->status !== WorkOrder::STATUS_IN_PROGRESS || $workOrder->created_at === null) {
            return null;
        }

        $averages = $this->averageCycleByCategoryAndPriority();
        $key = ($workOrder->category ?? 'general') . '|' . $workOrder->priority;
        $avgCycle = $averages[$key] ?? null;

        if ($avgCycle === null) {
            return null;
        }

        return $workOrder->created_at->copy()->addDays((int) round($avgCycle));
    }

    /**
     * Crew capacity forecast per active field personnel.
     *
     * @return list<array{personnel: User, openCount: int, weeklyCapacity: float, projectedLoad: float, status: string}>
     */
    public function crewCapacityForecast(Collection $personnel): array
    {
        $completedByPerson = $this->workOrders
            ->where('status', WorkOrder::STATUS_COMPLETED)
            ->groupBy('assigned_personnel_id');

        $weeksActive = $this->weeksActive();

        $forecast = [];

        foreach ($personnel as $person) {
            $openCount = $this->workOrders
                ->where('assigned_personnel_id', $person->id)
                ->where('status', '!=', WorkOrder::STATUS_COMPLETED)
                ->count();

            $completed = $completedByPerson->get($person->id, collect())->count();
            $weeks = $weeksActive[$person->id] ?? 1;
            $weeklyCapacity = $weeks > 0 ? round($completed / $weeks, 1) : 0;
            $projectedLoad = round($openCount - $weeklyCapacity, 1);

            $status = $projectedLoad > 2 ? 'overloaded' : ($projectedLoad > 0 ? 'at_capacity' : 'available');

            $forecast[] = [
                'personnel' => $person,
                'openCount' => $openCount,
                'weeklyCapacity' => $weeklyCapacity,
                'projectedLoad' => $projectedLoad,
                'status' => $status,
            ];
        }

        usort($forecast, fn (array $a, array $b) => $b['projectedLoad'] <=> $a['projectedLoad']);

        return $forecast;
    }

    /**
     * Forecasted work order completions for next week based on a linear trend
     * of the last 6 weeks.
     */
    public function forecastNextWeekCompletions(): ?int
    {
        $throughput = $this->weeklyThroughput(6);

        if (count($throughput) < 3) {
            return null;
        }

        $n = count($throughput);
        $sumX = $sumY = $sumXY = $sumX2 = 0;

        foreach ($throughput as $index => $week) {
            $sumX += $index;
            $sumY += $week['completed'];
            $sumXY += $index * $week['completed'];
            $sumX2 += $index * $index;
        }

        $denominator = $n * $sumX2 - $sumX * $sumX;

        if ($denominator === 0) {
            return null;
        }

        $slope = ($n * $sumXY - $sumX * $sumY) / $denominator;
        $intercept = ($sumY - $slope * $sumX) / $n;

        return max(0, (int) round($intercept + $slope * $n));
    }

    /**
     * Weekly work orders raised and completed (last 6 weeks).
     *
     * @return list<array{label: string, raised: int, completed: int}>
     */
    public function weeklyThroughput(int $weeks = 6): array
    {
        $currentWeek = Carbon::now()->startOfWeek();
        $firstWeek = $currentWeek->copy()->subWeeks($weeks - 1);

        $raised = [];
        $completed = [];

        for ($index = 0; $index < $weeks; $index++) {
            $raised[$index] = 0;
            $completed[$index] = 0;
        }

        foreach ($this->workOrders as $workOrder) {
            $index = $this->weekIndex($workOrder->created_at, $firstWeek, $currentWeek);
            if ($index !== null) {
                $raised[$index]++;
            }

            $index = $this->weekIndex($workOrder->completion_at, $firstWeek, $currentWeek);
            if ($index !== null) {
                $completed[$index]++;
            }
        }

        $result = [];

        for ($index = 0; $index < $weeks; $index++) {
            $result[] = [
                'label' => $firstWeek->copy()->addWeeks($index)->format('M j'),
                'raised' => $raised[$index],
                'completed' => $completed[$index],
            ];
        }

        return $result;
    }

    private function weekIndex(?Carbon $date, Carbon $firstWeek, Carbon $currentWeek): ?int
    {
        if ($date === null || $date->lt($firstWeek) || $date->gt($currentWeek->copy()->endOfWeek())) {
            return null;
        }

        return (int) $firstWeek->diffInWeeks($date->copy()->startOfWeek());
    }

    /**
     * Weeks each personnel has been active based on first completed work order.
     *
     * @return array<int, int>
     */
    private function weeksActive(): array
    {
        $firstWeek = [];

        foreach ($this->workOrders->where('status', WorkOrder::STATUS_COMPLETED) as $workOrder) {
            if ($workOrder->assigned_personnel_id === null || $workOrder->completion_at === null) {
                continue;
            }

            $personId = $workOrder->assigned_personnel_id;
            $week = $workOrder->completion_at->startOfWeek();

            if (! isset($firstWeek[$personId]) || $week->lt($firstWeek[$personId])) {
                $firstWeek[$personId] = $week;
            }
        }

        $now = now()->startOfWeek();
        $result = [];

        foreach ($firstWeek as $personId => $week) {
            $result[$personId] = max(1, $week->diffInWeeks($now) + 1);
        }

        return $result;
    }
}

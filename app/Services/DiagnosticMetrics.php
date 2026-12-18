<?php

namespace App\Services;

use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Diagnostic analytics for work order delivery problems.
 *
 * Answers "why did it happen?" by breaking down overdue and delayed work
 * orders by category, priority, field personnel, and asset.
 */
class DiagnosticMetrics
{
    /**
     * @param  Collection<int, WorkOrder>  $workOrders
     */
    public function __construct(private readonly Collection $workOrders) {}

    /**
     * Build the diagnostic metrics for a work order query.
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
                    'asset_id',
                    'created_at',
                    'date_assigned',
                    'scheduled_at',
                    'completion_at',
                ])
                ->with(['assignedPersonnel', 'asset'])
                ->get(),
        );
    }

    /**
     * Overall overdue summary.
     *
     * @return array{totalOpen: int, overdueCount: int, overdueRate: float}
     */
    public function overdueSummary(): array
    {
        $open = $this->workOrders->where('status', '!=', WorkOrder::STATUS_COMPLETED);
        $overdue = $open->filter(fn (WorkOrder $wo): bool => $wo->isOverdue());

        $totalOpen = $open->count();
        $overdueCount = $overdue->count();
        $overdueRate = $totalOpen > 0 ? round(($overdueCount / $totalOpen) * 100, 1) : 0.0;

        return [
            'totalOpen' => $totalOpen,
            'overdueCount' => $overdueCount,
            'overdueRate' => $overdueRate,
        ];
    }

    /**
     * Overdue breakdown by category.
     *
     * @return list<array{category: string, total: int, overdue: int, rate: float}>
     */
    public function overdueByCategory(): array
    {
        return $this->groupBreakdown(fn (WorkOrder $wo): string => $wo->category ?? 'General');
    }

    /**
     * Overdue breakdown by priority.
     *
     * @return list<array{priority: string, total: int, overdue: int, rate: float}>
     */
    public function overdueByPriority(): array
    {
        return $this->groupBreakdown(fn (WorkOrder $wo): string => $wo->priority);
    }

    /**
     * Overdue breakdown by assigned field personnel.
     *
     * @return list<array{personnel: string|null, total: int, overdue: int, rate: float}>
     */
    public function overdueByPersonnel(): array
    {
        return $this->groupBreakdown(fn (WorkOrder $wo): ?string => $wo->assignedPersonnel?->name);
    }

    /**
     * Overdue breakdown by asset.
     *
     * @return list<array{asset: string|null, total: int, overdue: int, rate: float}>
     */
    public function overdueByAsset(): array
    {
        return $this->groupBreakdown(fn (WorkOrder $wo): ?string => $wo->asset?->asset_number ?: ($wo->asset?->name ?? null));
    }

    /**
     * All overdue work orders with days past scheduled date.
     *
     * @return list<array{workOrder: WorkOrder, daysOverdue: int}>
     */
    public function overdueList(): array
    {
        $list = [];

        foreach ($this->workOrders->where('status', '!=', WorkOrder::STATUS_COMPLETED) as $workOrder) {
            if (! $workOrder->isOverdue()) {
                continue;
            }

            $daysOverdue = (int) now()->diffInDays($workOrder->scheduled_at, true);

            $list[] = [
                'workOrder' => $workOrder,
                'daysOverdue' => $daysOverdue,
            ];
        }

        usort($list, fn (array $a, array $b) => $b['daysOverdue'] <=> $a['daysOverdue']);

        return $list;
    }

    /**
     * Average days past scheduled date for overdue orders.
     */
    public function averageDaysOverdue(): ?float
    {
        $list = $this->overdueList();

        if (empty($list)) {
            return null;
        }

        return round(array_sum(array_column($list, 'daysOverdue')) / count($list), 1);
    }

    /**
     * Generic group breakdown: total and overdue count/rate per group key.
     *
     * @param  callable(WorkOrder): string|null  $keySelector
     * @return list<array{key: string|null, total: int, overdue: int, rate: float}>
     */
    private function groupBreakdown(callable $keySelector): array
    {
        $groups = [];

        foreach ($this->workOrders->where('status', '!=', WorkOrder::STATUS_COMPLETED) as $workOrder) {
            $key = $keySelector($workOrder) ?? 'Unassigned';

            if (! isset($groups[$key])) {
                $groups[$key] = ['total' => 0, 'overdue' => 0];
            }

            $groups[$key]['total']++;

            if ($workOrder->isOverdue()) {
                $groups[$key]['overdue']++;
            }
        }

        $result = [];

        foreach ($groups as $key => $data) {
            $result[] = [
                'key' => $key,
                'total' => $data['total'],
                'overdue' => $data['overdue'],
                'rate' => $data['total'] > 0 ? round(($data['overdue'] / $data['total']) * 100, 1) : 0.0,
            ];
        }

        usort($result, fn (array $a, array $b) => $b['overdue'] <=> $a['overdue'] ?: $b['rate'] <=> $a['rate']);

        return $result;
    }
}

<?php

namespace App\Services;

use App\Models\User;
use App\Models\WorkOrder;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Prescriptive analytics for work order delivery.
 *
 * Answers "what should we do about it?" by converting diagnostic and
 * predictive insights into concrete, prioritized action recommendations.
 */
class PrescriptiveMetrics
{
    /**
     * @param  Collection<int, WorkOrder>  $workOrders
     */
    public function __construct(
        private readonly Collection $workOrders,
        private readonly ?Collection $personnel = null,
    ) {}

    /**
     * Build the prescriptive metrics for a work order query.
     */
    public static function for(Builder $query, ?Collection $personnel = null): self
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
            $personnel,
        );
    }

    /**
     * Generate prioritized action recommendations.
     *
     * @return list<array{id: string, title: string, description: string, action: string, priority: string, count: int, entities: array}>
     */
    public function recommendations(): array
    {
        $predictive = PredictiveMetrics::for(
            \App\Models\WorkOrder::query()->select([
                'id', 'status', 'priority', 'category', 'assigned_personnel_id',
                'created_at', 'date_assigned', 'scheduled_at', 'completion_at',
            ])
        );
        $diagnostic = DiagnosticMetrics::for(
            \App\Models\WorkOrder::query()->select([
                'id', 'status', 'priority', 'category', 'assigned_personnel_id',
                'asset_id', 'created_at', 'date_assigned', 'scheduled_at', 'completion_at',
            ])
        );

        $recs = [];

        // 1. Reassign overdue work orders from overloaded personnel
        $overdueByPersonnel = $diagnostic->overdueByPersonnel();
        $personnelOverloaded = [];
        foreach ($overdueByPersonnel as $item) {
            if ($item['key'] === 'Unassigned') {
                continue;
            }
            $personnelOverloaded[] = [
                'name' => $item['key'],
                'overdue' => $item['overdue'],
                'total' => $item['total'],
                'rate' => $item['rate'],
            ];
        }
        usort($personnelOverloaded, fn (array $a, array $b) => $b['overdue'] <=> $a['overdue']);

        if (! empty($personnelOverloaded)) {
            $top = $personnelOverloaded[0];
            $recs[] = [
                'id' => 'reassign-overdue',
                'title' => 'Reassign overdue work from overloaded personnel',
                'description' => "{$top['name']} has {$top['overdue']} overdue work order(s) ({$top['rate']}% of their open work). Reassign some to available crew.",
                'action' => 'Open the work order detail and change the assigned personnel to someone with lower load.',
                'priority' => 'high',
                'count' => $top['overdue'],
                'entities' => [$top['name']],
            ];
        }

        // 2. Prioritize high-risk overdue work orders
        $atRisk = $predictive->overdueRisk();
        $highRisk = array_filter($atRisk, fn (array $r) => $r['risk'] === 'high');
        if (! empty($highRisk)) {
            $recs[] = [
                'id' => 'prioritize-high-risk',
                'title' => 'Prioritize high-risk overdue work orders',
                'description' => count($highRisk) . ' work order(s) are at high risk of missing their scheduled date. Escalate these first.',
                'action' => 'Move these work orders to the top of the daily schedule and assign your most experienced personnel.',
                'priority' => 'high',
                'count' => count($highRisk),
                'entities' => array_map(fn (array $r) => $r['workOrder']->work_order_number, $highRisk),
            ];
        }

        // 3. Add crew capacity if overloaded
        $personnel = $this->personnel ?? \App\Models\User::query()
            ->where('role', User::ROLE_FIELD_PERSONNEL)
            ->where('is_active', true)
            ->get();
        $crewForecast = $predictive->crewCapacityForecast($personnel);
        $overloaded = array_filter($crewForecast, fn (array $f) => $f['status'] === 'overloaded');
        if (! empty($overloaded)) {
            $recs[] = [
                'id' => 'increase-crew-capacity',
                'title' => 'Increase crew capacity for overloaded personnel',
                'description' => count($overloaded) . ' field personnel are projected to be overloaded next week. Consider temporary assignments or overtime.',
                'action' => 'Review crew forecast and redistribute upcoming work orders before assigning new ones.',
                'priority' => 'medium',
                'count' => count($overloaded),
                'entities' => array_map(fn (array $f) => $f['personnel']->name, $overloaded),
            ];
        }

        // 4. Category with highest overdue rate needs process review
        $overdueByCategory = $diagnostic->overdueByCategory();
        $worstCategory = null;
        foreach ($overdueByCategory as $item) {
            if ($item['overdue'] > 0 && $item['total'] >= 2) {
                $worstCategory = $item;
                break;
            }
        }
        if ($worstCategory !== null) {
            $recs[] = [
                'id' => 'review-category-process',
                'title' => 'Review process for ' . $worstCategory['key'] . ' work orders',
                'description' => $worstCategory['key'] . ' has ' . $worstCategory['rate'] . '% overdue rate (' . $worstCategory['overdue'] . ' of ' . $worstCategory['total'] . ' open work orders).',
                'action' => 'Investigate common delays in this category — parts availability, scheduling, or skill gaps — and add buffer days to future schedules.',
                'priority' => 'medium',
                'count' => $worstCategory['overdue'],
                'entities' => [$worstCategory['key']],
            ];
        }

        // 5. Asset with high overdue rate needs preventive maintenance
        $overdueByAsset = $diagnostic->overdueByAsset();
        $worstAsset = null;
        foreach ($overdueByAsset as $item) {
            if ($item['key'] === 'Unassigned' || $item['overdue'] === 0) {
                continue;
            }
            $worstAsset = $item;
            break;
        }
        if ($worstAsset !== null) {
            $recs[] = [
                'id' => 'asset-preventive-maintenance',
                'title' => 'Schedule preventive maintenance for ' . $worstAsset['key'],
                'description' => $worstAsset['key'] . ' has ' . $worstAsset['rate'] . '% overdue rate (' . $worstAsset['overdue'] . ' of ' . $worstAsset['total'] . ' open work orders).',
                'action' => 'Create a preventive maintenance work order for this asset to reduce future breakdowns.',
                'priority' => 'medium',
                'count' => $worstAsset['overdue'],
                'entities' => [$worstAsset['key']],
            ];
        }

        // 6. Unassigned overdue work needs immediate assignment
        $unassignedOverdue = array_filter(
            $predictive->overdueRisk(),
            fn (array $r) => $r['workOrder']->assigned_personnel_id === null
        );
        if (! empty($unassignedOverdue)) {
            $recs[] = [
                'id' => 'assign-unassigned-overdue',
                'title' => 'Assign unassigned overdue work orders immediately',
                'description' => count($unassignedOverdue) . ' overdue work order(s) have no assigned personnel. Assign them before they age further.',
                'action' => 'Go to the work order list, filter by pending/unassigned, and assign each to available field personnel.',
                'priority' => 'high',
                'count' => count($unassignedOverdue),
                'entities' => array_map(fn (array $r) => $r['workOrder']->work_order_number, $unassignedOverdue),
            ];
        }

        // 7. Schedule buffer if average days overdue is high
        $avgDaysOverdue = $diagnostic->averageDaysOverdue();
        if ($avgDaysOverdue !== null && $avgDaysOverdue > 3) {
            $recs[] = [
                'id' => 'add-schedule-buffer',
                'title' => 'Add buffer days to future scheduled dates',
                'description' => 'Overdue work orders are an average of ' . $avgDaysOverdue . ' days past their scheduled date. Current schedules may be too optimistic.',
                'action' => 'When creating new work orders, add ' . (int) ceil($avgDaysOverdue) . ' buffer days to the scheduled date based on historical cycle time.',
                'priority' => 'low',
                'count' => (int) $avgDaysOverdue,
                'entities' => [],
            ];
        }

        // Sort by priority: high > medium > low
        $priorityOrder = ['high' => 0, 'medium' => 1, 'low' => 2];
        usort($recs, fn (array $a, array $b) => ($priorityOrder[$a['priority']] ?? 9) <=> ($priorityOrder[$b['priority']] ?? 9));

        return $recs;
    }

    /**
     * Total number of recommendations.
     */
    public function recommendationCount(): int
    {
        return count($this->recommendations());
    }

    /**
     * Count of high-priority recommendations.
     */
    public function highPriorityCount(): int
    {
        return count(array_filter($this->recommendations(), fn (array $r) => $r['priority'] === 'high'));
    }
}

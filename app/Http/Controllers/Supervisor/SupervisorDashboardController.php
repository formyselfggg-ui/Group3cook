<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\PredictiveMetrics;
use App\Services\WorkOrderMetrics;
use Illuminate\View\View;

class SupervisorDashboardController extends Controller
{
    public function __invoke(): View
    {
        $workOrderQuery = WorkOrder::query();

        $fieldPersonnel = User::query()
            ->where('role', User::ROLE_FIELD_PERSONNEL)
            ->where('is_active', true)
            ->withCount([
                'assignedWorkOrders as active_work_orders_count' => fn ($query) => $query
                    ->where('status', '!=', WorkOrder::STATUS_COMPLETED),
                'assignedWorkOrders as completed_work_orders_count' => fn ($query) => $query
                    ->where('status', WorkOrder::STATUS_COMPLETED),
            ])
            ->orderBy('name')
            ->get();

        $metrics = WorkOrderMetrics::for(WorkOrder::query());

        $predictive = PredictiveMetrics::for(WorkOrder::query());
        $atRiskList = $predictive->overdueRisk();
        $crewForecast = $predictive->crewCapacityForecast($fieldPersonnel);

        return view('supervisor.dashboard', [
            'counts' => [
                'pending' => (clone $workOrderQuery)->where('status', WorkOrder::STATUS_PENDING)->count(),
                'assigned' => (clone $workOrderQuery)->where('status', WorkOrder::STATUS_ASSIGNED)->count(),
                'in_progress' => (clone $workOrderQuery)->where('status', WorkOrder::STATUS_IN_PROGRESS)->count(),
                'for_review' => (clone $workOrderQuery)->where('status', WorkOrder::STATUS_FOR_REVIEW)->count(),
                'completed' => (clone $workOrderQuery)->where('status', WorkOrder::STATUS_COMPLETED)->count(),
                'urgent' => (clone $workOrderQuery)
                    ->where('priority', WorkOrder::PRIORITY_URGENT)
                    ->where('status', '!=', WorkOrder::STATUS_COMPLETED)
                    ->count(),
            ],
            'fieldPersonnel' => $fieldPersonnel,
            'metrics' => $metrics,
            'unassignedWorkOrders' => WorkOrder::query()
                ->with('asset:id,asset_number,name')
                ->where('status', WorkOrder::STATUS_PENDING)
                ->whereNull('assigned_personnel_id')
                ->latest()
                ->limit(10)
                ->get(),
            'predictive' => $predictive,
            'predictiveAtRiskList' => $atRiskList,
            'predictiveHighRiskCount' => collect($atRiskList)->where('risk', 'high')->count(),
            'predictiveMediumRiskCount' => collect($atRiskList)->where('risk', 'medium')->count(),
            'predictiveNextWeekCompletions' => $predictive->forecastNextWeekCompletions(),
            'predictiveCrewForecast' => $crewForecast,
            'predictiveCrewOverloadedCount' => collect($crewForecast)->where('status', 'overloaded')->count(),
        ]);
    }
}

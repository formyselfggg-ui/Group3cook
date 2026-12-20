<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Services\PredictiveMetrics;
use App\Services\WorkOrderMetrics;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PredictiveAnalyticsController extends Controller
{
    public function __invoke(): View
    {
        // Existing work order analytics
        $metrics = WorkOrderMetrics::for(WorkOrder::query());
        $predictive = PredictiveMetrics::for(WorkOrder::query());

        $atRiskList = $predictive->overdueRisk();

        $crewForecast = $predictive->crewCapacityForecast(
            \App\Models\User::query()
                ->where('role', \App\Models\User::ROLE_FIELD_PERSONNEL)
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
        );

        // AI4I 2020 machine dataset analytics
        $machineTotal = DB::table('machine_data')->count();

        $machineFailures = DB::table('machine_data')
            ->where('machine_failure', true)
            ->count();

        $noMachineFailures = $machineTotal - $machineFailures;

        $machineFailureRate = $machineTotal > 0
            ? round(($machineFailures / $machineTotal) * 100, 2)
            : 0;

        // Failure distribution by product type
        $failureByType = DB::table('machine_data')
            ->select('type')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN machine_failure = true THEN 1 ELSE 0 END) as failures')
            ->groupBy('type')
            ->orderBy('type')
            ->get();

        // Counts for each recorded failure cause
        $failureCauses = [
            'Tool Wear Failure' => DB::table('machine_data')->where('twf', true)->count(),
            'Heat Dissipation Failure' => DB::table('machine_data')->where('hdf', true)->count(),
            'Power Failure' => DB::table('machine_data')->where('pwf', true)->count(),
            'Overstrain Failure' => DB::table('machine_data')->where('osf', true)->count(),
            'Random Failure' => DB::table('machine_data')->where('rnf', true)->count(),
        ];

        $machineChartData = [
            'failureLabels' => ['Machine failure', 'No failure'],
    'failureValues' => [$machineFailures, $noMachineFailures],
    'typeLabels' => $failureByType->pluck('type')->values()->all(),
    'typeValues' => $failureByType->pluck('failures')->values()->all(),
    'causeLabels' => array_keys($failureCauses),
    'causeValues' => array_values($failureCauses),
    ];

        return view('admin.predictive-analytics', [
            // Existing variables
            'metrics' => $metrics,
            'predictive' => $predictive,
            'atRiskList' => $atRiskList,
            'crewForecast' => $crewForecast,
            'atRiskCount' => collect($atRiskList)->count(),
            'highRiskCount' => collect($atRiskList)->where('risk', 'high')->count(),
            'mediumRiskCount' => collect($atRiskList)->where('risk', 'medium')->count(),
            'nextWeekCompletions' => $predictive->forecastNextWeekCompletions(),
            'overloadedCount' => collect($crewForecast)->where('status', 'overloaded')->count(),
            'atCapacityCount' => collect($crewForecast)->where('status', 'at_capacity')->count(),
            'availableCount' => collect($crewForecast)->where('status', 'available')->count(),

            // New machine analytics variables
            'machineTotal' => $machineTotal,
            'machineFailures' => $machineFailures,
            'noMachineFailures' => $noMachineFailures,
            'machineFailureRate' => $machineFailureRate,
            'failureByType' => $failureByType,
            'failureCauses' => $failureCauses,
            'machineChartData' => $machineChartData,
        ]);
    }
}

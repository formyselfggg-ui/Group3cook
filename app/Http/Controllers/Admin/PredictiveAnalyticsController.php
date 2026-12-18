<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Services\PredictiveMetrics;
use App\Services\WorkOrderMetrics;
use Illuminate\View\View;

class PredictiveAnalyticsController extends Controller
{
    public function __invoke(): View
    {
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

        return view('admin.predictive-analytics', [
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
        ]);
    }
}

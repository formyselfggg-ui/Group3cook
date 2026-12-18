<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Services\PrescriptiveMetrics;
use Illuminate\View\View;

class PrescriptiveAnalyticsController extends Controller
{
    public function __invoke(): View
    {
        $prescriptive = PrescriptiveMetrics::for(WorkOrder::query());

        $recommendations = $prescriptive->recommendations();

        return view('supervisor.prescriptive-analytics', [
            'prescriptive' => $prescriptive,
            'recommendations' => $recommendations,
            'recommendationCount' => $prescriptive->recommendationCount(),
            'highPriorityCount' => $prescriptive->highPriorityCount(),
        ]);
    }
}

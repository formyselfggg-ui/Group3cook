<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Services\DiagnosticMetrics;
use App\Services\WorkOrderMetrics;
use Illuminate\View\View;

class DiagnosticAnalyticsController extends Controller
{
    public function __invoke(): View
    {
        $metrics = WorkOrderMetrics::for(WorkOrder::query());
        $diagnostic = DiagnosticMetrics::for(WorkOrder::query());

        $summary = $diagnostic->overdueSummary();
        $byCategory = $diagnostic->overdueByCategory();
        $byPriority = $diagnostic->overdueByPriority();
        $byPersonnel = $diagnostic->overdueByPersonnel();
        $byAsset = $diagnostic->overdueByAsset();
        $overdueList = $diagnostic->overdueList();

        return view('supervisor.diagnostic-analytics', [
            'metrics' => $metrics,
            'diagnostic' => $diagnostic,
            'summary' => $summary,
            'byCategory' => $byCategory,
            'byPriority' => $byPriority,
            'byPersonnel' => $byPersonnel,
            'byAsset' => $byAsset,
            'overdueList' => $overdueList,
            'averageDaysOverdue' => $diagnostic->averageDaysOverdue(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Services\DiagnosticMetrics;
use App\Services\WorkOrderMetrics;
use Illuminate\Support\Facades\DB;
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

        $machineTotal = DB::table('machine_data')->count();

        $machineFailures = DB::table('machine_data')
            ->where('machine_failure', true)
            ->count();

        $machineFailureRate = $machineTotal > 0
            ? round(($machineFailures / $machineTotal) * 100, 2)
            : 0;

        $failureCauses = DB::table('machine_data')
            ->selectRaw('
                SUM(CASE WHEN twf = true THEN 1 ELSE 0 END) as twf,
                SUM(CASE WHEN hdf = true THEN 1 ELSE 0 END) as hdf,
                SUM(CASE WHEN pwf = true THEN 1 ELSE 0 END) as pwf,
                SUM(CASE WHEN osf = true THEN 1 ELSE 0 END) as osf,
                SUM(CASE WHEN rnf = true THEN 1 ELSE 0 END) as rnf
            ')
            ->first();

        $failureCauses = [
            ['name' => 'Tool Wear Failure', 'count' => (int) ($failureCauses->twf ?? 0)],
            ['name' => 'Heat Dissipation Failure', 'count' => (int) ($failureCauses->hdf ?? 0)],
            ['name' => 'Power Failure', 'count' => (int) ($failureCauses->pwf ?? 0)],
            ['name' => 'Overstrain Failure', 'count' => (int) ($failureCauses->osf ?? 0)],
            ['name' => 'Random Failure', 'count' => (int) ($failureCauses->rnf ?? 0)],
        ];

        $failureByType = DB::table('machine_data')
            ->select('type')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN machine_failure = true THEN 1 ELSE 0 END) as failures')
            ->groupBy('type')
            ->orderBy('type')
            ->get()
            ->map(fn ($item) => [
                'type' => $item->type,
                'total' => (int) $item->total,
                'failures' => (int) $item->failures,
                'rate' => $item->total > 0
                    ? round(($item->failures / $item->total) * 100, 2)
                    : 0,
            ]);

        $operatingConditions = DB::table('machine_data')
            ->select('machine_failure')
            ->selectRaw('AVG(air_temperature) as air_temperature')
            ->selectRaw('AVG(process_temperature) as process_temperature')
            ->selectRaw('AVG(rotational_speed) as rotational_speed')
            ->selectRaw('AVG(torque) as torque')
            ->selectRaw('AVG(tool_wear) as tool_wear')
            ->groupBy('machine_failure')
            ->get()
            ->keyBy('machine_failure');

        $normal = $operatingConditions->get(false);
        $failed = $operatingConditions->get(true);

        $diagnosticChartData = [
            'causeLabels' => array_column($failureCauses, 'name'),
            'causeValues' => array_column($failureCauses, 'count'),
            'conditionLabels' => [
                'Air Temperature (K)',
                'Process Temperature (K)',
                'Rotational Speed (rpm)',
                'Torque (Nm)',
                'Tool Wear (min)',
            ],
            'normalValues' => [
                (float) ($normal->air_temperature ?? 0),
                (float) ($normal->process_temperature ?? 0),
                (float) ($normal->rotational_speed ?? 0),
                (float) ($normal->torque ?? 0),
                (float) ($normal->tool_wear ?? 0),
            ],
            'failureValues' => [
                (float) ($failed->air_temperature ?? 0),
                (float) ($failed->process_temperature ?? 0),
                (float) ($failed->rotational_speed ?? 0),
                (float) ($failed->torque ?? 0),
                (float) ($failed->tool_wear ?? 0),
            ],
        ];
        return view('admin.diagnostic-analytics', [
            'metrics' => $metrics,
            'diagnostic' => $diagnostic,
            'summary' => $summary,
            'byCategory' => $byCategory,
            'byPriority' => $byPriority,
            'byPersonnel' => $byPersonnel,
            'byAsset' => $byAsset,
            'overdueList' => $overdueList,
            'averageDaysOverdue' => $diagnostic->averageDaysOverdue(),

            'machineTotal' => $machineTotal,
            'machineFailures' => $machineFailures,
            'machineFailureRate' => $machineFailureRate,
            'failureCauses' => $failureCauses,
            'failureByType' => $failureByType,
            'operatingConditions' => $operatingConditions,
            'diagnosticChartData' => $diagnosticChartData,
        ]);
    }
}

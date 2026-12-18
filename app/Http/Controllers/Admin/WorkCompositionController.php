<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Asset;
use App\Models\Material;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\WorkOrderMetrics;
use Illuminate\View\View;

class WorkCompositionController extends Controller
{
    public function __invoke(): View
    {
        $workOrderQuery = WorkOrder::query();
        $workOrdersByStatus = $workOrderQuery
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $metrics = WorkOrderMetrics::for(WorkOrder::query());

        return view('admin.work-composition', [
            'totalWorkOrders' => WorkOrder::query()->count(),
            'workOrderStatuses' => WorkOrder::STATUSES,
            'workOrdersByStatus' => $workOrdersByStatus,
            'metrics' => $metrics,
            'roleLabels' => [
                User::ROLE_ADMIN => 'Administrators',
                User::ROLE_OPERATIONS => 'Operations / Engineering',
                User::ROLE_SUPERVISOR => 'Supervisors',
                User::ROLE_FIELD_PERSONNEL => 'Field Personnel',
            ],
            'usersByRole' => User::query()
                ->selectRaw('role, COUNT(*) as total')
                ->groupBy('role')
                ->pluck('total', 'role'),
            'totalUsers' => User::query()->count(),
            'recentActivity' => ActivityLog::query()
                ->with('user')
                ->latest('created_at')
                ->limit(8)
                ->get(),
            'assetCount' => Asset::query()->count(),
            'materialCount' => Material::query()->count(),
        ]);
    }
}

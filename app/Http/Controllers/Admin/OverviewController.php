<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Material;
use App\Models\RegistrationRequest;
use App\Models\User;
use App\Models\WorkOrder;
use App\Services\WorkOrderMetrics;
use Illuminate\View\View;

class OverviewController extends Controller
{
    public function __invoke(): View
    {
        $metrics = WorkOrderMetrics::for(WorkOrder::query());
        $lowStockCount = Material::query()
            ->whereColumn('quantity_on_hand', '<=', 'reorder_level')
            ->count();

        return view('admin.overview', [
            'metrics' => $metrics,
            'lowStockCount' => $lowStockCount,
            'totalUsers' => User::query()->count(),
            'activeUsers' => User::query()->where('is_active', true)->count(),
            'inactiveUsers' => User::query()->where('is_active', false)->count(),
            'pendingRegistrationRequests' => RegistrationRequest::query()
                ->where('status', RegistrationRequest::STATUS_PENDING)
                ->count(),
            'urgentWorkOrders' => WorkOrder::query()
                ->where('priority', WorkOrder::PRIORITY_URGENT)
                ->where('status', '!=', WorkOrder::STATUS_COMPLETED)
                ->count(),
            'assetCount' => Asset::query()->count(),
            'materialCount' => Material::query()->count(),
        ]);
    }
}

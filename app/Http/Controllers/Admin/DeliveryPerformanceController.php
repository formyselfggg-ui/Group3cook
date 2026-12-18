<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Services\WorkOrderMetrics;
use Illuminate\View\View;

class DeliveryPerformanceController extends Controller
{
    public function __invoke(): View
    {
        $metrics = WorkOrderMetrics::for(\App\Models\WorkOrder::query());
        $lowStockCount = Material::query()
            ->whereColumn('quantity_on_hand', '<=', 'reorder_level')
            ->count();

        return view('admin.delivery-performance', [
            'metrics' => $metrics,
            'lowStockCount' => $lowStockCount,
        ]);
    }
}

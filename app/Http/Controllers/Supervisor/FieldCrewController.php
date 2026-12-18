<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\WorkOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FieldCrewController extends Controller
{
    public function __invoke(Request $request): View
    {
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

        $unassignedWorkOrders = WorkOrder::query()
            ->with('asset:id,asset_number,name')
            ->where('status', WorkOrder::STATUS_PENDING)
            ->whereNull('assigned_personnel_id')
            ->latest()
            ->get();

        $assets = Asset::query()
            ->where('current_status', 'active')
            ->orderBy('asset_number')
            ->get();

        return view('supervisor.field-crew', [
            'fieldPersonnel' => $fieldPersonnel,
            'unassignedWorkOrders' => $unassignedWorkOrders,
            'assets' => $assets,
            'priorities' => WorkOrder::PRIORITIES,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\View\View;

class FieldCrewController extends Controller
{
    public function __invoke(): View
    {
        $crewPerformance = User::query()
            ->where('role', User::ROLE_FIELD_PERSONNEL)
            ->withCount([
                'assignedWorkOrders as assigned_total',
                'assignedWorkOrders as completed_total' => fn ($query) => $query
                    ->where('status', WorkOrder::STATUS_COMPLETED),
                'assignedWorkOrders as open_total' => fn ($query) => $query
                    ->where('status', '!=', WorkOrder::STATUS_COMPLETED),
            ])
            ->orderByDesc('completed_total')
            ->orderBy('name')
            ->limit(6)
            ->get();

        return view('admin.field-crew', [
            'crewPerformance' => $crewPerformance,
        ]);
    }
}

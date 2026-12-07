<?php

namespace App\Http\Controllers\Field;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Permission;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WorkOrderDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(WorkOrder::STATUSES))],
            'priority' => ['nullable', Rule::in(array_keys(WorkOrder::PRIORITIES))],
        ]);
        $user = $request->user();
        $canViewAll = $user->hasPermissionTo(Permission::VIEW_ALL_WORK_ORDERS);
        $now = Carbon::now();
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();

        $assignedWorkOrders = WorkOrder::query()
            ->when(! $canViewAll, fn ($query) => $query->whereBelongsTo($user, 'assignedPersonnel'));

        $totalAssigned = (clone $assignedWorkOrders)->count();
        $completedCount = (clone $assignedWorkOrders)->where('status', WorkOrder::STATUS_COMPLETED)->count();
        $completionRate = $totalAssigned > 0 ? round(($completedCount / $totalAssigned) * 100, 1) : 0;

        $todayCount = (clone $assignedWorkOrders)
            ->whereBetween('scheduled_at', [$todayStart, $todayEnd])
            ->count();

        $overdueCount = (clone $assignedWorkOrders)
            ->where('scheduled_at', '<', $todayStart)
            ->whereNotIn('status', [WorkOrder::STATUS_COMPLETED])
            ->count();

        $materialsUsedCount = (clone $assignedWorkOrders)
            ->withCount('materialUsages')
            ->get()
            ->sum(fn ($wo) => $wo->material_usages_count);

        $workOrders = (clone $assignedWorkOrders)
            ->with(['asset', 'materialUsages.material'])
            ->when(
                $filters['status'] ?? null,
                fn ($query, string $status) => $query->where('status', $status),
            )
            ->when(
                $filters['priority'] ?? null,
                fn ($query, string $priority) => $query->where('priority', $priority),
            )
            ->orderByRaw('CASE WHEN scheduled_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('scheduled_at')
            ->paginate(8)
            ->withQueryString();

        $focusWorkOrders = (clone $assignedWorkOrders)
            ->with(['asset'])
            ->whereIn('status', [WorkOrder::STATUS_ASSIGNED, WorkOrder::STATUS_IN_PROGRESS])
            ->where(function ($query) use ($now) {
                $query->where('priority', WorkOrder::PRIORITY_URGENT)
                    ->orWhere('scheduled_at', '<=', $now);
            })
            ->orderByRaw('CASE WHEN scheduled_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        return view('field.dashboard', [
            'workOrders' => $workOrders,
            'focusWorkOrders' => $focusWorkOrders,
            'canViewAll' => $canViewAll,
            'filter' => $filters['status'] ?? null,
            'priorityFilter' => $filters['priority'] ?? null,
            'counts' => [
                'assigned' => (clone $assignedWorkOrders)->where('status', WorkOrder::STATUS_ASSIGNED)->count(),
                'in_progress' => (clone $assignedWorkOrders)->where('status', WorkOrder::STATUS_IN_PROGRESS)->count(),
                'for_review' => (clone $assignedWorkOrders)->where('status', WorkOrder::STATUS_FOR_REVIEW)->count(),
                'completed' => $completedCount,
                'urgent' => (clone $assignedWorkOrders)
                    ->where('priority', WorkOrder::PRIORITY_URGENT)
                    ->whereNotIn('status', [WorkOrder::STATUS_COMPLETED])
                    ->count(),
            ],
            'statuses' => WorkOrder::STATUSES,
            'priorities' => WorkOrder::PRIORITIES,
            'materials' => Material::query()
                ->where('quantity_on_hand', '>', 0)
                ->orderBy('name')
                ->get(),
            'completionRate' => $completionRate,
            'todayCount' => $todayCount,
            'overdueCount' => $overdueCount,
            'materialsUsedCount' => $materialsUsedCount,
        ]);
    }
}

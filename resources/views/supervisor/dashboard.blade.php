@extends('layouts.supervisor')

@section('title', 'Supervisor dashboard · DASURECO')

@section('content')
@php
    $canAssignWorkOrders = auth()->user()->hasPermissionTo(\App\Models\Permission::ASSIGN_WORK_ORDERS);
    $canDeleteWorkOrders = auth()->user()->hasPermissionTo(\App\Models\Permission::DELETE_WORK_ORDERS);
@endphp

<div class="dashboard-section-layout grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
<nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Supervisor dashboard sections">
    <div role="group" aria-labelledby="supervisor-nav-dashboard">
        <h2 id="supervisor-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
        <nav class="flex flex-col gap-1">
            <a class="dashboard-section-link flex items-center gap-2 bg-emerald-50 text-emerald-700" href="{{ route('supervisor.dashboard') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/>
                </svg>
                Overview
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="#performance">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 16.5h14M4.5 13l3.2-3.5 2.5 2 5.3-6"/>
                    <path d="M12.5 5.5h3v3"/>
                </svg>
                Delivery performance
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('supervisor.work-orders.index') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7 4.5h6M6 3.5h8a1.5 1.5 0 0 1 1.5 1.5v10.5A1.5 1.5 0 0 1 14 17H6a1.5 1.5 0 0 1-1.5-1.5V5A1.5 1.5 0 0 1 6 3.5Z"/>
                    <path d="M7.5 9h5m-5 3.5h3.5"/>
                </svg>
                Work orders
            </a>
                <a class="dashboard-section-link flex items-center gap-2 bg-emerald-50 text-emerald-700" href="{{ route('supervisor.field-crew') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M13.5 16.5v-1.2a2.3 2.3 0 0 0-2.3-2.3H5.8a2.3 2.3 0 0 0-2.3 2.3v1.2"/>
                        <circle cx="8.5" cy="6.2" r="2.7"/>
                        <path d="M14 3.8a2.7 2.7 0 0 1 0 5.2m2.5 7.5v-1.2a2.3 2.3 0 0 0-1.8-2.2"/>
                    </svg>
                    Field crew
                </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('supervisor.predictive-analytics') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="10" cy="10" r="7"/>
                    <path d="M10 3l2 9m-9 2h6z"/>
                    </svg>
                    Outlook
                </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('supervisor.diagnostic-analytics') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="5" r="1"/>
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4-4v2"/>
                    <circle cx="12" cy="17" r="1"/>
                </svg>
                Diagnostic analytics
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('supervisor.prescriptive-analytics') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-3 7h3m-3 4h3m-9-4h6m-7-4h9"/>
                </svg>
                Prescriptive analytics
            </a>
        </nav>
    </div>
    @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN)
    <div role="group" aria-labelledby="supervisor-nav-access" class="mt-6 border-t border-slate-200 pt-3">
        <h2 id="supervisor-nav-access" class="admin-nav-heading">Access management</h2>
        <nav class="flex flex-col gap-1">
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.users.index') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5m-4 0h4"/>
                </svg>
                User accounts
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.roles.index') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="5" r="1"/>
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4-4v2"/>
                    <circle cx="12" cy="17" r="1"/>
                </svg>
                Roles & permissions
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.registration-requests') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="10" cy="10" r="7"/>
                    <path d="M10 3l2 9m-9 2h6z"/>
                </svg>
                Review requests
            </a>
        </nav>
    </div>
    @endif
</nav>

    <div class="grid min-w-0 gap-6">
        <section id="supervisor-overview" class="scroll-mt-24">
            <div class="admin-page-hero admin-page-heading">
                <div class="max-w-2xl">
                    <p class="admin-page-eyebrow">Supervisor workspace</p>
                    <h1 class="admin-page-title">Good day, {{ auth()->user()->name }}</h1>
                    <p class="admin-page-description">Assign field work, monitor progress, review submissions, and close completed jobs.</p>
                </div>
                <div class="self-end md:shrink-0">
                    <p class="text-right text-sm text-slate-300">{{ now()->format('l, F j, Y') }}</p>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-2 gap-6 md:grid-cols-3 xl:grid-cols-6" aria-label="Work order summary">
            @php
                $summaryCards = [
                    ['label' => 'Pending', 'count' => $counts['pending'], 'status' => 'pending', 'tone' => 'text-slate-700 bg-slate-100'],
                    ['label' => 'Assigned', 'count' => $counts['assigned'], 'status' => 'assigned', 'tone' => 'text-sky-700 bg-sky-50'],
                    ['label' => 'In progress', 'count' => $counts['in_progress'], 'status' => 'in_progress', 'tone' => 'text-blue-700 bg-blue-50'],
                    ['label' => 'For review', 'count' => $counts['for_review'], 'status' => 'for_review', 'tone' => 'text-purple-700 bg-purple-50'],
                    ['label' => 'Completed', 'count' => $counts['completed'], 'status' => 'completed', 'tone' => 'text-emerald-700 bg-emerald-50'],
                    ['label' => 'Urgent', 'count' => $counts['urgent'], 'status' => null, 'priority' => 'urgent', 'tone' => 'text-rose-700 bg-rose-50'],
                ];
            @endphp
            @foreach ($summaryCards as $card)
                <a class="admin-surface admin-metric border-t-4 {{ $card['label'] === 'Urgent' ? 'border-t-rose-300' : ($card['label'] === 'Completed' ? 'border-t-emerald-300' : ($card['label'] === 'For review' ? 'border-t-purple-300' : ($card['label'] === 'In progress' ? 'border-t-sky-300' : 'border-t-slate-200'))) }} transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600"
                   href="{{ route('supervisor.work-orders.index', $card['status'] ? ['status' => $card['status']] : (isset($card['priority']) ? ['priority' => $card['priority']] : [])) }}">
                    <h2 class="admin-metric-label admin-summary-label">
                        {{ $card['label'] }}
                        <span class="admin-summary-icon {{ $card['tone'] }}" aria-hidden="true">{{ $card['label'] === 'Urgent' ? '!' : '•' }}</span>
                    </h2>
                    <p class="admin-metric-value {{ $card['label'] === 'Urgent' && $card['count'] > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($card['count']) }}</p>
                    <p class="admin-metric-detail">{{ $card['label'] === 'Urgent' ? 'Needs immediate attention' : 'Work order status' }}</p>
                </a>
            @endforeach
        </section>

        <section id="performance" class="scroll-mt-24" aria-labelledby="kpi-heading">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <h2 id="kpi-heading" class="text-sm font-semibold text-slate-900">Performance KPIs</h2>
                    <p class="mt-1 text-xs text-slate-500">How quickly assigned work is being delivered and closed.</p>
                </div>
                <p class="text-xs font-semibold text-slate-500">{{ number_format($metrics->total()) }} work orders tracked</p>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-6 lg:grid-cols-3 xl:grid-cols-6">
                <article class="admin-surface admin-metric">
                    <h3 class="admin-metric-label">Completion rate</h3>
                    <p class="admin-metric-value text-slate-900">{{ number_format($metrics->completionRate(), 1) }}<span class="text-lg font-semibold text-slate-600">%</span></p>
                    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="Completion rate {{ $metrics->completionRate() }} percent">
                        <div class="h-full rounded-full bg-emerald-600" style="width: {{ $metrics->completionRate() }}%"></div>
                    </div>
                    <p class="admin-metric-detail">{{ number_format($metrics->completed()) }} of {{ number_format($metrics->total()) }} closed</p>
                </article>
                <article class="admin-surface admin-metric">
                    <h3 class="admin-metric-label">Average cycle time</h3>
                    <p class="admin-metric-value text-slate-900">
                        {{ $metrics->averageCycleDays() === null ? '—' : number_format($metrics->averageCycleDays(), 1) }}
                        @if ($metrics->averageCycleDays() !== null)<span class="text-lg font-semibold text-slate-500">d</span>@endif
                    </p>
                    <p class="admin-metric-detail">Raised to completed</p>
                </article>
                <article class="admin-surface admin-metric">
                    <h3 class="admin-metric-label">On-time delivery</h3>
                    <p class="admin-metric-value text-slate-900">
                        {{ $metrics->onTimeRate() === null ? '—' : number_format($metrics->onTimeRate(), 1) }}
                        @if ($metrics->onTimeRate() !== null)<span class="text-lg font-semibold text-slate-500">%</span>@endif
                    </p>
                    <p class="admin-metric-detail">Completed by the schedule</p>
                </article>
                <article class="admin-surface admin-metric {{ $metrics->overdue() > 0 ? 'border-rose-200 bg-rose-50/40' : '' }}">
                    <h3 class="admin-metric-label">Overdue</h3>
                    <p class="admin-metric-value {{ $metrics->overdue() > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($metrics->overdue()) }}</p>
                    <p class="admin-metric-detail">Past the scheduled date</p>
                </article>
                <article class="admin-surface admin-metric">
                    <h3 class="admin-metric-label">Awaiting review</h3>
                    <p class="admin-metric-value text-slate-900">{{ number_format($metrics->awaitingReview()) }}</p>
                    <p class="admin-metric-detail">
                        Submitted and not yet decided
                        @if ($metrics->approvedPendingClosure() > 0)
                            <span class="mt-0.5 block font-semibold text-amber-700">{{ number_format($metrics->approvedPendingClosure()) }} approved, ready to close</span>
                        @endif
                    </p>
                </article>
                <article class="admin-surface admin-metric">
                    <h3 class="admin-metric-label">Crew utilisation</h3>
                    <p class="admin-metric-value text-slate-900">
                        {{ $fieldPersonnel->isEmpty() ? '—' : number_format($fieldPersonnel->sum('active_work_orders_count') / max(1, $fieldPersonnel->count()), 1) }}
                    </p>
                    <p class="admin-metric-detail">Open assignments per field account</p>
                </article>
            </div>
        </section>

        <section class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="predictive-heading">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <h2 id="predictive-heading" class="text-sm font-semibold text-slate-900">Predictive analytics</h2>
                    <p class="mt-1 text-xs text-slate-500">Forecasts based on historical work order data.</p>
                </div>
                <a class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600 hover:text-emerald-700" href="{{ route('supervisor.predictive-analytics') }}">
                    Open full page
                    <svg class="size-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 10h5l2 2M10 3l2 9m-9 2h6z"/>
                    </svg>
                </a>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-6 lg:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">At risk of overdue</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $predictiveHighRiskCount + $predictiveMediumRiskCount }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">{{ $predictiveHighRiskCount }} high · {{ $predictiveMediumRiskCount }} medium risk</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Crew overloaded</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $predictiveCrewOverloadedCount }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Above projected weekly capacity</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 sm:col-span-2">
                    <h3 class="text-xs font-semibold text-slate-500">Next week forecast</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $predictiveNextWeekCompletions ?? '—' }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Based on 6-week completion trend</p>
                </article>
            </div>
        </section>

        <div class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
            <section id="weekly-throughput" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="throughput-heading">
                <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                    <div>
                        <h2 id="throughput-heading" class="text-sm font-semibold text-slate-900">Weekly throughput</h2>
                        <p class="mt-1 text-xs text-slate-500">Work orders raised against work orders completed.</p>
                    </div>
                    <div class="flex items-center gap-4 text-[11px] font-semibold text-slate-500">
                        <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-slate-300" aria-hidden="true"></span> Raised</span>
                        <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-emerald-600" aria-hidden="true"></span> Completed</span>
                    </div>
                </div>
                @php
                    $throughput = $metrics->weeklyThroughput();
                    $maxThroughput = max(1, collect($throughput)->max(fn (array $week): int => max($week['raised'], $week['completed'])));
                @endphp
                <div class="mt-6 flex items-end gap-2 sm:gap-4">
                    @foreach ($throughput as $week)
                        <div class="flex flex-1 flex-col items-center gap-2">
                            <div class="flex h-32 w-full items-end justify-center gap-1.5">
                                <div class="w-1/2 rounded-t-md bg-slate-200 transition hover:bg-slate-300" style="height: {{ max(4, ($week['raised'] / $maxThroughput) * 100) }}%" title="{{ $week['label'] }}: {{ $week['raised'] }} raised"></div>
                                <div class="w-1/2 rounded-t-md bg-emerald-600 transition hover:bg-emerald-500" style="height: {{ max(4, ($week['completed'] / $maxThroughput) * 100) }}%" title="{{ $week['label'] }}: {{ $week['completed'] }} completed"></div>
                            </div>
                            <p class="text-[10px] font-semibold text-slate-500">{{ $week['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="aging-heading">
                <h2 id="aging-heading" class="text-sm font-semibold text-slate-900">Open work aging</h2>
                <p class="mt-1 text-xs text-slate-500">How long open work orders have been running.</p>
                @php
                    $aging = $metrics->agingBuckets();
                    $agingMax = max(1, max($aging));
                @endphp
                <dl class="mt-5 grid gap-3">
                    @foreach ($aging as $bucket => $count)
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-xs font-medium text-slate-600">{{ $bucket }}</dt>
                                <dd class="text-xs font-bold tabular-nums text-slate-900">{{ number_format($count) }}</dd>
                            </div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $bucket === '15+ days' && $count > 0 ? 'bg-rose-500' : 'bg-emerald-600' }}" style="width: {{ ($count / $agingMax) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </dl>
                <h3 class="mt-6 text-xs font-semibold text-slate-500">Open work by priority</h3>
                <ul class="mt-3 grid gap-2">
                    @foreach ($metrics->priorityMix() as $priority => $count)
                        <li class="flex items-center justify-between gap-3 text-xs">
                            <span class="flex items-center gap-2 font-medium text-slate-600">
                                <x-priority-badge :priority="$priority" />
                            </span>
                            <span class="font-bold tabular-nums text-slate-900">{{ number_format($count) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        @if ($unassignedWorkOrders->isNotEmpty())
            <section class="mt-8 scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <h2 class="text-sm font-semibold text-slate-900">Engineering work requirements · ready to assign</h2>
                    <p class="mt-1 text-xs text-slate-500">Assign a field crew and schedule for each requirement registered by Engineering.</p>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach ($unassignedWorkOrders as $workOrder)
                        <article class="flex flex-col gap-4 px-5 py-4 lg:flex-row lg:items-center lg:justify-between sm:px-6">
    <div class="flex-1 min-w-0">
                                <p class="font-mono text-[11px] font-semibold text-slate-500">{{ $workOrder->work_order_number }} · {{ $workOrder->category }} · {{ $workOrder->priority }}</p>
                                <h3 class="mt-1 text-sm font-semibold text-slate-900">{{ $workOrder->title }}</h3>
                                @if ($workOrder->asset)
                                    <p class="mt-1 text-xs text-slate-500">Asset: {{ $workOrder->asset->asset_number }} · {{ $workOrder->asset->name }}</p>
                                @endif
                            </div>
                            <div class="flex w-full flex-col gap-2 lg:max-w-3xl lg:flex-row lg:items-end">
                                @if ($canAssignWorkOrders)
                                    <form class="grid w-full gap-2 sm:grid-cols-[minmax(12rem,1fr)_minmax(12rem,1fr)_auto]" method="POST" action="{{ route('supervisor.work-orders.assign', $workOrder) }}">
                                        @csrf
                                        <label class="grid gap-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">Field personnel
                                            <select class="h-10 rounded-lg border border-slate-300 bg-white px-3 text-xs font-medium normal-case tracking-normal text-slate-800 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10" name="assigned_personnel_id" required>
                                                <option value="">Select a crew member</option>
                                                @foreach ($fieldPersonnel as $person)
                                                    <option value="{{ $person->id }}">{{ $person->name }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label class="grid gap-1 text-[10px] font-bold uppercase tracking-wide text-slate-500">Schedule
                                            <input class="h-10 rounded-lg border border-slate-300 bg-white px-3 text-xs font-medium normal-case tracking-normal text-slate-800 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10" type="datetime-local" name="scheduled_at">
                                        </label>
                                        <button class="mt-auto inline-flex h-10 items-center justify-center rounded-lg bg-emerald-600 px-4 text-xs font-bold text-white transition hover:bg-emerald-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600 shadow-sm" type="submit">Assign</button>
                                    </form>
                                @endif
                                @if ($canDeleteWorkOrders && $workOrder->canBeDeleted())
                                    <form class="delete-work-order-form" method="POST" action="{{ route('supervisor.work-orders.destroy', $workOrder) }}" data-confirm-title="Delete work order?" data-confirm-message="Delete {{ $workOrder->work_order_number }}? This cannot be undone." data-confirm-label="Delete work order">
                                        @csrf
                                        @method('DELETE')
                                        <button class="inline-flex h-10 w-full items-center justify-center rounded-lg border border-rose-200 bg-white px-4 text-xs font-bold text-rose-600 transition hover:bg-rose-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-500 lg:w-auto" type="button" data-open-delete-confirm>Delete</button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Work orders &amp; dispatch</h2>
                    <p class="mt-1 text-xs text-slate-500">Manage assignments, review submissions, and track active crew capacity on the dedicated Work orders page.</p>
                </div>
                <a class="inline-flex h-10 shrink-0 items-center justify-center rounded-xl bg-emerald-600 px-4 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600" href="{{ route('supervisor.work-orders.index') }}">Open work orders</a>
            </div>
        </section>
    </div>
</div>
@endsection

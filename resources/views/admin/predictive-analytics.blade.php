@extends('layouts.admin')

@section('title', 'Predictive analytics · Admin · DASURECO')

@section('content')

<div class="dashboard-section-layout grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
    <nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Admin navigation">
        <div role="group" aria-labelledby="admin-nav-dashboard">
            <h2 id="admin-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
            <div class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-1">
                <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.dashboard') }}">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/>
                    </svg>
                    Dashboard
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2 bg-emerald-50 text-emerald-700" href="{{ route('admin.predictive-analytics') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="10" cy="10" r="7"/>
                        <path d="M10 3l2 9m-9 2h6z"/>
                    </svg>
                    Predictive analytics
                </a>
            </div>
        </div>
        <x-admin-access-navigation class="border-t border-slate-200 pt-3" :pending-requests="$pendingRegistrationRequests ?? 0" />
    </nav>

    <div class="grid min-w-0 gap-6">
        <section class="scroll-mt-24">
            <div class="admin-page-hero admin-page-heading">
                <div class="max-w-2xl">
                    <p class="admin-page-eyebrow">Predictive analytics</p>
                    <h1 class="admin-page-title">System-wide forecasts</h1>
                    <p class="mt-2 text-xs text-slate-500">Forecasts based on historical work order data across all crews.</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-6 lg:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">At risk of overdue</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $atRiskCount }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">{{ $highRiskCount }} high · {{ $mediumRiskCount }} medium risk</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Crew overloaded</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $overloadedCount }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Above projected weekly capacity</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Crew at capacity</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $atCapacityCount }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">At projected weekly capacity</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 sm:col-span-2">
                    <h3 class="text-xs font-semibold text-slate-500">Next week forecast</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $nextWeekCompletions ?? '—' }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Based on 6-week completion trend</p>
                </article>
            </div>

            @if (count($atRiskList) > 0)
                <div class="mt-8">
                    <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-[.12em] mb-4 block">Work orders at risk</h2>
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Work order</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Category</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Priority</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Assigned to</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Days elapsed</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Risk</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Projected completion</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($atRiskList as $risk)
                                @php
                                    $riskColor = match ($risk['risk']) {
                                        'high' => 'text-rose-600 bg-rose-50/40 border-rose-200',
                                        'medium' => 'text-amber-600 bg-amber-50/40 border-amber-200',
                                        default => 'text-emerald-600 bg-emerald-50/40 border-emerald-200',
                                    };
                                @endphp
                                <tr>
                                    <td class="px-4 py-3">
                                        <span class="font-mono text-[11px] font-semibold text-slate-500">{{ $risk['workOrder']->work_order_number }}</span><br>
                                        <span class="text-xs font-semibold text-slate-900">{{ $risk['workOrder']->title }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $risk['workOrder']->category ?? 'General' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ ucfirst($risk['workOrder']->priority) }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $risk['workOrder']->assignedPersonnel?->name ?? 'Unassigned' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $risk['daysElapsed'] }} days</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-lg border px-2 py-0.5 text-xs font-bold {{ $riskColor }}">{{ ucfirst($risk['risk']) }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">
                                        {{ $risk['projectedCompletion']?->format('M j, Y') ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <a class="text-xs text-emerald-600 hover:text-emerald-700 font-medium" href="{{ route('supervisor.dashboard', ['status' => 'in_progress']) }}">View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm text-center">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-[.12em]">No work orders currently at risk</p>
                    <p class="mt-1 text-xs text-slate-600">All open work orders are tracking within historical cycle-time averages.</p>
                </div>
            @endif

            <div class="mt-8">
                <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-[.12em] mb-4 block">Crew capacity forecast</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Field personnel</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Open work orders</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Weekly capacity</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Projected load</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($crewForecast as $forecast)
                                @php
                                    $loadColor = match ($forecast['status']) {
                                        'overloaded' => 'text-rose-600 bg-rose-50/40 border-rose-200',
                                        'at_capacity' => 'text-amber-600 bg-amber-50/40 border-amber-200',
                                        default => 'text-emerald-600 bg-emerald-50/40 border-emerald-200',
                                    };
                                @endphp
                                <tr>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-semibold text-slate-900">{{ $forecast['personnel']->name }}</span><br>
                                        <span class="text-[10px] text-slate-500">{{ $forecast['personnel']->email }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $forecast['openCount'] }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $forecast['weeklyCapacity'] }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $forecast['projectedLoad'] }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-lg border px-2 py-0.5 text-xs font-bold {{ $loadColor }}">{{ ucfirst(str_replace('_', ' ', $forecast['status'])) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>

@endsection

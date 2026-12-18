@extends('layouts.admin')

@section('title', 'Admin dashboard · DASURECO')

@section('content')

<div class="dashboard-section-layout grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
    <nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Admin navigation">
    <div role="group" aria-labelledby="admin-nav-dashboard">
        <h2 id="admin-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
        <nav class="flex flex-col gap-1">
            <a class="dashboard-section-link flex items-center gap-2 bg-emerald-50 text-emerald-700" href="{{ route('admin.overview') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/>
                </svg>
                Overview
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.delivery-performance') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 16.5h14M4.5 13l3.2-3.5 2.5 2 5.3-6"/>
                    <path d="M12.5 5.5h3v3"/>
                </svg>
                Delivery performance
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.field-crew') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M13.5 16.5v-1.2a2.3 2.3 0 0 0-2.3-2.3H5.8a2.3 2.3 0 0 0-2.3 2.3v1.2"/>
                    <circle cx="8.5" cy="6.2" r="2.7"/>
                    <path d="M14 3.8a2.7 2.7 0 0 1 0 5.2m2.5 7.5v-1.2a2.3 2.3 0 0 0-1.8-2.2"/>
                </svg>
                Field crew
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.work-composition') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3.5" y="4" width="13" height="12" rx="1.5"/>
                    <path d="M6.5 7.5h7m-7 3h7m-7 3h4"/>
                </svg>
                Work composition
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.predictive-analytics') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="10" cy="10" r="7"/>
                    <path d="M10 3l2 9m-9 2h6z"/>
                </svg>
                Predictive analytics
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.diagnostic-analytics') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="5" r="1"/>
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4-4v2"/>
                    <circle cx="12" cy="17" r="1"/>
                </svg>
                Diagnostic analytics
            </a>
            <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.prescriptive-analytics') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-3 7h3m-3 4h3m-9-4h6m-7-4h9"/>
                </svg>
                Prescriptive analytics
            </a>
        </nav>
    </div>
    <div role="group" aria-labelledby="admin-nav-access" class="mt-6 border-t border-slate-200 pt-3">
        <h2 id="admin-nav-access" class="admin-nav-heading">Access management</h2>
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
</nav>
    <div class="grid min-w-0 gap-6">
    <section id="admin-overview" class="scroll-mt-24">
        <div class="admin-page-hero admin-page-heading">
            <div class="max-w-2xl">
                <p class="admin-page-eyebrow">System administration</p>
                <h1 class="admin-page-title">Admin overview</h1>
                <p class="admin-page-description">Good day, {{ auth()->user()->name }}. Here’s the latest across your people and field operations.</p>
            </div>
            <div class="self-end md:shrink-0">
                <p class="text-right text-sm text-slate-300">{{ now()->format('l, F j, Y') }}</p>
            </div>
        </div>
    </section>

    <section id="system-summary" class="grid scroll-mt-24 grid-cols-2 gap-6 xl:grid-cols-4" aria-label="System summary">
        <article class="admin-surface admin-metric border-t-4 border-t-slate-200">
            <h2 class="admin-metric-label admin-summary-label">
                Total users
                <span class="admin-summary-icon bg-slate-100 text-slate-600" aria-hidden="true">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="7" cy="7" r="2.5"/>
                        <path d="M2.8 16v-1.1A2.9 2.9 0 0 1 5.7 12h2.6a2.9 2.9 0 0 1 2.9 2.9V16m1.7-11.4a2.5 2.5 0 0 1 0 5m1.4 2.5a2.8 2.8 0 0 1 2.9 2.8V16"/>
                    </svg>
                </span>
            </h2>
            <p class="admin-metric-value text-slate-900">{{ number_format($totalUsers) }}</p>
            <p class="admin-metric-detail">Across all system roles</p>
        </article>
        <article class="admin-surface admin-metric border-t-4 border-t-emerald-300">
            <h2 class="admin-metric-label admin-summary-label">
                Active users
                <span class="admin-summary-icon bg-emerald-50 text-emerald-700" aria-hidden="true">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="10" cy="10" r="7"/>
                        <path d="m7 10 2 2 4-4"/>
                    </svg>
                </span>
            </h2>
            <p class="admin-metric-value text-slate-900">{{ number_format($activeUsers) }}</p>
            <p class="admin-metric-detail">{{ number_format($inactiveUsers) }} inactive</p>
        </article>
        <a class="admin-surface admin-metric group border-t-4 border-t-amber-300 transition-colors hover:bg-amber-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700" href="{{ route('admin.registration-requests') }}">
            <h2 class="admin-metric-label admin-summary-label">
                Pending requests
                <span class="admin-summary-icon bg-amber-50 text-amber-800" aria-hidden="true">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="10" cy="10" r="7"/>
                        <path d="M10 6.5V10l2.5 1.5"/>
                    </svg>
                </span>
            </h2>
            <p class="admin-metric-value {{ $pendingRegistrationRequests > 0 ? 'text-amber-800' : 'text-slate-900' }}">{{ number_format($pendingRegistrationRequests) }}</p>
            <p class="admin-metric-detail font-medium text-emerald-800 group-hover:underline">Review access requests <span aria-hidden="true">→</span></p>
        </a>
        <article class="admin-surface admin-metric border-t-4 border-t-rose-300">
            <h2 class="admin-metric-label admin-summary-label">
                Urgent work orders
                <span class="admin-summary-icon bg-rose-50 text-rose-700" aria-hidden="true">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 3.5 17 16.5H3L10 3.5Z"/>
                        <path d="M10 8.5v3m0 2.3h.01"/>
                    </svg>
                </span>
            </h2>
            <p class="admin-metric-value {{ $urgentWorkOrders > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($urgentWorkOrders) }}</p>
            <p class="admin-metric-detail">Still open and needing attention</p>
        </article>
    </section>

    <section id="delivery-performance" class="scroll-mt-24" aria-labelledby="delivery-kpi-heading">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <h2 id="delivery-kpi-heading" class="text-lg font-semibold tracking-tight text-slate-900">Delivery performance</h2>
                <p class="mt-1 text-sm text-slate-600">How work orders are progressing across every role.</p>
            </div>
            <p class="text-xs font-semibold text-slate-600">{{ number_format($metrics->total()) }} work orders tracked</p>
        </div>
        <div class="mt-4 grid grid-cols-2 gap-6 md:grid-cols-3">
            <article class="admin-surface admin-metric">
                <h3 class="admin-metric-label">Completion rate</h3>
                <p class="admin-metric-value text-slate-900">{{ number_format($metrics->completionRate(), 1) }}<span class="text-lg font-semibold text-slate-600">%</span></p>
                <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="Completion rate {{ $metrics->completionRate() }} percent">
                    <div class="h-full rounded-full bg-emerald-600" style="width: {{ $metrics->completionRate() }}%"></div>
                </div>
                <p class="admin-metric-detail">{{ number_format($metrics->completed()) }} of {{ number_format($metrics->total()) }} closed</p>
            </article>
            <article class="admin-surface admin-metric">
                <h3 class="admin-metric-label">Open pipeline</h3>
                <p class="admin-metric-value text-slate-900">{{ number_format($metrics->open()) }}</p>
                <p class="admin-metric-detail">Work orders still in flight</p>
            </article>
            <article class="admin-surface admin-metric">
                <h3 class="admin-metric-label">Overdue</h3>
                <p class="admin-metric-value {{ $metrics->overdue() > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($metrics->overdue()) }}</p>
                <p class="admin-metric-detail">Past the scheduled date</p>
            </article>
            <article class="admin-surface admin-metric">
                <h3 class="admin-metric-label">On-time delivery</h3>
                <p class="admin-metric-value text-slate-900">
                    {{ $metrics->onTimeRate() === null ? '—' : number_format($metrics->onTimeRate(), 1) }}
                    @if ($metrics->onTimeRate() !== null)<span class="text-lg font-semibold text-slate-600">%</span>@endif
                </p>
                <p class="admin-metric-detail">Completed by the schedule</p>
            </article>
            <article class="admin-surface admin-metric">
                <h3 class="admin-metric-label">Average cycle time</h3>
                <p class="admin-metric-value text-slate-900">
                    {{ $metrics->averageCycleDays() === null ? '—' : number_format($metrics->averageCycleDays(), 1) }}
                    @if ($metrics->averageCycleDays() !== null)<span class="text-lg font-semibold text-slate-600">d</span>@endif
                </p>
                <p class="admin-metric-detail">Raised to completed</p>
            </article>
            <article class="admin-surface admin-metric">
                <h3 class="admin-metric-label">Low-stock materials</h3>
                <p class="admin-metric-value {{ $lowStockCount > 0 ? 'text-amber-800' : 'text-slate-900' }}">{{ number_format($lowStockCount) }}</p>
                <p class="admin-metric-detail">At or below reorder level</p>
            </article>
        </div>
    </section>

    <div id="weekly-throughput-and-work-aging" class="scroll-mt-24 grid gap-6 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)]">
        <section class="admin-surface p-5 sm:p-6" aria-labelledby="throughput-heading">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
                <div>
                    <h2 id="throughput-heading" class="text-base font-semibold tracking-tight text-slate-900">Weekly throughput</h2>
                    <p class="mt-1 text-xs text-slate-500">Work orders raised against work orders completed.</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold text-slate-600">
                    <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-slate-500" aria-hidden="true"></span> Raised</span>
                    <span class="flex items-center gap-1.5"><span class="size-2.5 rounded-sm bg-emerald-700" aria-hidden="true"></span> Completed</span>
                </div>
            </div>
            @php
                $throughput = $metrics->weeklyThroughput();
                $maxThroughput = max(1, collect($throughput)->max(fn (array $week): int => max($week['raised'], $week['completed'])));
            @endphp
            <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200 bg-slate-50 p-3 focus-visible:-outline-offset-2 focus-visible:outline-emerald-700" tabindex="0" role="region" aria-labelledby="throughput-heading">
                <ul class="grid min-w-[17rem] grid-cols-6 gap-1 sm:gap-2">
                    @foreach ($throughput as $week)
                        <li class="flex min-w-0 flex-col items-center gap-1.5 text-center">
                            <div class="flex h-28 w-full items-end justify-center gap-1 border-b border-slate-300 px-1" aria-hidden="true">
                                <div class="w-1/2 max-w-5 rounded-t-sm bg-slate-500" style="height: {{ ($week['raised'] / $maxThroughput) * 100 }}%"></div>
                                <div class="w-1/2 max-w-5 rounded-t-sm bg-emerald-700" style="height: {{ ($week['completed'] / $maxThroughput) * 100 }}%"></div>
                            </div>
                            <p class="whitespace-nowrap text-[11px] font-semibold text-slate-700">{{ $week['label'] }}</p>
                            <p class="flex flex-wrap items-center justify-center gap-1 text-xs font-semibold tabular-nums">
                                <span class="text-slate-600"><span class="sr-only">Raised: </span>{{ number_format($week['raised']) }}</span>
                                <span class="text-slate-400" aria-hidden="true">/</span>
                                <span class="text-emerald-800"><span class="sr-only">Completed: </span>{{ number_format($week['completed']) }}</span>
                            </p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="admin-surface p-5 sm:p-6" aria-labelledby="aging-heading">
            <h2 id="aging-heading" class="text-base font-semibold tracking-tight text-slate-900">Open work aging</h2>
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

    <div class="grid gap-6 lg:grid-cols-2">
        <section id="crew-performance" class="admin-surface scroll-mt-24 overflow-hidden" aria-labelledby="crew-performance-heading">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 id="crew-performance-heading" class="text-base font-semibold tracking-tight text-slate-900">Field crew performance</h2>
                <p class="mt-1 text-xs text-slate-500">Completed and open assignments per field account.</p>
            </div>
            @if ($crewPerformance->isEmpty())
                <div class="px-6 py-10 text-center">
                    <p class="text-sm font-semibold text-slate-700">No field accounts yet</p>
                    <p class="mt-1 text-xs text-slate-500">Crew throughput appears once field personnel are added.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[28rem] text-left">
                        <thead>
                            <tr class="admin-table-heading">
                                <th class="px-5 py-3 font-bold sm:px-6">Field account</th>
                                <th class="px-5 py-3 text-right font-bold">Open</th>
                                <th class="px-5 py-3 text-right font-bold">Completed</th>
                                <th class="px-5 py-3 text-right font-bold sm:px-6">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($crewPerformance as $member)
                                <tr class="transition-colors hover:bg-slate-50">
                                    <td class="px-5 py-3.5 sm:px-6">
                                        <p class="text-sm font-semibold text-slate-900">{{ $member->name }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $member->email }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-right text-sm tabular-nums text-slate-600">{{ number_format($member->open_total) }}</td>
                                    <td class="px-5 py-3.5 text-right text-sm font-semibold tabular-nums text-emerald-700">{{ number_format($member->completed_total) }}</td>
                                    <td class="px-5 py-3.5 text-right text-sm tabular-nums text-slate-600 sm:px-6">{{ number_format($member->assigned_total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section id="material-risk" class="admin-surface scroll-mt-24 overflow-hidden" aria-labelledby="material-risk-heading">
            <div class="flex flex-col justify-between gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <h2 id="material-risk-heading" class="text-base font-semibold tracking-tight text-slate-900">Material risk</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ number_format($materialCount) }} materials tracked · {{ number_format($assetCount) }} assets registered.</p>
                </div>
                <p class="text-xs font-semibold {{ $lowStockCount > 0 ? 'text-amber-800' : 'text-slate-500' }}">{{ number_format($lowStockCount) }} below reorder level</p>
            </div>
            @if ($lowStockMaterials->isEmpty())
                <div class="px-6 py-10 text-center">
                    <p class="text-sm font-semibold text-slate-700">Inventory is healthy</p>
                    <p class="mt-1 text-xs text-slate-500">No materials are at or below their reorder level.</p>
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($lowStockMaterials as $material)
                        <li class="flex items-center justify-between gap-4 px-5 py-3.5 sm:px-6">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900">{{ $material->name }}</p>
                                <p class="font-mono text-[11px] text-slate-500">{{ $material->sku }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-sm font-semibold tabular-nums text-rose-600">{{ rtrim(rtrim((string) $material->quantity_on_hand, '0'), '.') }} {{ $material->unit }}</p>
                                <p class="text-[11px] text-slate-500">reorder at {{ rtrim(rtrim((string) $material->reorder_level, '0'), '.') }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section id="work-order-pipeline" class="admin-surface scroll-mt-24 overflow-hidden" aria-labelledby="work-order-status-heading">
        <div class="flex flex-col justify-between gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
            <div>
                <h2 id="work-order-status-heading" class="text-base font-semibold tracking-tight text-slate-900">Work order pipeline</h2>
                <p class="mt-1 text-xs text-slate-500">A live snapshot of work moving through the system.</p>
            </div>
            <p class="text-xs font-semibold text-slate-500">{{ number_format($totalWorkOrders) }} total</p>
        </div>
        <div class="grid grid-cols-2 divide-x divide-y divide-slate-100 sm:grid-cols-3 sm:divide-y-0 lg:grid-cols-5">
            @foreach ($workOrderStatuses as $status => $label)
                <div class="px-5 py-4 sm:px-6">
                    <x-status-badge :status="$status" :label="$label" />
                    <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900">{{ number_format($workOrdersByStatus->get($status, 0)) }}</p>
                    @if ($status === \App\Models\WorkOrder::STATUS_FOR_REVIEW)
                        <p class="mt-1 text-[11px] leading-4 text-slate-500">
                            {{ number_format($metrics->awaitingReview()) }} awaiting a decision
                            @if ($metrics->approvedPendingClosure() > 0)
                                <span class="mt-0.5 block font-semibold text-amber-800">{{ number_format($metrics->approvedPendingClosure()) }} approved, ready to close</span>
                            @endif
                        </p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,.85fr)_minmax(0,1.5fr)]">
        <section id="team-composition" class="admin-surface scroll-mt-24 p-5 sm:p-6" aria-labelledby="users-by-role-heading">
            <div>
                <h2 id="users-by-role-heading" class="text-base font-semibold tracking-tight text-slate-900">Team composition</h2>
                <p class="mt-1 text-xs text-slate-500">Users by role · Account distribution across the team.</p>
            </div>
            <dl class="mt-5 grid gap-4">
                @foreach ($roleLabels as $role => $label)
                    @php
                        $roleCount = (int) $usersByRole->get($role, 0);
                        $roleWidth = $totalUsers > 0 ? ($roleCount / $totalUsers) * 100 : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-xs font-medium text-slate-600">{{ $label }}</dt>
                            <dd class="text-xs font-bold tabular-nums text-slate-900">{{ number_format($roleCount) }}</dd>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-100" role="img" aria-label="{{ $label }}: {{ $roleCount }} of {{ $totalUsers }} users">
                            <div class="h-full rounded-full bg-emerald-600" style="width: {{ $roleWidth }}%"></div>
                        </div>
                    </div>
                @endforeach
            </dl>
            <a class="mt-6 inline-flex items-center gap-2 text-xs font-bold text-emerald-700 hover:text-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-600" href="{{ route('admin.registration-requests') }}">
                Manage access requests <span aria-hidden="true">→</span>
            </a>
        </section>

        <section id="recent-activity" class="admin-surface scroll-mt-24 overflow-hidden" aria-labelledby="recent-activity-heading">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 id="recent-activity-heading" class="text-base font-semibold tracking-tight text-slate-900">Recent system activity</h2>
                <p class="mt-1 text-xs text-slate-500">Latest account and operational events.</p>
            </div>
            @if ($recentActivity->isEmpty())
                <div class="px-6 py-12 text-center">
                    <p class="text-sm font-semibold text-slate-700">No activity recorded yet</p>
                    <p class="mt-1 text-xs text-slate-500">Important system actions will appear here.</p>
                </div>
            @else
                <ol class="divide-y divide-slate-100">
                    @foreach ($recentActivity as $activity)
                        <li class="flex gap-3 px-5 py-3.5 sm:px-6 hover:bg-slate-50/50 transition">
                            <span class="mt-0.5 grid size-9 shrink-0 place-items-center rounded-xl bg-emerald-50 text-xs font-bold text-emerald-700 border border-emerald-100" aria-hidden="true">{{ strtoupper(substr($activity->user?->name ?? 'S', 0, 1)) }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs leading-5 text-slate-700">
                                    <span class="font-semibold text-slate-900">{{ $activity->user?->name ?? 'System' }}</span>
                                    {{ \Illuminate\Support\Str::headline($activity->action) }}
                                    @if ($activity->record_type)
                                        <span class="text-slate-500">· {{ class_basename($activity->record_type) }} #{{ $activity->record_id }}</span>
                                    @endif
                                </p>
                                @if ($activity->details)
                                    <p class="mt-0.5 break-words text-xs leading-5 text-slate-500">{{ $activity->details }}</p>
                                @endif
                                <time class="mt-1 block text-[10px] text-slate-600" datetime="{{ $activity->created_at?->toIso8601String() }}">
                                    {{ $activity->created_at?->diffForHumans() ?? 'Time unavailable' }}
                                    @if ($activity->created_at)
                                        <span aria-hidden="true">·</span> {{ $activity->created_at->format('M j, g:i A') }}
                                    @endif
                                </time>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>
</div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Admin overview · DASURECO')

@section('content')

<div class="dashboard-section-layout grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
    <nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Admin navigation">
        <div role="group" aria-labelledby="admin-nav-dashboard">
            <h2 id="admin-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
            <div class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-1">
                <a class="dashboard-section-link inline-flex items-center gap-2 bg-slate-100 text-slate-900" href="{{ route('admin.overview') }}">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/>
                    </svg>
                    Overview
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.delivery-performance') }}">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 16.5h14M4.5 13l3.2-3.5 2.5 2 5.3-6"/>
                        <path d="M12.5 5.5h3v3"/>
                    </svg>
                    Delivery performance
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.field-crew') }}">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M13.5 16.5v-1.2a2.3 2.3 0 0 0-2.3-2.3H5.8a2.3 2.3 0 0 0-2.3 2.3v1.2"/>
                        <circle cx="8.5" cy="6.2" r="2.7"/>
                        <path d="M14 3.8a2.7 2.7 0 0 1 0 5.2m2.5 7.5v-1.2a2.3 2.3 0 0 0-1.8-2.2"/>
                    </svg>
                    Field crew
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.work-composition') }}">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3.5" y="4" width="13" height="12" rx="1.5"/>
                        <path d="M6.5 7.5h7m-7 3h7m-7 3h4"/>
                    </svg>
                    Work composition
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2 bg-emerald-50 text-emerald-700" href="{{ route('admin.predictive-analytics') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="10" cy="10" r="7"/>
                        <path d="M10 3l2 9m-9 2h6z"/>
                    </svg>
                    Predictive analytics
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.diagnostic-analytics') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="5" r="1"/>
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="17" r="1"/>
                    </svg>
                    Diagnostic analytics
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.prescriptive-analytics') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-3 7h3m-3 4h3m-9-4h6m-7-4h9"/>
                    </svg>
                    Prescriptive analytics
                </a>
            </div>
        </div>
        <x-admin-access-navigation class="border-t border-slate-200 pt-3" :pending-requests="$pendingRegistrationRequests" />
    </nav>

    <div class="grid min-w-0 gap-6">
        <section class="scroll-mt-24">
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

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)] mt-8">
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
    </div>
</div>

@endsection

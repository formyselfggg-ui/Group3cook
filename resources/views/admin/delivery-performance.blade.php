@extends('layouts.admin')

@section('title', 'Delivery performance · Admin · DASURECO')

@section('content')

<div class="dashboard-section-layout grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
    <nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Admin navigation">
        <div role="group" aria-labelledby="admin-nav-dashboard">
            <h2 id="admin-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
            <div class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-1">
                <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.overview') }}">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/>
                    </svg>
                    Overview
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2 bg-slate-100 text-slate-900" href="{{ route('admin.delivery-performance') }}">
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
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4-4v2"/>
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
        <x-admin-access-navigation class="border-t border-slate-200 pt-3" :pending-requests="$pendingRegistrationRequests ?? 0" />
    </nav>

    <div class="grid min-w-0 gap-6">
        <section class="scroll-mt-24" aria-labelledby="delivery-kpi-heading">
            <div class="admin-page-hero admin-page-heading">
                <div class="max-w-2xl">
                    <p class="admin-page-eyebrow">Delivery performance</p>
                    <h1 class="admin-page-title">How work orders are progressing</h1>
                    <p class="admin-page-description">Track completion rate, open pipeline, overdue items, on-time delivery, cycle time, and low-stock materials across all roles.</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-6 md:grid-cols-3">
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
    </div>
</div>

@endsection

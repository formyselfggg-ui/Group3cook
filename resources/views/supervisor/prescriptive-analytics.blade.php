@extends('layouts.supervisor')

@section('title', 'Prescriptive analytics · Supervisor · DASURECO')

@section('content')

<div class="dashboard-section-layout grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
    <nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Supervisor dashboard sections">
        <div role="group" aria-labelledby="supervisor-nav-dashboard">
            <h2 id="supervisor-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
            <nav class="flex flex-col gap-1">
                <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('supervisor.dashboard') }}">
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
                <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('supervisor.field-crew') }}">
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
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="17" r="1"/>
                    </svg>
                    Diagnostic analytics
                </a>
                <a class="dashboard-section-link flex items-center gap-2 bg-emerald-50 text-emerald-700" href="{{ route('supervisor.prescriptive-analytics') }}">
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
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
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
        <section class="scroll-mt-24">
            <div class="admin-page-hero admin-page-heading">
                <div class="max-w-2xl">
                    <p class="admin-page-eyebrow">Prescriptive analytics</p>
                    <h1 class="admin-page-title">Recommended actions</h1>
                    <p class="mt-2 text-xs text-slate-500">Prioritized actions based on diagnostic and predictive insights.</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-6 lg:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Total recommendations</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $recommendationCount }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Actions to take</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">High priority</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-rose-600">{{ $highPriorityCount }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Do these first</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 sm:col-span-2">
                    <h3 class="text-xs font-semibold text-slate-500">Sources</h3>
                    <p class="mt-3 text-[11px] text-slate-500">Diagnostic root causes + Predictive risk forecasts</p>
                </article>
            </div>

            @if (count($recommendations) > 0)
                <div class="mt-8 space-y-4">
                    <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-[.12em] mb-4 block">Recommended actions</h2>
                    @foreach ($recommendations as $rec)
                        @php
                            $priorityColor = match ($rec['priority']) {
                                'high' => 'bg-rose-50 text-rose-700 border-rose-200',
                                'medium' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            };
                        @endphp
                        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900">{{ $rec['title'] }}</h3>
                                    <span class="inline-flex items-center rounded-lg border px-2 py-0.5 text-xs font-bold {{ $priorityColor }}">{{ ucfirst($rec['priority']) }} priority</span>
                                </div>
                                <span class="text-xs font-semibold text-slate-900">{{ $rec['count'] }}</span>
                            </div>
                            <p class="mt-1 mb-3 text-sm text-slate-600">{{ $rec['description'] }}</p>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-[.1em] mb-1">Recommended action</p>
                                <p class="text-sm text-slate-700">{{ $rec['action'] }}</p>
                            </div>
                            @if (count($rec['entities']) > 0)
                                <div class="mt-3">
                                    <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-[.1em] mb-1">Related</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($rec['entities'] as $entity)
                                            <span class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs text-slate-700">{{ $entity }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm text-center">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-[.12em]">No recommendations</p>
                    <p class="mt-1 text-xs text-slate-600">All work orders are tracking well — no corrective actions needed at this time.</p>
                </div>
            @endif
        </section>
    </div>
</div>

@endsection

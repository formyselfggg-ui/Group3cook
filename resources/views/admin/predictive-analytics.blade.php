@extends('layouts.admin')

@section('title', 'Predictive analytics Â· Admin Â· DASURECO')

@section('content')

<div class="dashboard-section-layout grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
    <nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Admin navigation">
        <div role="group" aria-labelledby="admin-nav-dashboard">
            <h2 id="admin-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
            <nav class="flex flex-col gap-1">
                <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.overview') }}">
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
                <a class="dashboard-section-link flex items-center gap-2 bg-emerald-50 text-emerald-700" href="{{ route('admin.predictive-analytics') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="10" cy="10" r="7"/>
                        <path d="M10 3l2 9m-9 2h6z"/>
                    </svg>
                    Outlook
                </a>
                <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.diagnostic-analytics') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="5" r="1"/>
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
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
    </nav>
    <div class="grid min-w-0 gap-6">
        <section class="scroll-mt-24">

            {{-- Page heading and back button --}}
            <div class="admin-page-hero admin-page-heading flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="max-w-2xl">
                    <p class="admin-page-eyebrow">AI4I 2020 dataset</p>
                    <h1 class="admin-page-title">Machine Failure Analytics</h1>
                    <p class="mt-2 text-xs text-slate-500">
                        Historical machine operating records and failure classifications.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12.5 4.5 7 10l5.5 5.5M7.5 10H17"/>
                    </svg>
                    Back to Admin Dashboard
                </a>
            </div>

            {{-- Summary cards --}}
            <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-xs font-semibold text-slate-500">Total records</h3>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($machineTotal) }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Imported machine records</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-xs font-semibold text-slate-500">Machine failures</h3>
                    <p class="mt-3 text-3xl font-semibold text-rose-600">{{ number_format($machineFailures) }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Records labeled as failures</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-xs font-semibold text-slate-500">No failure recorded</h3>
                    <p class="mt-3 text-3xl font-semibold text-emerald-600">{{ number_format($noMachineFailures) }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Records without failure labels</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-xs font-semibold text-slate-500">Failure rate</h3>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($machineFailureRate, 2) }}%</p>
                    <p class="mt-2 text-[11px] text-slate-500">Failures divided by total records</p>
                </article>
            </div>

            {{-- Chart data --}}
            <script type="application/json" id="machine-analytics-data">
                @json($machineChartData)
            </script>

            {{-- Charts --}}
            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-slate-900">Machine failure distribution</h3>
                    <p class="mt-1 text-xs text-slate-500">Comparison of failure and non-failure records.</p>
                    <div class="relative mx-auto mt-5 h-72 max-w-sm">
                        <canvas id="machineFailureChart" aria-label="Machine failure distribution chart"></canvas>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-slate-900">Failures by product type</h3>
                    <p class="mt-1 text-xs text-slate-500">Number of failure records for each product type.</p>
                    <div class="relative mt-5 h-72">
                        <canvas id="machineTypeChart" aria-label="Failures by product type chart"></canvas>
                    </div>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
                    <h3 class="text-sm font-semibold text-slate-900">Recorded failure causes</h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Counts for each failure category. A record may contain more than one failure flag.
                    </p>
                    <div class="relative mt-5 h-80">
                        <canvas id="machineCauseChart" aria-label="Recorded machine failure causes chart"></canvas>
                    </div>
                </article>
            </div>

            <p class="mt-4 text-xs leading-5 text-slate-500">
                Dataset note: These charts summarize historical labeled records. They do not represent live machine conditions or predictions from a trained machine-learning model.
            </p>
        </section>
    </div>
</div>

@endsection

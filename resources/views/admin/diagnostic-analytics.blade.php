@extends('layouts.admin')

@section('title', 'Diagnostic analytics Ãƒâ€šÃ‚Â· Admin Ãƒâ€šÃ‚Â· DASURECO')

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
                <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('admin.predictive-analytics') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="10" cy="10" r="7"/>
                        <path d="M10 3l2 9m-9 2h6z"/>
                    </svg>
                    Outlook
                </a>
                <a class="dashboard-section-link flex items-center gap-2 bg-rose-50 text-rose-700" href="{{ route('admin.diagnostic-analytics') }}">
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
    <section>
        <div class="admin-page-hero admin-page-heading">
            <div class="max-w-2xl">
                <p class="admin-page-eyebrow">Diagnostic analytics</p>
                <h1 class="admin-page-title">Machine Failure Diagnostics</h1>
                <p class="mt-2 text-xs text-slate-500">
                    Analysis of historical AI4I 2020 machine failure records and operating conditions.
                </p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Total machine records</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($machineTotal) }}</p>
                <p class="mt-2 text-xs text-slate-500">Records in the AI4I dataset</p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Recorded failures</p>
                <p class="mt-3 text-3xl font-semibold text-rose-600">{{ number_format($machineFailures) }}</p>
                <p class="mt-2 text-xs text-slate-500">Records marked as machine failure</p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">No recorded failure</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($machineTotal - $machineFailures) }}</p>
                <p class="mt-2 text-xs text-slate-500">Records without a failure flag</p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">Machine failure rate</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($machineFailureRate, 2) }}%</p>
                <p class="mt-2 text-xs text-slate-500">Share of all machine records</p>
            </article>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Recorded Failure Causes</h2>
                <p class="mt-1 text-xs text-slate-500">Occurrences of the five recorded failure modes.</p>
                <div class="relative mt-5 h-80">
                    <canvas id="diagnosticCauseChart"></canvas>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Operating Condition Comparison</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Percentage difference in average measurements for failed machines compared with machines without recorded failures.
                </p>
                <div class="relative mt-5 h-80">
                    <canvas id="diagnosticConditionChart"></canvas>
                </div>
            </article>
        </div>

        <article class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Failure Rate by Machine Type</h2>
            <p class="mt-1 text-xs text-slate-500">Comparison of recorded failures across machine product types.</p>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-3 py-3">Machine type</th>
                            <th class="px-3 py-3">Total records</th>
                            <th class="px-3 py-3">Failures</th>
                            <th class="px-3 py-3">Failure rate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($failureByType as $item)
                            <tr>
                                <td class="px-3 py-3 font-semibold text-slate-900">{{ $item['type'] }}</td>
                                <td class="px-3 py-3 text-slate-600">{{ number_format($item['total']) }}</td>
                                <td class="px-3 py-3 text-slate-600">{{ number_format($item['failures']) }}</td>
                                <td class="px-3 py-3 font-semibold text-slate-900">{{ number_format($item['rate'], 2) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Diagnostic Data Notes</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-slate-600">
                <li>Failure-cause flags may overlap, so their occurrences should not be added together as unique failed machines.</li>
                <li>Operating-condition values compare historical averages, not live sensor readings.</li>
                <li>These visualizations describe recorded patterns; they do not establish that a particular operating condition caused a failure.</li>
            </ul>
        </div>

        <script type="application/json" id="diagnostic-machine-data">
            @json($diagnosticChartData)
        </script>
    </section>
</div>
</div>
@endsection

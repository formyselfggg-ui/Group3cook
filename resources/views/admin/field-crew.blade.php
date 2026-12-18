@extends('layouts.admin')

@section('title', 'Field crew · Admin · DASURECO')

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
                <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.delivery-performance') }}">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 16.5h14M4.5 13l3.2-3.5 2.5 2 5.3-6"/>
                        <path d="M12.5 5.5h3v3"/>
                    </svg>
                    Delivery performance
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2 bg-slate-100 text-slate-900" href="{{ route('admin.field-crew') }}">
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
        <section class="scroll-mt-24 overflow-hidden" aria-labelledby="crew-performance-heading">
            <div class="admin-page-hero admin-page-heading">
                <div class="max-w-2xl">
                    <p class="admin-page-eyebrow">Field crew performance</p>
                    <h1 class="admin-page-title">Completed and open assignments per field account</h1>
                    <p class="admin-page-description">See which field personnel are carrying the most open and completed work orders.</p>
                </div>
            </div>

            <div class="mt-6 border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 id="crew-performance-heading" class="text-base font-semibold tracking-tight text-slate-900">Field crew performance</h2>
                <p class="mt-1 text-xs text-slate-500">Completed and open assignments per field account.</p>
            </div>

            @if ($crewPerformance->isEmpty())
                <div class="mt-4 px-6 py-10 text-center">
                    <p class="text-sm font-semibold text-slate-700">No field accounts yet</p>
                    <p class="mt-1 text-xs text-slate-500">Crew throughput appears once field personnel are added.</p>
                </div>
            @else
                <div class="mt-4 overflow-x-auto">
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
    </div>
</div>

@endsection

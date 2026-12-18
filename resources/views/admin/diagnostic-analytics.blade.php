@extends('layouts.admin')

@section('title', 'Diagnostic analytics · Admin · DASURECO')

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
                <a class="dashboard-section-link inline-flex items-center gap-2 bg-rose-50 text-rose-700" href="{{ route('admin.diagnostic-analytics') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="5" r="1"/>
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="17" r="1"/>
                    </svg>
                    Diagnostic analytics
                </a>
            </div>
        </div>
        <x-admin-access-navigation class="border-t border-slate-200 pt-3" :pending-requests="$pendingRegistrationRequests ?? 0" />
    </nav>

    <div class="grid min-w-0 gap-6">
        <section class="scroll-mt-24">
            <div class="admin-page-hero admin-page-heading">
                <div class="max-w-2xl">
                    <p class="admin-page-eyebrow">Diagnostic analytics</p>
                    <h1 class="admin-page-title">Overdue root causes</h1>
                    <p class="mt-2 text-xs text-slate-500">System-wide view of why work orders miss scheduled dates.</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-6 lg:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Open work orders</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $summary['totalOpen'] }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Not yet completed</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Overdue</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-rose-600">{{ $summary['overdueCount'] }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Past scheduled date</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Overdue rate</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $summary['overdueRate'] }}%</p>
                    <p class="mt-2 text-[11px] text-slate-500">Share of open work orders late</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 sm:col-span-2">
                    <h3 class="text-xs font-semibold text-slate-500">Avg days overdue</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $averageDaysOverdue ?? '—' }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Average days past scheduled date</p>
                </article>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                <div>
                    <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-[.12em] mb-4 block">Overdue by category</h2>
                    <div class="space-y-3">
                        @foreach ($byCategory as $item)
                            @php
                                $barWidth = $item['total'] > 0 ? ($item['overdue'] / $item['total']) * 100 : 0;
                                $color = $item['rate'] >= 50 ? 'bg-rose-500' : ($item['rate'] >= 25 ? 'bg-amber-500' : 'bg-emerald-500');
                            @endphp
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="font-semibold text-slate-900">{{ $item['key'] }}</span>
                                    <span class="text-slate-500">{{ $item['rate'] }}%</span>
                                </div>
                                <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $color }}" style="width: {{ $barWidth }}%"></div>
                                </div>
                                <div class="text-[10px] text-slate-500 mt-1">{{ $item['overdue'] }} of {{ $item['total'] }} overdue</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-[.12em] mb-4 block">Overdue by priority</h2>
                    <div class="space-y-3">
                        @foreach ($byPriority as $item)
                            @php
                                $barWidth = $item['total'] > 0 ? ($item['overdue'] / $item['total']) * 100 : 0;
                                $color = $item['rate'] >= 50 ? 'bg-rose-500' : ($item['rate'] >= 25 ? 'bg-amber-500' : 'bg-emerald-500');
                            @endphp
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="font-semibold text-slate-900">{{ ucfirst($item['key']) }}</span>
                                    <span class="text-slate-500">{{ $item['rate'] }}%</span>
                                </div>
                                <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $color }}" style="width: {{ $barWidth }}%"></div>
                                </div>
                                <div class="text-[10px] text-slate-500 mt-1">{{ $item['overdue'] }} of {{ $item['total'] }} overdue</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                <div>
                    <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-[.12em] mb-4 block">Overdue by field personnel</h2>
                    <div class="space-y-3">
                        @foreach ($byPersonnel as $item)
                            @php
                                $barWidth = $item['total'] > 0 ? ($item['overdue'] / $item['total']) * 100 : 0;
                                $color = $item['rate'] >= 50 ? 'bg-rose-500' : ($item['rate'] >= 25 ? 'bg-amber-500' : 'bg-emerald-500');
                            @endphp
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="font-semibold text-slate-900">{{ $item['key'] ?? 'Unassigned' }}</span>
                                    <span class="text-slate-500">{{ $item['rate'] }}%</span>
                                </div>
                                <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $color }}" style="width: {{ $barWidth }}%"></div>
                                </div>
                                <div class="text-[10px] text-slate-500 mt-1">{{ $item['overdue'] }} of {{ $item['total'] }} overdue</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-[.12em] mb-4 block">Overdue by asset</h2>
                    <div class="space-y-3">
                        @foreach ($byAsset as $item)
                            @php
                                $barWidth = $item['total'] > 0 ? ($item['overdue'] / $item['total']) * 100 : 0;
                                $color = $item['rate'] >= 50 ? 'bg-rose-500' : ($item['rate'] >= 25 ? 'bg-amber-500' : 'bg-emerald-500');
                            @endphp
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <span class="font-semibold text-slate-900">{{ $item['key'] ?? 'Unassigned' }}</span>
                                    <span class="text-slate-500">{{ $item['rate'] }}%</span>
                                </div>
                                <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $color }}" style="width: {{ $barWidth }}%"></div>
                                </div>
                                <div class="text-[10px] text-slate-500 mt-1">{{ $item['overdue'] }} of {{ $item['total'] }} overdue</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <h2 class="text-xs font-semibold text-slate-900 uppercase tracking-[.12em] mb-4 block">Overdue work orders</h2>
                @if (count($overdueList) > 0)
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Work order</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Category</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Priority</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Assigned to</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Scheduled</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase">Days overdue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($overdueList as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <span class="font-mono text-[11px] font-semibold text-slate-500">{{ $item['workOrder']->work_order_number }}</span><br>
                                        <span class="text-xs font-semibold text-slate-900">{{ $item['workOrder']->title }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $item['workOrder']->category ?? 'General' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ ucfirst($item['workOrder']->priority) }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $item['workOrder']->assignedPersonnel?->name ?? 'Unassigned' }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $item['workOrder']->scheduled_at?->format('M j, Y') ?? '—' }}</td>
                                    <td class="px-4 py-3 text-rose-600 font-semibold">{{ $item['daysOverdue'] }} days</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm text-center">
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-[.12em]">No overdue work orders</p>
                        <p class="mt-1 text-xs text-slate-600">All open work orders are on track.</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

@endsection

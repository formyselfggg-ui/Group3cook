@extends('layouts.admin')

@section('title', 'Work composition · Admin · DASURECO')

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
                <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.field-crew') }}">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M13.5 16.5v-1.2a2.3 2.3 0 0 0-2.3-2.3H5.8a2.3 2.3 0 0 0-2.3 2.3v1.2"/>
                        <circle cx="8.5" cy="6.2" r="2.7"/>
                        <path d="M14 3.8a2.7 2.7 0 0 1 0 5.2m2.5 7.5v-1.2a2.3 2.3 0 0 0-1.8-2.2"/>
                    </svg>
                    Field crew
                </a>
                <a class="dashboard-section-link inline-flex items-center gap-2 bg-slate-100 text-slate-900" href="{{ route('admin.work-composition') }}">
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
        <section class="scroll-mt-24">
            <div class="admin-page-hero admin-page-heading">
                <div class="max-w-2xl">
                    <p class="admin-page-eyebrow">Work composition</p>
                    <h1 class="admin-page-title">Work order pipeline, team composition &amp; recent activity</h1>
                    <p class="admin-page-description">A combined view of work moving through the system, team distribution by role, and the latest operational events.</p>
                </div>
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

            <div class="grid gap-6 lg:grid-cols-[minmax(0,.85fr)_minmax(0,1.5fr)] mt-8">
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
        </section>
    </div>
</div>

@endsection

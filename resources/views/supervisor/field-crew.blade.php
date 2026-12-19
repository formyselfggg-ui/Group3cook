@extends('layouts.supervisor')

@section('title', 'Field crew · Supervisor · DASURECO')

@section('content')

<div class="dashboard-section-layout grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
    <nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Supervisor dashboard sections">
        <div role="group" aria-labelledby="supervisor-nav-dashboard">
            <h2 id="supervisor-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
            <nav class="flex flex-col gap-1">
                <a class="dashboard-section-link flex items-center gap-2" href="{{ route('supervisor.dashboard') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="5.5" height="5.5" rx="1"/>
                        <rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/>
                        <rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/>
                        <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/>
                    </svg>
                    Overview
                </a>
                <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('supervisor.work-orders.index') }}">
                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7 4.5h6M6 3.5h8a1.5 1.5 0 0 1 1.5 1.5v10.5A1.5 1.5 0 0 1 14 17H6a1.5 1.5 0 0 1-1.5-1.5V5A1.5 1.5 0 0 1 6 3.5Z"/>
                        <path d="M7.5 9h5m-5 3.5h3.5"/>
                    </svg>
                    Work orders
                </a>
                <a class="dashboard-section-link flex items-center gap-2 bg-emerald-50 text-emerald-700" href="{{ route('supervisor.field-crew') }}">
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
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4-4v2"/>
                        <circle cx="12" cy="17" r="1"/>
                    </svg>
                    Diagnostic analytics
                </a>
                <a class="dashboard-section-link flex items-center gap-2 text-slate-600 hover:text-slate-900 hover:bg-slate-50" href="{{ route('supervisor.prescriptive-analytics') }}">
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
        @endif
    </nav>

    <div class="grid min-w-0 gap-6">
        <section class="scroll-mt-24">
            <div class="admin-page-hero admin-page-heading">
                <div class="max-w-2xl">
                    <p class="admin-page-eyebrow">Field crew management</p>
                    <h1 class="admin-page-title">Field crew &amp; work orders</h1>
                    <p class="admin-page-description">View all field personnel, their workload, and create or assign new work orders.</p>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-6 lg:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Field personnel</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $fieldPersonnel->count() }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Active field accounts</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Open assignments</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $fieldPersonnel->sum('active_work_orders_count') }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Not yet completed</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <h3 class="text-xs font-semibold text-slate-500">Unassigned work</h3>
                    <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">{{ $unassignedWorkOrders->count() }}</p>
                    <p class="mt-2 text-[11px] text-slate-500">Pending without personnel</p>
                </article>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_1.5fr]">
                <section class="scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                        <h2 class="text-base font-semibold tracking-tight text-slate-900">Field personnel</h2>
                        <p class="mt-1 text-xs text-slate-500">Active crew members and their workload.</p>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($fieldPersonnel as $person)
                            <div class="px-5 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ $person->name }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $person->email }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-semibold text-slate-900">{{ $person->active_work_orders_count }}</p>
                                        <p class="text-[10px] text-slate-500">open</p>
                                    </div>
                                </div>
                                <div class="mt-2 text-[10px] font-semibold text-slate-500">
                                    {{ $person->completed_work_orders_count }} completed
                                </div>
                            </div>
                        @empty
                            <div class="px-6 py-10 text-center">
                                <p class="text-sm font-semibold text-slate-700">No field personnel</p>
                                <p class="mt-1 text-xs text-slate-500">No active field accounts found.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="scroll-mt-24 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col justify-between gap-1 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                        <div>
                            <h2 class="text-base font-semibold tracking-tight text-slate-900">Unassigned work orders</h2>
                            <p class="mt-1 text-xs text-slate-500">Pending work waiting to be assigned.</p>
                        </div>
                        @if ($unassignedWorkOrders->isEmpty())
                            <a class="text-xs text-emerald-600 hover:text-emerald-700 font-medium" href="{{ route('supervisor.dashboard') }}">
                                Back to dashboard <span aria-hidden="true">→</span>
                            </a>
                        @endif
                    </div>

                    @if ($unassignedWorkOrders->isEmpty())
                        <div class="px-6 py-12 text-center">
                            <p class="text-sm font-semibold text-slate-700">No unassigned work orders</p>
                            <p class="mt-1 text-xs text-slate-500">All pending work has been assigned.</p>
                        </div>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach ($unassignedWorkOrders as $workOrder)
                                <div class="px-5 py-4 sm:px-6">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $workOrder->title }}</p>
                                            <p class="text-[11px] font-mono text-slate-500">{{ $workOrder->work_order_number }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $workOrder->category ?? 'General' }} · {{ ucfirst($workOrder->priority) }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $workOrder->asset?->name ?? 'No asset' }}</p>
                                        </div>
                                        <form action="{{ route('supervisor.work-orders.assign', $workOrder) }}" method="POST" class="inline">
                                            @csrf
                                            <select name="assigned_personnel_id" class="border border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-emerald-500 outline-none">
                                                <option value="" disabled selected>Assign to...</option>
                                                @foreach ($fieldPersonnel as $person)
                                                    <option value="{{ $person->id }}">{{ $person->name }}</option>
                                                @endforeach
                                            </select>
                                            <input type="date" name="scheduled_at" class="border border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-emerald-500 outline-none ml-2">
                                            <button type="submit" class="bg-emerald-600 text-white px-3 py-1.5 text-xs rounded-lg hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                                Assign
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <section class="scroll-mt-24 mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                    <h2 class="text-base font-semibold tracking-tight text-slate-900">Create and assign work order</h2>
                    <p class="mt-1 text-xs text-slate-500">Set the priority, field personnel, related asset, and schedule.</p>
                </div>
                <form action="{{ route('supervisor.work-orders.store') }}" method="POST" class="px-5 py-4 sm:px-6">
                    @csrf
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-[.1em] mb-1">Title</label>
                            <input type="text" name="title" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-[.1em] mb-1">Category</label>
                            <input type="text" name="category" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-[.1em] mb-1">Priority</label>
                            <select name="priority" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                                @foreach ($priorities as $key => $label)
                                    <option value="{{ $key }}">{{ ucfirst($label) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-[.1em] mb-1">Field personnel</label>
                            <select name="assigned_personnel_id" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="" disabled selected>Select person...</option>
                                @foreach ($fieldPersonnel as $person)
                                    <option value="{{ $person->id }}">{{ $person->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-[.1em] mb-1">Related asset</label>
                            <select name="asset_id" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                                <option value="">No asset</option>
                                @foreach ($assets as $asset)
                                    <option value="{{ $asset->id }}">{{ $asset->asset_number }} - {{ $asset->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-[.1em] mb-1">Scheduled date</label>
                            <input type="date" name="scheduled_at" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        </div>
                        <div class="lg:col-span-3">
                            <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-[.1em] mb-1">Description</label>
                            <textarea name="description" rows="3" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none"></textarea>
                        </div>
                        <div class="lg:col-span-3">
                            <button type="submit" class="bg-emerald-600 text-white px-5 py-2 rounded-lg font-medium hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                Create and assign work order
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </section>
    </div>
</div>

@endsection

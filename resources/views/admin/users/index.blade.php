@extends('layouts.admin-management')

@section('title', 'User accounts · DASURECO')

@section('managementHeader')
    <section class="admin-page-hero admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">System administration</p>
            <h1 class="admin-page-title">User accounts</h1>
            <p class="admin-page-description">Create accounts, assign roles, and deactivate access for people who have left the team.</p>
        </div>
        <div class="flex flex-wrap items-center justify-end gap-2 self-end">
            <a class="admin-secondary-action h-10" href="{{ route('admin.dashboard') }}">
                <span aria-hidden="true">←</span> Back to admin overview
            </a>
            <a class="admin-primary-action inline-flex h-10 shrink-0 items-center justify-center gap-2 px-4 text-sm transition-colors" href="{{ route('admin.users.create') }}">
                <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 4v12m-6-6h12"/></svg>
                New account
            </a>
        </div>
    </section>
@endsection

@section('managementContent')
    <section class="admin-surface overflow-hidden" aria-labelledby="account-directory-heading">
        <header class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 border-b border-slate-200 px-5 py-4 sm:px-6">
            <h2 id="account-directory-heading" class="text-base font-semibold tracking-tight text-slate-900">Account directory</h2>
            <p class="text-sm tabular-nums text-slate-600">{{ number_format($users->total()) }} {{ \Illuminate\Support\Str::plural('account', $users->total()) }} found</p>
        </header>
        <form class="grid items-end gap-4 border-b border-slate-200 bg-slate-50/60 px-5 py-4 sm:grid-cols-2 sm:px-6 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)_minmax(0,1fr)_auto]" method="GET" action="{{ route('admin.users.index') }}">
            <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">Search
                <span class="relative block">
                    <svg class="pointer-events-none absolute inset-y-0 left-3 my-auto size-4 text-slate-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                        <circle cx="8.5" cy="8.5" r="4.5"/>
                        <path d="m12 12 4 4"/>
                    </svg>
                    <input class="admin-filter-field pl-9 font-normal" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Name or email">
                </span>
            </label>
            <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">Role
                <select class="admin-filter-field font-normal" name="role">
                    <option value="">All roles</option>
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['role'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="grid min-w-0 gap-1.5 text-xs font-semibold text-slate-600">Status
                <select class="admin-filter-field font-normal" name="status">
                    <option value="">All accounts</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option>
                </select>
            </label>
            <div class="flex flex-wrap gap-2">
                <button class="admin-primary-action inline-flex h-10 items-center justify-center px-4 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700" type="submit">Apply filters</button>
                <a class="admin-secondary-action h-10" href="{{ route('admin.users.index') }}">Clear</a>
            </div>
        </form>

        @if ($users->isEmpty())
            <div class="px-6 py-6">
                <x-empty-state
                    icon="inbox"
                    title="No accounts match these filters"
                    description="Clear the filters or create a new account to get started."
                />
            </div>
        @else
            <div class="overflow-x-auto focus-visible:-outline-offset-2 focus-visible:outline-emerald-700" tabindex="0" role="region" aria-labelledby="account-directory-heading">
                <table class="w-full min-w-[46rem] text-left">
                    <thead>
                        <tr class="admin-table-heading">
                            <th scope="col" class="px-5 py-3 font-semibold sm:px-6">Account</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Role</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Extra permissions</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold sm:px-6">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr class="transition-colors hover:bg-slate-50">
                                <td class="px-5 py-4 sm:px-6">
                                    <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                                    <p class="mt-1 text-xs text-slate-600">{{ $user->email }}</p>
                                </td>
                                <td class="px-5 py-4 text-sm text-slate-700">{{ $roles[$user->role] ?? $user->role }}</td>
                                <td class="px-5 py-4">
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-100 px-2.5 py-1 text-xs font-semibold leading-4 text-emerald-800">
                                            <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold leading-4 text-slate-600">
                                            <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-500">
                                    @if ($user->permissions->isEmpty())
                                        <span class="text-slate-600">Role defaults only</span>
                                    @else
                                        {{ $user->permissions->pluck('label')->join(', ') }}
                                    @endif
                                </td>
                                <td class="px-5 py-4 sm:px-6">
                                    <div class="flex flex-wrap items-center justify-end gap-2">
                                        <a class="admin-secondary-action h-9 text-xs" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                                            @csrf
                                            <button class="inline-flex h-9 items-center justify-center rounded-lg border bg-white px-3 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 {{ $user->is_active ? 'border-rose-200 text-rose-700 hover:bg-rose-50 focus-visible:outline-rose-700' : 'border-emerald-200 text-emerald-800 hover:bg-emerald-50 focus-visible:outline-emerald-700' }}" type="submit">
                                                {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="border-t border-slate-200 px-4 py-4 sm:px-6">
                    {{ $users->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection

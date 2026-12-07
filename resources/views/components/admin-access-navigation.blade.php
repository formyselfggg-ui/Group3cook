@props(['showOverview' => false, 'pendingRequests' => 0])

<div {{ $attributes->merge(['role' => 'group', 'aria-labelledby' => 'admin-nav-access']) }}>
    <h2 id="admin-nav-access" class="admin-nav-heading">Access management</h2>
    <div class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-1">
        @if ($showOverview)
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.dashboard') }}">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <rect x="3" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/>
                </svg>
                Overview
            </a>
        @endif
        @if (auth()->user()->hasPermissionTo(\App\Models\Permission::MANAGE_USERS))
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.users.index') }}"
                @if (request()->routeIs('admin.users.*')) aria-current="{{ request()->routeIs('admin.users.index') ? 'page' : 'location' }}" @endif>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="7" cy="7" r="2.5"/>
                    <circle cx="14" cy="8" r="2"/>
                    <path d="M2.8 16v-1.1A2.9 2.9 0 0 1 5.7 12h2.6a2.9 2.9 0 0 1 2.9 2.9V16m1.1-3.8h1.1a2.5 2.5 0 0 1 2.5 2.5v1.3"/>
                </svg>
                User accounts
            </a>
        @endif
        @if (auth()->user()->hasPermissionTo(\App\Models\Permission::MANAGE_PERMISSIONS))
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.roles.index') }}"
                @if (request()->routeIs('admin.roles.index')) aria-current="page" @endif>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 2.8 16 5v4.4c0 3.6-2.4 6.2-6 7.8-3.6-1.6-6-4.2-6-7.8V5l6-2.2Z"/>
                    <path d="m7.5 9.8 1.7 1.7 3.5-3.7"/>
                </svg>
                Roles &amp; permissions
            </a>
        @endif
        <a class="dashboard-section-link inline-flex items-center justify-between gap-2" href="{{ route('admin.registration-requests') }}"
            @if (request()->routeIs('admin.registration-requests', 'admin.access-requests.index')) aria-current="page" @endif>
            <span class="inline-flex min-w-0 items-center gap-2">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 3.5h8l4 4v9H4v-13Z"/>
                    <path d="M12 3.5v4h4m-9 3h6m-6 3h6"/>
                </svg>
                Review requests
            </span>
            @if ($pendingRequests > 0)
                <span class="grid min-w-5 shrink-0 place-items-center rounded-full bg-emerald-50 px-1.5 py-0.5 text-xs font-semibold text-emerald-800 tabular-nums">{{ $pendingRequests }}</span>
            @endif
        </a>
    </div>
</div>

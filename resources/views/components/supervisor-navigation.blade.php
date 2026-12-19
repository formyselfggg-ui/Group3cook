<nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Supervisor dashboard sections">
    <div role="group" aria-labelledby="supervisor-nav-dashboard">
        <h2 id="supervisor-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
        <div class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-1">
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('supervisor.dashboard') }}"
                @if (request()->routeIs('supervisor.dashboard')) aria-current="page" @endif>
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/>
                </svg>
                Overview
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ request()->routeIs('supervisor.dashboard') ? '#performance' : route('supervisor.dashboard').'#performance' }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 16.5h14M4.5 13l3.2-3.5 2.5 2 5.3-6"/>
                    <path d="M12.5 5.5h3v3"/>
                </svg>
                Delivery performance
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('supervisor.work-orders.index') }}"
                @if (request()->routeIs('supervisor.work-orders.*')) aria-current="page" @endif>
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7 4.5h6M6 3.5h8a1.5 1.5 0 0 1 1.5 1.5v10.5A1.5 1.5 0 0 1 14 17H6a1.5 1.5 0 0 1-1.5-1.5V5A1.5 1.5 0 0 1 6 3.5Z"/>
                    <path d="M7.5 9h5m-5 3.5h3.5"/>
                </svg>
                Work orders
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('supervisor.field-crew') }}"
                @if (request()->routeIs('supervisor.field-crew')) aria-current="page" @endif>
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M13.5 16.5v-1.2a2.3 2.3 0 0 0-2.3-2.3H5.8a2.3 2.3 0 0 0-2.3 2.3v1.2"/>
                    <circle cx="8.5" cy="6.2" r="2.7"/>
                    <path d="M14 3.8a2.7 2.7 0 0 1 0 5.2m2.5 7.5v-1.2a2.3 2.3 0 0 0-1.8-2.2"/>
                </svg>
                Field crew
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('supervisor.predictive-analytics') }}"
                @if (request()->routeIs('supervisor.predictive-analytics')) aria-current="page" @endif>
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="10" cy="10" r="7"/>
                    <path d="M10 3l2 9m-9 2h6z"/>
                </svg>
                Outlook
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('supervisor.diagnostic-analytics') }}"
                @if (request()->routeIs('supervisor.diagnostic-analytics')) aria-current="page" @endif>
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="9" r="5"/>
                    <path d="m13 13 3.5 3.5"/>
                </svg>
                Diagnostic analytics
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('supervisor.prescriptive-analytics') }}"
                @if (request()->routeIs('supervisor.prescriptive-analytics')) aria-current="page" @endif>
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7.5 4.5h5M6 3.5h8a1.5 1.5 0 0 1 1.5 1.5v10.5A1.5 1.5 0 0 1 14 17H6a1.5 1.5 0 0 1-1.5-1.5V5A1.5 1.5 0 0 1 6 3.5Z"/>
                    <path d="m7.5 10 1.7 1.7 3.3-3.4"/>
                </svg>
                Prescriptive analytics
            </a>
        </div>
    </div>
    @if (auth()->user()->role === \App\Models\User::ROLE_ADMIN)
    <div role="group" aria-labelledby="supervisor-nav-access" class="mt-6 border-t border-slate-200 pt-3">
        <h2 id="supervisor-nav-access" class="admin-nav-heading">Access management</h2>
        <div class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-1">
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.users.index') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="7" cy="7" r="2.5"/>
                    <circle cx="14" cy="8" r="2"/>
                    <path d="M2.8 16v-1.1A2.9 2.9 0 0 1 5.7 12h2.6a2.9 2.9 0 0 1 2.9 2.9V16m1.1-3.8h1.1a2.5 2.5 0 0 1 2.5 2.5v1.3"/>
                </svg>
                User accounts
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.roles.index') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 2.8 16 5v4.4c0 3.6-2.4 6.2-6 7.8-3.6-1.6-6-4.2-6-7.8V5l6-2.2Z"/>
                    <path d="m7.5 9.8 1.7 1.7 3.5-3.7"/>
                </svg>
                Roles &amp; permissions
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.registration-requests') }}">
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 3.5h8l4 4v9H4v-13Z"/>
                    <path d="M12 3.5v4h4m-9 3h6m-6 3h6"/>
                </svg>
                Review requests
            </a>
        </div>
    </div>
    @endif
</nav>

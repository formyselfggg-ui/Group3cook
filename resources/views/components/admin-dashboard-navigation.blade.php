@props(['pendingRequests' => 0])

<nav class="dashboard-section-nav admin-section-nav admin-surface flex flex-col gap-3 p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Admin navigation">
    <div role="group" aria-labelledby="admin-nav-dashboard">
        <h2 id="admin-nav-dashboard" class="admin-nav-heading">Dashboard sections</h2>
        <div class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-1">
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.overview') }}"
                @if (request()->routeIs('admin.overview', 'admin.dashboard')) aria-current="page" @endif>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="3" width="5.5" height="5.5" rx="1"/>
                    <rect x="3" y="11.5" width="5.5" height="5.5" rx="1"/>
                    <rect x="11.5" y="11.5" width="5.5" height="5.5" rx="1"/>
                </svg>
                Overview
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.delivery-performance') }}"
                @if (request()->routeIs('admin.delivery-performance')) aria-current="page" @endif>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 16.5h14M4.5 13l3.2-3.5 2.5 2 5.3-6"/>
                    <path d="M12.5 5.5h3v3"/>
                </svg>
                Delivery performance
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.field-crew') }}"
                @if (request()->routeIs('admin.field-crew')) aria-current="page" @endif>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M13.5 16.5v-1.2a2.3 2.3 0 0 0-2.3-2.3H5.8a2.3 2.3 0 0 0-2.3 2.3v1.2"/>
                    <circle cx="8.5" cy="6.2" r="2.7"/>
                    <path d="M14 3.8a2.7 2.7 0 0 1 0 5.2m2.5 7.5v-1.2a2.3 2.3 0 0 0-1.8-2.2"/>
                </svg>
                Field crew
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.work-composition') }}"
                @if (request()->routeIs('admin.work-composition')) aria-current="page" @endif>
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3.5" y="4" width="13" height="12" rx="1.5"/>
                    <path d="M6.5 7.5h7m-7 3h7m-7 3h4"/>
                </svg>
                Work composition
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.predictive-analytics') }}"
                @if (request()->routeIs('admin.predictive-analytics')) aria-current="page" @endif>
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="10" cy="10" r="7"/>
                    <path d="M10 3l2 9m-9 2h6z"/>
                </svg>
                Outlook
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.diagnostic-analytics') }}"
                @if (request()->routeIs('admin.diagnostic-analytics')) aria-current="page" @endif>
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="9" r="5"/>
                    <path d="m13 13 3.5 3.5"/>
                </svg>
                Diagnostic analytics
            </a>
            <a class="dashboard-section-link inline-flex items-center gap-2" href="{{ route('admin.prescriptive-analytics') }}"
                @if (request()->routeIs('admin.prescriptive-analytics')) aria-current="page" @endif>
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M7.5 4.5h5M6 3.5h8a1.5 1.5 0 0 1 1.5 1.5v10.5A1.5 1.5 0 0 1 14 17H6a1.5 1.5 0 0 1-1.5-1.5V5A1.5 1.5 0 0 1 6 3.5Z"/>
                    <path d="m7.5 10 1.7 1.7 3.3-3.4"/>
                </svg>
                Prescriptive analytics
            </a>
        </div>
    </div>
    <x-admin-access-navigation class="border-t border-slate-200 pt-3" :pending-requests="$pendingRequests" />
</nav>

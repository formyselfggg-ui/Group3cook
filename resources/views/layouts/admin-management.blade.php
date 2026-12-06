@extends('layouts.admin')

@section('content')
    <div class="grid gap-6">
        @yield('managementHeader')

        <div class="grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
            <nav class="admin-section-nav admin-surface p-3 lg:sticky lg:top-20 lg:max-h-[calc(100dvh-6rem)] lg:overflow-y-auto lg:overscroll-contain lg:scroll-py-3" aria-label="Admin navigation">
                <x-admin-access-navigation :show-overview="true" />
            </nav>
            <div class="grid min-w-0 gap-6">
                @yield('managementContent')
            </div>
        </div>
    </div>
@endsection

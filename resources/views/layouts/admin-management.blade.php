@extends('layouts.admin')

@section('content')
    <div class="grid gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start">
    <x-admin-dashboard-navigation />
    <div class="grid min-w-0 gap-6">
        @yield('managementContent')
    </div>
</div>
@endsection

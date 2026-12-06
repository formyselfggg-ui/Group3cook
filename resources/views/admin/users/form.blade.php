@extends('layouts.admin-management')

@section('title', ($user->exists ? 'Edit account' : 'New account').' · DASURECO')

@section('managementHeader')
    <section class="admin-page-hero admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">System administration</p>
            <h1 class="admin-page-title">{{ $user->exists ? 'Edit account' : 'Create account' }}</h1>
            <p class="admin-page-description">{{ $user->exists ? 'Update the account details, role and access status.' : 'Create a new account and assign the role that matches the person’s responsibilities.' }}</p>
        </div>
        <a class="admin-secondary-action h-10 self-end" href="{{ route('admin.users.index') }}">
            <span aria-hidden="true">←</span> Back to user accounts
        </a>
    </section>
@endsection

@section('managementContent')
    <section class="admin-surface overflow-hidden">
        <form class="grid gap-4 px-5 py-5 sm:grid-cols-2 sm:px-6" method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            <label class="grid gap-1.5 text-xs font-semibold text-slate-700" for="name">Full name <span class="font-normal text-rose-600">Required</span>
                <input class="h-11 rounded-lg border border-slate-300 bg-white px-3 text-sm font-normal text-slate-800 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required>
            </label>

            <label class="grid gap-1.5 text-xs font-semibold text-slate-700" for="email">Email address <span class="font-normal text-rose-600">Required</span>
                <input class="h-11 rounded-lg border border-slate-300 bg-white px-3 text-sm font-normal text-slate-800 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="255" required>
            </label>

            <label class="grid gap-1.5 text-xs font-semibold text-slate-700" for="role">Role <span class="font-normal text-rose-600">Required</span>
                <select class="h-11 rounded-lg border border-slate-300 bg-white px-3 text-sm font-normal text-slate-800 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10" id="role" name="role" required>
                    @foreach ($roles as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>

            <label class="grid gap-1.5 text-xs font-semibold text-slate-700" for="password">{{ $user->exists ? 'New password' : 'Password' }} <span class="font-normal text-slate-400">{{ $user->exists ? 'Optional · leave blank to keep the current password' : 'Required · minimum 8 characters' }}</span>
                <input class="h-11 rounded-lg border border-slate-300 bg-white px-3 text-sm font-normal text-slate-800 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10" id="password" name="password" type="password" autocomplete="new-password" @if (! $user->exists) required @endif>
            </label>

            <label class="grid gap-1.5 text-xs font-semibold text-slate-700" for="password_confirmation">Confirm password
                <input class="h-11 rounded-lg border border-slate-300 bg-white px-3 text-sm font-normal text-slate-800 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @if (! $user->exists) required @endif>
            </label>

            <label class="flex items-center gap-3 self-end rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3 text-xs font-semibold text-slate-700" for="is_active">
                <input class="size-4 rounded border-slate-300 text-emerald-600 accent-emerald-600 focus:ring-2 focus:ring-emerald-500/30" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $user->exists ? $user->is_active : true))>
                Account is active and can sign in
            </label>

            <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
                <button class="admin-primary-action inline-flex h-11 items-center justify-center px-5 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700" type="submit">
                    {{ $user->exists ? 'Save account' : 'Create account' }}
                </button>
                <a class="admin-secondary-action h-11 px-5" href="{{ route('admin.users.index') }}">Cancel</a>
            </div>
        </form>
    </section>
@endsection

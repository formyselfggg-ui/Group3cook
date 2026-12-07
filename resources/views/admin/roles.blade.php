@extends('layouts.admin-management')

@section('title', 'Roles and permissions · DASURECO')

@section('managementHeader')
    <section class="admin-page-hero admin-page-heading">
        <div>
            <p class="admin-page-eyebrow">System administration</p>
            <h1 class="admin-page-title">Roles and permissions</h1>
            <p class="admin-page-description">Permissions are enforced on the backend for every role. Grant an extra permission to an individual account when a person needs wider access than their role provides.</p>
        </div>
        <a class="admin-secondary-action h-10 self-end" href="{{ route('admin.dashboard') }}">
            <span aria-hidden="true">←</span> Back to admin overview
        </a>
    </section>
@endsection

@section('managementContent')
    @foreach ($roles as $role => $label)
        <section class="admin-surface overflow-hidden">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:px-6">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-slate-900">{{ $label }}</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        {{ count($grantsByRole[$role]) }} of {{ $permissions->count() }} permissions enabled
                        @if ($role !== \App\Models\User::ROLE_ADMIN)
                            · {{ in_array($role, $configuredRoles, true) ? 'custom configuration' : 'built-in defaults' }}
                        @endif
                    </p>
                </div>
                @if ($role === \App\Models\User::ROLE_ADMIN)
                    <span class="text-xs font-semibold text-slate-600">Administrators always keep every permission</span>
                @endif
            </div>
            <form class="px-5 py-5 sm:px-6" method="POST" action="{{ route('admin.roles.update', $role) }}">
                @csrf
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($permissions as $permission)
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-slate-200 bg-slate-50 p-3 transition-colors focus-within:border-emerald-700 hover:bg-white has-[:disabled]:cursor-default has-[:disabled]:hover:bg-slate-50">
                            <input class="mt-0.5 size-4 shrink-0 rounded border-slate-300 accent-emerald-800 focus-visible:outline-emerald-700" type="checkbox" name="permissions[]" value="{{ $permission->id }}" @checked(in_array($permission->name, $grantsByRole[$role], true)) @disabled($role === \App\Models\User::ROLE_ADMIN)>
                            <span>
                                <span class="block text-sm font-semibold leading-5 text-slate-900">{{ $permission->label }}</span>
                                <span class="mt-1 block text-xs leading-5 text-slate-600">{{ $permission->description }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
                @if ($role !== \App\Models\User::ROLE_ADMIN)
                    <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-4">
                        <button class="admin-primary-action inline-flex h-10 items-center justify-center px-4 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700" type="submit">Save {{ strtolower($label) }} permissions</button>
                        @if (in_array($role, $configuredRoles, true))
                            <button class="admin-secondary-action h-10" type="submit" formaction="{{ route('admin.roles.reset', $role) }}" formnovalidate>Restore defaults</button>
                        @endif
                    </div>
                @endif
            </form>
        </section>
    @endforeach

    <section class="admin-surface overflow-hidden" aria-labelledby="account-grants-heading">
        <div class="border-b border-slate-200 px-5 py-4 sm:px-6">
            <h2 id="account-grants-heading" class="text-lg font-semibold tracking-tight text-slate-900">Individual account grants</h2>
            <p class="mt-1 text-sm leading-6 text-slate-600">Manage extra permissions for a single account. Removing a direct grant leaves any permission inherited from the account’s role in place.</p>
            <ul class="mt-3 flex flex-wrap gap-2" aria-label="Permission states">
                <li><span id="admin-grant-direct" class="admin-grant-chip" data-grant="direct">Direct grant</span></li>
                <li><span id="admin-grant-inherited" class="admin-grant-chip" data-grant="inherited">Inherited from role</span></li>
                <li><span id="admin-grant-ungranted" class="admin-grant-chip" data-grant="ungranted">Not granted</span></li>
            </ul>
        </div>
        <div class="overflow-x-auto focus-visible:-outline-offset-2 focus-visible:outline-emerald-700" tabindex="0" role="region" aria-labelledby="account-grants-heading">
            <table class="w-full min-w-[44rem] text-left">
                <thead>
                    <tr class="admin-table-heading">
                        <th scope="col" class="px-5 py-3 font-semibold sm:px-6">Account</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Role</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Grants</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr class="align-top transition-colors hover:bg-slate-50">
                            <td class="px-5 py-4 sm:px-6">
                                <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                                <p class="mt-1 text-xs text-slate-600">{{ $user->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-700">{{ $roles[$user->role] ?? $user->role }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($permissions as $permission)
                                        @php
                                            $explicit = $user->permissions->contains('id', $permission->id);
                                            $fromRole = in_array($permission->name, $grantsByRole[$user->role] ?? [], true);
                                            $grantState = $explicit ? 'direct' : ($fromRole ? 'inherited' : 'ungranted');
                                        @endphp
                                        <form method="POST" action="{{ route('admin.roles.user-permission', [$user, $permission]) }}">
                                            @csrf
                                            <button class="admin-grant-chip" data-grant="{{ $grantState }}" type="submit"
                                                aria-label="{{ $permission->label }} direct grant for {{ $user->name }}"
                                                aria-pressed="{{ $explicit ? 'true' : 'false' }}"
                                                aria-describedby="admin-grant-{{ $grantState }}">
                                                {{ $permission->label }}
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection

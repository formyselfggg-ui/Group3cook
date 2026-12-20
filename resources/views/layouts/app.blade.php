<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>@yield('title', 'DASURECO Operations')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans text-slate-800 antialiased @yield('workspaceBackground', 'bg-slate-50')">
    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-20 border-b text-white @yield('workspaceHeader', 'border-emerald-500/20 bg-gradient-to-r from-slate-950 via-[#0a261e] to-slate-950 shadow-[0_4px_20px_rgba(15,23,42,0.15)] backdrop-blur')">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <a class="flex min-w-0 items-center gap-3 font-semibold tracking-tight text-white" href="{{ $__env->yieldContent('homeRoute', route('field.dashboard')) }}">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-emerald-500/20 text-emerald-300 ring-1 ring-emerald-400/30">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M13.4 2.8 5.7 13h5l-.5 8.2L18.4 11h-5.1l.1-8.2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="truncate">DASURECO <span class="font-normal text-emerald-200/80">/ {{ $__env->yieldContent('workspace', 'Field operations') }}</span></span>
                </a>
                <div class="flex shrink-0 items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-emerald-300/80">@yield('roleLabel', 'Field personnel')</p>
                    </div>
                    @yield('avatar')
                    @include('partials.notification-bell')
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('admin.predictive-analytics') }}"
                           class="rounded-lg border border-emerald-400/40 bg-emerald-500/15 px-3 py-2 text-xs font-semibold text-emerald-200 transition hover:bg-emerald-500/25">
                            Predictive Analytics
                        </a>
                    @endif                    <a class="rounded-lg border px-3 py-2 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 @yield('workspaceProfileAction', 'border-white/15 bg-white/5 text-slate-200 hover:border-emerald-400/40 hover:bg-white/10 hover:text-white focus-visible:outline-emerald-400')" href="{{ route('profile.edit') }}">Profile settings</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-lg border border-white/15 bg-white/5 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:border-emerald-400/40 hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-400" type="submit">Sign out</button>
                    </form>
                </div>
            </div>
        </header>
        <main class="mx-auto w-full flex-1 @yield('mainWrapper', 'max-w-7xl') @yield('mainPadding', 'px-4 py-7 sm:px-6 sm:py-9 lg:px-8')">
            @include('partials.flash')
            @yield('content')
        </main>
        <footer class="mx-auto max-w-7xl px-4 pb-7 text-center text-xs text-slate-500 sm:px-6 lg:px-8">
            @yield('footer', 'DASURECO operations Â· Field operations workspace')
        </footer>
    </div>

    <dialog id="delete-confirm-dialog" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-0 text-slate-800 shadow-2xl backdrop:bg-slate-950/55">
        <div class="border-b border-slate-100 px-6 py-5">
            <div class="flex items-start gap-4">
                <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-rose-50 text-rose-600 ring-1 ring-inset ring-rose-100" aria-hidden="true">
                    <svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 3.5 17 16.5H3L10 3.5Z"/>
                        <path d="M10 8v3m0 2.3h.01"/>
                    </svg>
                </span>
                <div class="min-w-0 flex-1">
                    <h2 id="delete-confirm-title" class="text-lg font-semibold tracking-tight text-slate-900">Delete work order?</h2>
                    <p id="delete-confirm-message" class="mt-1.5 text-sm leading-6 text-slate-600">This action cannot be undone.</p>
                </div>
                <button id="delete-confirm-close" class="grid size-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600" type="button" aria-label="Close confirmation">
                    <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M5 5l10 10M15 5 5 15"/></svg>
                </button>
            </div>
        </div>
        <div class="flex flex-col-reverse gap-3 px-6 py-4 sm:flex-row sm:justify-end">
            <button id="delete-confirm-cancel" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600" type="button">Cancel</button>
            <button id="delete-confirm-submit" class="inline-flex h-10 items-center justify-center rounded-lg bg-rose-600 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-rose-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-500" type="button">Delete work order</button>
        </div>
    </dialog>
</body>
</html>

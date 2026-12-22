@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-slate-900 dark:text-white">Sign in to ServiceFlow</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Access your requests, team queue, or customer portal.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2.5 text-xs font-medium text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-6 rounded-xl border border-indigo-200 bg-indigo-50/80 p-4 dark:border-indigo-500/30 dark:bg-indigo-500/10">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-indigo-950 dark:text-indigo-200">Explore the live demo</h2>
                <p class="mt-1 text-xs leading-5 text-indigo-900/75 dark:text-indigo-200/75">Use one of these public test accounts to explore ServiceFlow with a different role. All demo accounts share the password below.</p>
            </div>
            <span class="shrink-0 rounded-full bg-indigo-100 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-indigo-700 dark:bg-indigo-400/15 dark:text-indigo-200">Demo access</span>
        </div>

        <div class="mt-3 grid gap-2 text-xs sm:grid-cols-3">
            <div class="rounded-lg border border-indigo-100 bg-white/80 p-3 dark:border-indigo-400/20 dark:bg-slate-900/40">
                <p class="font-semibold text-slate-900 dark:text-white">Admin</p>
                <p class="mt-1 break-all text-slate-600 dark:text-slate-300">admin@serviceflow.test</p>
            </div>
            <div class="rounded-lg border border-indigo-100 bg-white/80 p-3 dark:border-indigo-400/20 dark:bg-slate-900/40">
                <p class="font-semibold text-slate-900 dark:text-white">Staff</p>
                <p class="mt-1 break-all text-slate-600 dark:text-slate-300">maya@serviceflow.test</p>
            </div>
            <div class="rounded-lg border border-indigo-100 bg-white/80 p-3 dark:border-indigo-400/20 dark:bg-slate-900/40">
                <p class="font-semibold text-slate-900 dark:text-white">Customer</p>
                <p class="mt-1 break-all text-slate-600 dark:text-slate-300">alex@northstar.test</p>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
            <span class="font-medium text-indigo-950 dark:text-indigo-200">Shared password:</span>
            <code class="rounded-md border border-indigo-200 bg-white px-2.5 py-1 font-semibold text-slate-800 dark:border-indigo-400/30 dark:bg-slate-900 dark:text-white">password</code>
        </div>
        <p class="mt-2 text-[11px] leading-4 text-indigo-900/70 dark:text-indigo-200/70">Demo data is shared and may reset. Please do not enter real personal or confidential information.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            @error('email')
                <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Forgot password?</a>
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            @error('password')
                <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800">
            Keep me signed in
        </label>

        <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/30">
            Sign in
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-600 dark:text-slate-400">
        New customer?
        <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Create an account</a>
    </p>
@endsection

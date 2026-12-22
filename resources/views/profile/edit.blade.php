@extends('layouts.app')

@section('title', 'Profile & Security')
@section('header', 'Profile & Security')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="rounded-xl border border-slate-200/80 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-5 dark:border-slate-800">
                <div class="flex items-center gap-3.5">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100 text-base font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
                        {{ $user->initials() }}
                    </span>
                    <div>
                        <h2 class="text-base font-semibold text-slate-900 dark:text-white">{{ $user->name }}</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                    </div>
                </div>
                <x-role-badge :role="$user->role" />
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Full name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Phone</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label for="company" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Company</label>
                        <input id="company" type="text" name="company" value="{{ old('company', $user->company) }}"
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label for="job_title" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Job title</label>
                        <input id="job_title" type="text" name="job_title" value="{{ old('job_title', $user->job_title) }}"
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                        Save profile
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">Change password</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Use a long, unique password to keep your account secure.</p>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Current password</label>
                    <input id="current_password" type="password" name="current_password" required autocomplete="current-password"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    @error('current_password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="new_password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">New password</label>
                        <input id="new_password" type="password" name="password" required autocomplete="new-password"
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Confirm new password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 dark:bg-indigo-600 dark:hover:bg-indigo-700">
                        Update password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

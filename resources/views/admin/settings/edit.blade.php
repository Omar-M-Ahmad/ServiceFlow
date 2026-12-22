@extends('layouts.app')

@section('title', 'Organization Settings')
@section('header', 'Organization Settings')

@section('content')
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 rounded-xl border border-slate-200/80 bg-white p-6 sm:p-7 dark:border-slate-800 dark:bg-slate-900">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Business profile</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Configure how your organization operates and labels new service requests.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="business_name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Business name</label>
                    <input id="business_name" type="text" name="business_name" value="{{ old('business_name', $settings->business_name) }}" required
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    @error('business_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="business_email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Support email</label>
                    <input id="business_email" type="email" name="business_email" value="{{ old('business_email', $settings->business_email) }}"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    @error('business_email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="business_phone" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Phone</label>
                    <input id="business_phone" type="text" name="business_phone" value="{{ old('business_phone', $settings->business_phone) }}"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
                <div>
                    <label for="website" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Website</label>
                    <input id="website" type="url" name="website" value="{{ old('website', $settings->website) }}" placeholder="https://example.com"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    @error('website') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="business_address" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Address</label>
                <textarea id="business_address" name="business_address" rows="2"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('business_address', $settings->business_address) }}</textarea>
            </div>

            <div class="border-t border-slate-100 pt-5 dark:border-slate-800">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Workflow defaults</h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="request_prefix" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Reference prefix</label>
                        <input id="request_prefix" type="text" name="request_prefix" value="{{ old('request_prefix', $settings->request_prefix) }}" maxlength="6" required
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 font-mono text-sm uppercase text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        <p class="mt-1 text-xs text-slate-400">Example: {{ strtoupper($settings->request_prefix) }}-{{ now()->format('Y') }}-0001</p>
                        @error('request_prefix') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="default_due_days" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Default turnaround (days)</label>
                        <input id="default_due_days" type="number" name="default_due_days" min="1" max="90" value="{{ old('default_due_days', $settings->default_due_days) }}" required
                            class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @error('default_due_days') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <label class="mt-4 flex items-center gap-2.5 text-sm text-slate-700 dark:text-slate-300">
                    <input type="checkbox" name="allow_customer_registration" value="1" @checked(old('allow_customer_registration', $settings->allow_customer_registration))
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800">
                    Allow new customers to register via the public portal
                </label>
            </div>

            <div class="flex justify-end border-t border-slate-100 pt-5 dark:border-slate-800">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
@endsection

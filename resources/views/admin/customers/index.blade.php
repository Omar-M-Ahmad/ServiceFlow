@extends('layouts.app')

@section('title', 'Customers')
@section('header', 'Customers')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Directory of customer accounts and their service request history.
        </p>
        <a href="{{ route('admin.customers.create') }}" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Add Customer
        </a>
    </div>

    <form method="GET" action="{{ route('admin.customers.index') }}" class="mb-5 flex flex-wrap items-center gap-3 rounded-xl border border-slate-200/80 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search name, email, company, phone..."
            class="min-w-[220px] flex-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
        <select name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
            <option value="">All accounts</option>
            <option value="active" @selected($status === 'active')>Active</option>
            <option value="inactive" @selected($status === 'inactive')>Inactive</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-medium text-white hover:bg-slate-800 dark:bg-indigo-600 dark:hover:bg-indigo-700">
            Filter
        </button>
    </form>

    @if ($customers->isEmpty())
        <x-empty-state title="No customers found" description="Add a customer account or wait for customers to register." action-label="Add Customer" :action-href="route('admin.customers.create')" />
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:bg-slate-800/40 dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Customer</th>
                            <th class="px-4 py-3">Company</th>
                            <th class="px-4 py-3">Contact</th>
                            <th class="px-4 py-3 text-right">Open</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach ($customers as $customer)
                            <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="flex items-center gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            {{ $customer->initials() }}
                                        </span>
                                        <div>
                                            <p class="font-medium text-slate-900 hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">{{ $customer->name }}</p>
                                            <p class="text-xs text-slate-400">{{ $customer->email }}</p>
                                        </div>
                                    </a>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 dark:text-slate-300">{{ $customer->company ?? '—' }}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 dark:text-slate-300">{{ $customer->phone ?? '—' }}</td>
                                <td class="px-4 py-3.5 text-right text-xs font-semibold tabular-nums text-indigo-600 dark:text-indigo-400">{{ $customer->open_requests_count }}</td>
                                <td class="px-4 py-3.5 text-right text-xs font-medium tabular-nums text-slate-700 dark:text-slate-300">{{ $customer->total_requests_count }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }}">
                                        {{ $customer->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right text-xs font-medium">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">View</a>
                                    <a href="{{ route('admin.customers.edit', $customer) }}" class="ml-3 text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-5">{{ $customers->links() }}</div>
    @endif
@endsection

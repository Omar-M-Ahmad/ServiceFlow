@extends('layouts.app')

@section('title', $customer->name)
@section('header', $customer->name)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.customers.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">&larr; Back to customers</a>
        <a href="{{ route('admin.customers.edit', $customer) }}" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
            Edit Customer
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <x-kpi-card label="Total Requests" :value="$stats['total']" />
        <x-kpi-card label="Open Requests" :value="$stats['open']" accent="indigo" />
        <x-kpi-card label="Completed" :value="$stats['completed']" accent="emerald" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Contact details</h2>
            <dl class="mt-4 space-y-3 text-sm">
                <div>
                    <dt class="text-xs text-slate-400">Email</dt>
                    <dd class="font-medium text-slate-900 dark:text-white">{{ $customer->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400">Phone</dt>
                    <dd class="font-medium text-slate-900 dark:text-white">{{ $customer->phone ?? 'Not provided' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400">Company</dt>
                    <dd class="font-medium text-slate-900 dark:text-white">{{ $customer->company ?? 'Not provided' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400">Status</dt>
                    <dd class="mt-1">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }}">
                            {{ $customer->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-400">Member since</dt>
                    <dd class="font-medium text-slate-900 dark:text-white">{{ $customer->created_at->format('M j, Y') }}</dd>
                </div>
            </dl>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-200/80 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Request history</h2>
            </div>
            @if ($requests->isEmpty())
                <div class="p-6">
                    <x-empty-state title="No requests submitted" description="This customer has not submitted any service requests yet." />
                </div>
            @else
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($requests as $item)
                        <a href="{{ route('requests.show', $item) }}" class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-900 dark:text-white">{{ $item->title }}</p>
                                <p class="mt-0.5 text-xs text-slate-400">
                                    <span class="font-mono">{{ $item->reference_number }}</span>
                                    &middot; {{ $item->category?->name }}
                                    &middot; {{ $item->created_at->format('M j, Y') }}
                                </p>
                            </div>
                            <x-status-badge :status="$item->status" />
                        </a>
                    @endforeach
                </div>
                <div class="border-t border-slate-100 p-4 dark:border-slate-800">{{ $requests->links() }}</div>
            @endif
        </div>
    </div>
@endsection

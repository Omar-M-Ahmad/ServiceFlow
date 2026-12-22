@extends('layouts.app')

@section('title', 'Customer Portal')
@section('header', 'Customer Portal')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Submit new service requests, follow live progress, and communicate directly with our team.
            </p>
        </div>
        <a href="{{ route('requests.create') }}" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Submit New Request
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-kpi-card label="My Requests" :value="$stats['total']" :href="route('requests.index')" subtitle="Submitted all time" />
        <x-kpi-card label="Active" :value="$stats['active']" :href="route('requests.index', ['status' => 'open'])" accent="indigo" subtitle="Currently in progress" />
        <x-kpi-card label="Needs Your Reply" :value="$stats['waiting']" :href="route('requests.index', ['status' => 'waiting_for_customer'])" :accent="$stats['waiting'] > 0 ? 'amber' : 'slate'" subtitle="Waiting for customer" />
        <x-kpi-card label="Completed" :value="$stats['completed']" :href="route('requests.index', ['status' => 'completed'])" accent="emerald" subtitle="Resolved requests" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200/80 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Your recent requests</h2>
                <a href="{{ route('requests.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">View all &rarr;</a>
            </div>
            @if ($recentRequests->isEmpty())
                <div class="p-6">
                    <x-empty-state
                        title="No service requests yet"
                        description="Submit your first request and our team will review and respond promptly."
                        action-label="Submit Request"
                        :action-href="route('requests.create')"
                    />
                </div>
            @else
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($recentRequests as $item)
                        <a href="{{ route('requests.show', $item) }}" class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-900 dark:text-white">{{ $item->title }}</p>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                    <span class="font-mono">{{ $item->reference_number }}</span>
                                    &middot; {{ $item->category?->name }}
                                    &middot; {{ $item->updated_at->diffForHumans() }}
                                </p>
                            </div>
                            <x-status-badge :status="$item->status" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Recent updates</h2>
            <div class="mt-4 space-y-3.5">
                @forelse ($recentUpdates as $log)
                    <div class="flex items-start gap-2.5 text-xs">
                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-500"></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-slate-700 dark:text-slate-300">{{ $log->description }}</p>
                            <p class="mt-0.5 text-[11px] text-slate-400">
                                @if ($log->serviceRequest)
                                    <a href="{{ route('requests.show', $log->serviceRequest) }}" class="font-mono hover:text-indigo-600 dark:hover:text-indigo-400">{{ $log->serviceRequest->reference_number }}</a>
                                    &middot;
                                @endif
                                {{ $log->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 dark:text-slate-400">Updates on your requests will appear here.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

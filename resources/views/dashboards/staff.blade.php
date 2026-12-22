@extends('layouts.app')

@section('title', 'Staff Dashboard')
@section('header', 'My Assigned Work')

@section('content')
    <div class="mb-6">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Track requests assigned to you, prioritize upcoming deadlines, and keep customers updated.
        </p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-kpi-card label="Assigned Requests" :value="$stats['assigned']" :href="route('requests.index')" subtitle="Total assigned to you" />
        <x-kpi-card label="Open Tasks" :value="$stats['open']" :href="route('requests.index', ['status' => 'open'])" accent="indigo" subtitle="Require action" />
        <x-kpi-card label="Due Soon" :value="$stats['due_soon']" :href="route('requests.index', ['sort' => 'due_date'])" accent="amber" subtitle="Next 3 days" />
        <x-kpi-card label="Overdue" :value="$stats['overdue']" :href="route('requests.index', ['status' => 'overdue'])" :accent="$stats['overdue'] > 0 ? 'rose' : 'slate'" subtitle="Past due date" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200/80 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Approaching deadlines</h2>
                <a href="{{ route('requests.index', ['sort' => 'due_date']) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">View queue &rarr;</a>
            </div>
            @if ($upcomingDeadlines->isEmpty())
                <div class="p-6">
                    <x-empty-state title="No upcoming deadlines" description="You have no open assigned requests with due dates right now." />
                </div>
            @else
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($upcomingDeadlines as $item)
                        <a href="{{ route('requests.show', $item) }}" class="flex items-center justify-between gap-4 px-5 py-3.5 transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-900 dark:text-white">{{ $item->title }}</p>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                    <span class="font-mono">{{ $item->reference_number }}</span> &middot; {{ $item->customer?->name }}
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <span class="text-xs font-semibold tabular-nums {{ $item->isOverdue() ? 'text-rose-600 dark:text-rose-400' : ($item->isDueSoon() ? 'text-amber-600 dark:text-amber-400' : 'text-slate-600 dark:text-slate-300') }}">
                                    {{ $item->due_date?->format('M j, Y') }}
                                </span>
                                <div class="mt-1">
                                    <x-priority-badge :priority="$item->priority" />
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200/80 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Recently updated</h2>
                <a href="{{ route('requests.index', ['sort' => 'updated']) }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">View all &rarr;</a>
            </div>
            @if ($recentlyUpdated->isEmpty())
                <div class="p-6">
                    <x-empty-state title="No assigned requests" description="When an admin assigns requests to you, they will appear here." />
                </div>
            @else
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($recentlyUpdated as $item)
                        <a href="{{ route('requests.show', $item) }}" class="flex items-center justify-between gap-4 px-5 py-3.5 transition hover:bg-slate-50 dark:hover:bg-slate-800/40">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-900 dark:text-white">{{ $item->title }}</p>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                                    <span class="font-mono">{{ $item->reference_number }}</span> &middot; updated {{ $item->updated_at->diffForHumans() }}
                                </p>
                            </div>
                            <x-status-badge :status="$item->status" class="shrink-0" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

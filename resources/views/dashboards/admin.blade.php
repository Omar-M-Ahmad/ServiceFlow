@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('header', 'Operations Dashboard')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Overview of all service requests, workload, and recent workspace activity.
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.analytics') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                Analytics
            </a>
            <a href="{{ route('requests.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                New Request
            </a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <x-kpi-card label="Total Requests" :value="$metrics['total']" :href="route('requests.index')" subtitle="All time volume" />
        <x-kpi-card label="New" :value="$metrics['new']" :href="route('requests.index', ['status' => 'new'])" accent="blue" subtitle="Awaiting triage" />
        <x-kpi-card label="In Progress" :value="$metrics['in_progress']" :href="route('requests.index', ['status' => 'in_progress'])" accent="indigo" subtitle="Actively worked" />
        <x-kpi-card label="Completed" :value="$metrics['completed']" :href="route('requests.index', ['status' => 'completed'])" accent="emerald" :subtitle="$metrics['completion_rate'].'% completion rate'" />
        <x-kpi-card label="Overdue" :value="$metrics['overdue']" :href="route('requests.index', ['status' => 'overdue'])" :accent="$metrics['overdue'] > 0 ? 'rose' : 'slate'" :subtitle="$metrics['unassigned'].' unassigned open'" />
    </div>

    @php
        $maxTrend = max(1, collect($trend)->max('count') ?? 1);
    @endphp
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200/80 bg-white p-5 lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Request volume (Last 14 days)</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
                        Average resolution time: <span class="font-medium text-slate-700 dark:text-slate-200">{{ $analytics->formatDuration($metrics['avg_completion_hours']) }}</span>
                    </p>
                </div>
                <a href="{{ route('admin.analytics') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Full report &rarr;</a>
            </div>

            <div class="mt-6 flex h-44 items-end gap-1.5 sm:gap-2">
                @foreach ($trend as $point)
                    @php
                        $heightPct = $point['count'] > 0 ? max(10, (int) round(($point['count'] / $maxTrend) * 100)) : 3;
                    @endphp
                    <div class="group flex flex-1 flex-col items-center justify-end gap-1.5">
                        <span class="text-[10px] font-medium text-slate-500 opacity-0 transition group-hover:opacity-100 tabular-nums dark:text-slate-400">{{ $point['count'] }}</span>
                        <div
                            class="w-full rounded-t-md transition {{ $point['count'] > 0 ? 'bg-indigo-500 group-hover:bg-indigo-600 dark:bg-indigo-500/85' : 'bg-slate-100 dark:bg-slate-800' }}"
                            style="height: {{ $heightPct }}%;"
                            title="{{ $point['label'] }}: {{ $point['count'] }} requests"
                        ></div>
                        <span class="hidden text-[10px] text-slate-400 sm:block">{{ \Illuminate\Support\Str::after($point['label'], ' ') }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">By status</h2>
            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Current distribution across stages</p>
            <div class="mt-5 space-y-3.5">
                @foreach ($statusBreakdown as $row)
                    <a href="{{ route('requests.index', ['status' => $row['status']->value]) }}" class="block group">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-700 group-hover:text-indigo-600 dark:text-slate-300 dark:group-hover:text-indigo-400">{{ $row['label'] }}</span>
                            <span class="tabular-nums text-slate-500 dark:text-slate-400">{{ $row['count'] }} ({{ $row['percentage'] }}%)</span>
                        </div>
                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                            <div class="h-full rounded-full" style="width: {{ $row['percentage'] }}%; background-color: {{ $row['color'] }};"></div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between border-b border-slate-200/80 px-5 py-4 dark:border-slate-800">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Recently updated requests</h2>
                <a href="{{ route('requests.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">View all &rarr;</a>
            </div>
            @if ($recentRequests->isEmpty())
                <div class="p-6">
                    <x-empty-state title="No requests yet" description="Create your first service request to see activity here." action-label="New Request" :action-href="route('requests.create')" />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm dark:divide-slate-800">
                        <thead class="bg-slate-50/70 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:bg-slate-800/40 dark:text-slate-400">
                            <tr>
                                <th class="px-5 py-3">Request</th>
                                <th class="px-4 py-3">Customer</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Assignee</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach ($recentRequests as $item)
                                <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td class="px-5 py-3">
                                        <a href="{{ route('requests.show', $item) }}" class="font-medium text-slate-900 hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">
                                            {{ \Illuminate\Support\Str::limit($item->title, 42) }}
                                        </a>
                                        <p class="mt-0.5 font-mono text-xs text-slate-400">{{ $item->reference_number }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-300">
                                        {{ $item->customer?->name }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-status-badge :status="$item->status" />
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-500 dark:text-slate-400">
                                        {{ $item->assignee?->name ?? 'Unassigned' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Team workload</h2>
                    <a href="{{ route('admin.staff.index') }}" class="text-xs font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Manage</a>
                </div>
                <div class="mt-4 divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($workload as $entry)
                        <div class="flex items-center justify-between py-2.5">
                            <div class="flex min-w-0 items-center gap-2.5">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[11px] font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                    {{ $entry['user']->initials() }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-medium text-slate-900 dark:text-white">{{ $entry['user']->name }}</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $entry['completed_count'] }} completed</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-semibold tabular-nums text-slate-900 dark:text-white">{{ $entry['open_count'] }} open</span>
                                @if ($entry['overdue_count'] > 0)
                                    <p class="text-[11px] font-medium tabular-nums text-rose-600 dark:text-rose-400">{{ $entry['overdue_count'] }} overdue</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-slate-500 dark:text-slate-400">No active staff members yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Recent activity</h2>
                <div class="mt-4 space-y-3.5">
                    @forelse ($recentActivity as $log)
                        <div class="flex items-start gap-2.5 text-xs">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-indigo-500"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-slate-700 dark:text-slate-300">
                                    {{ $log->description }}
                                </p>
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
                        <p class="text-xs text-slate-500 dark:text-slate-400">No recent activity recorded.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

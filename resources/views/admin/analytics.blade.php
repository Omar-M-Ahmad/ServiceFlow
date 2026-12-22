@extends('layouts.app')

@section('title', 'Analytics & Reports')
@section('header', 'Analytics & Reports')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Real-time operational metrics calculated directly from workspace records.
        </p>

        <div class="inline-flex rounded-lg border border-slate-200 bg-white p-1 text-xs font-medium dark:border-slate-800 dark:bg-slate-900">
            @foreach ([7, 14, 30, 90] as $range)
                <a href="{{ route('admin.analytics', ['days' => $range]) }}" class="rounded-md px-3 py-1.5 transition {{ $days === $range ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }}">
                    {{ $range }}d
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-kpi-card label="Total Requests" :value="$metrics['total']" subtitle="All time volume" />
        <x-kpi-card label="Completion Rate" :value="$metrics['completion_rate'].'%'" accent="emerald" :subtitle="$metrics['completed'].' completed requests'" />
        <x-kpi-card label="Avg. Completion Time" :value="$analytics->formatDuration($metrics['avg_completion_hours'])" accent="indigo" subtitle="Created to completed" />
        <x-kpi-card label="Overdue Open" :value="$metrics['overdue']" :accent="$metrics['overdue'] > 0 ? 'rose' : 'slate'" :subtitle="$metrics['unassigned'].' unassigned open'" />
    </div>

    @php
        $maxTrend = max(1, collect($trend)->max('count') ?? 1);
    @endphp
    <div class="mt-6 rounded-xl border border-slate-200/80 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Requests created over time (Last {{ $days }} days)</h2>
        <div class="mt-6 flex h-52 items-end gap-1">
            @foreach ($trend as $point)
                @php
                    $heightPct = $point['count'] > 0 ? max(8, (int) round(($point['count'] / $maxTrend) * 100)) : 2;
                @endphp
                <div class="group flex flex-1 flex-col items-center justify-end" title="{{ $point['label'] }}: {{ $point['count'] }} requests">
                    <div
                        class="w-full rounded-t transition {{ $point['count'] > 0 ? 'bg-indigo-500 group-hover:bg-indigo-600' : 'bg-slate-100 dark:bg-slate-800' }}"
                        style="height: {{ $heightPct }}%;"
                    ></div>
                </div>
            @endforeach
        </div>
        <div class="mt-2 flex items-center justify-between text-[11px] text-slate-400">
            <span>{{ $trend[0]['label'] ?? '' }}</span>
            <span>{{ $trend[(int) floor(count($trend) / 2)]['label'] ?? '' }}</span>
            <span>{{ $trend[count($trend) - 1]['label'] ?? '' }}</span>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200/80 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Requests by status</h2>
            <div class="mt-5 space-y-4">
                @foreach ($byStatus as $row)
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-700 dark:text-slate-300">{{ $row['label'] }}</span>
                            <span class="tabular-nums text-slate-500 dark:text-slate-400">{{ $row['count'] }} &middot; {{ $row['percentage'] }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                            <div class="h-full rounded-full" style="width: {{ $row['percentage'] }}%; background-color: {{ $row['color'] }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-xl border border-slate-200/80 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Requests by category</h2>
            <div class="mt-5 space-y-4">
                @forelse ($byCategory as $row)
                    <div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-700 dark:text-slate-300">
                                {{ $row['name'] }}
                                @unless ($row['is_active'])
                                    <span class="ml-1 text-[10px] text-slate-400">(Inactive)</span>
                                @endunless
                            </span>
                            <span class="tabular-nums text-slate-500 dark:text-slate-400">{{ $row['count'] }} &middot; {{ $row['percentage'] }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                            <div class="h-full rounded-full" style="width: {{ $row['percentage'] }}%; background-color: {{ $row['color'] }};"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No categories configured yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200/80 px-6 py-4 dark:border-slate-800">
            <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Staff workload overview</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50/70 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:bg-slate-800/40 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3">Team Member</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3 text-right">Open</th>
                        <th class="px-4 py-3 text-right">Overdue</th>
                        <th class="px-6 py-3 text-right">Completed</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($workload as $entry)
                        <tr>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
                                        {{ $entry['user']->initials() }}
                                    </span>
                                    <div>
                                        <p class="font-medium text-slate-900 dark:text-white">{{ $entry['user']->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $entry['user']->job_title ?? $entry['user']->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5"><x-role-badge :role="$entry['user']->role" /></td>
                            <td class="px-4 py-3.5 text-right font-semibold tabular-nums text-slate-900 dark:text-white">{{ $entry['open_count'] }}</td>
                            <td class="px-4 py-3.5 text-right font-semibold tabular-nums {{ $entry['overdue_count'] > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400' }}">{{ $entry['overdue_count'] }}</td>
                            <td class="px-6 py-3.5 text-right font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">{{ $entry['completed_count'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

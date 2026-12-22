@extends('layouts.app')

@section('title', 'Team & Staff')
@section('header', 'Team & Staff')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Manage administrators and staff members who handle customer requests.
        </p>
        <a href="{{ route('admin.staff.create') }}" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Add Team Member
        </a>
    </div>

    <form method="GET" action="{{ route('admin.staff.index') }}" class="mb-5 flex flex-wrap items-center gap-3 rounded-xl border border-slate-200/80 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search name, email, job title..."
            class="min-w-[220px] flex-1 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-medium text-white hover:bg-slate-800 dark:bg-indigo-600 dark:hover:bg-indigo-700">
            Search
        </button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50/70 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:bg-slate-800/40 dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3">Member</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3 text-right">Open</th>
                        <th class="px-4 py-3 text-right">Overdue</th>
                        <th class="px-4 py-3 text-right">Completed</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach ($members as $member)
                        <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300">
                                        {{ $member->initials() }}
                                    </span>
                                    <div>
                                        <p class="font-medium text-slate-900 dark:text-white">{{ $member->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $member->job_title ? $member->job_title.' · ' : '' }}{{ $member->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5"><x-role-badge :role="$member->role" /></td>
                            <td class="px-4 py-3.5 text-right text-xs font-semibold tabular-nums text-slate-900 dark:text-white">{{ $member->open_requests_count }}</td>
                            <td class="px-4 py-3.5 text-right text-xs font-semibold tabular-nums {{ $member->overdue_requests_count > 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-400' }}">{{ $member->overdue_requests_count }}</td>
                            <td class="px-4 py-3.5 text-right text-xs font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">{{ $member->completed_requests_count }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $member->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }}">
                                    {{ $member->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right text-xs font-medium">
                                <a href="{{ route('admin.staff.edit', $member) }}" class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $members->links() }}</div>
@endsection

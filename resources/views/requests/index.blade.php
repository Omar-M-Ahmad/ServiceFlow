@extends('layouts.app')

@section('title', 'Service Requests')
@section('header', auth()->user()->isCustomer() ? 'My Service Requests' : (auth()->user()->isStaff() ? 'Assigned Requests' : 'Service Requests'))

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            {{ $requests->total() }} {{ \Illuminate\Support\Str::plural('request', $requests->total()) }} found
        </p>
        @can('create', App\Models\ServiceRequest::class)
            <a href="{{ route('requests.create') }}" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                New Request
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('requests.index') }}" class="mb-5 rounded-xl border border-slate-200/80 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div class="lg:col-span-2">
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search reference, title, customer..."
                    class="block w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
            </div>

            <select name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                <option value="">All statuses</option>
                <option value="open" @selected($status === 'open')>Open (active)</option>
                <option value="overdue" @selected($status === 'overdue')>Overdue</option>
                @foreach (App\Enums\RequestStatus::cases() as $statusCase)
                    <option value="{{ $statusCase->value }}" @selected($status === $statusCase->value)>{{ $statusCase->label() }}</option>
                @endforeach
            </select>

            <select name="priority" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                <option value="">All priorities</option>
                @foreach (App\Enums\RequestPriority::cases() as $priorityCase)
                    <option value="{{ $priorityCase->value }}" @selected($priority === $priorityCase->value)>{{ $priorityCase->label() }}</option>
                @endforeach
            </select>

            <select name="category" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>

            <select name="sort" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                <option value="latest" @selected($sort === 'latest')>Newest first</option>
                <option value="updated" @selected($sort === 'updated')>Recently updated</option>
                <option value="due_date" @selected($sort === 'due_date')>Due date</option>
                <option value="priority" @selected($sort === 'priority')>Highest priority</option>
                <option value="oldest" @selected($sort === 'oldest')>Oldest first</option>
            </select>
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
            @if (auth()->user()->isAdmin())
                <div class="flex items-center gap-2">
                    <label for="assigned_to" class="text-xs font-medium text-slate-500 dark:text-slate-400">Assignee:</label>
                    <select id="assigned_to" name="assigned_to" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                        <option value="">Anyone</option>
                        <option value="unassigned" @selected($assignedTo === 'unassigned')>Unassigned</option>
                        @foreach ($agents as $agent)
                            <option value="{{ $agent->id }}" @selected($assignedTo === (string) $agent->id)>{{ $agent->name }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <span></span>
            @endif

            <div class="flex items-center gap-2">
                @if ($search !== '' || $status !== '' || $priority !== '' || $categoryId !== '' || $assignedTo !== '' || $sort !== 'latest')
                    <a href="{{ route('requests.index') }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-slate-500 hover:bg-slate-100 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-slate-200">
                        Clear filters
                    </a>
                @endif
                <button type="submit" class="rounded-lg bg-slate-900 px-3.5 py-1.5 text-xs font-medium text-white transition hover:bg-slate-800 dark:bg-indigo-600 dark:hover:bg-indigo-700">
                    Apply filters
                </button>
            </div>
        </div>
    </form>

    @if ($requests->isEmpty())
        <x-empty-state
            title="No matching requests"
            description="Try adjusting your search or filter criteria, or submit a new service request."
            :action-label="auth()->user()->can('create', App\Models\ServiceRequest::class) ? 'Create Request' : null"
            :action-href="auth()->user()->can('create', App\Models\ServiceRequest::class) ? route('requests.create') : null"
        />
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:bg-slate-800/40 dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Request</th>
                            <th class="px-4 py-3">Category</th>
                            @unless (auth()->user()->isCustomer())
                                <th class="px-4 py-3">Customer</th>
                            @endunless
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Priority</th>
                            <th class="px-4 py-3">Assignee</th>
                            <th class="px-4 py-3 text-right">Due Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach ($requests as $item)
                            <tr class="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('requests.show', $item) }}" class="font-medium text-slate-900 hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">
                                        {{ \Illuminate\Support\Str::limit($item->title, 48) }}
                                    </a>
                                    <div class="mt-0.5 flex items-center gap-2 text-xs text-slate-400">
                                        <span class="font-mono">{{ $item->reference_number }}</span>
                                        <span>&middot;</span>
                                        <span>{{ $item->created_at->format('M j') }}</span>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="h-2 w-2 rounded-full {{ $item->category?->dotClasses() ?? 'bg-slate-400' }}"></span>
                                        {{ $item->category?->name ?? 'General' }}
                                    </span>
                                </td>
                                @unless (auth()->user()->isCustomer())
                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <p class="text-xs font-medium text-slate-800 dark:text-slate-200">{{ $item->customer?->name }}</p>
                                        @if ($item->customer?->company)
                                            <p class="text-[11px] text-slate-400">{{ $item->customer->company }}</p>
                                        @endif
                                    </td>
                                @endunless
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <x-status-badge :status="$item->status" />
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <x-priority-badge :priority="$item->priority" />
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-xs text-slate-600 dark:text-slate-300">
                                    {{ $item->assignee?->name ?? 'Unassigned' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right text-xs tabular-nums">
                                    @if ($item->due_date)
                                        <span class="{{ $item->isOverdue() ? 'font-semibold text-rose-600 dark:text-rose-400' : 'text-slate-600 dark:text-slate-300' }}">
                                            {{ $item->due_date->format('M j, Y') }}
                                        </span>
                                        @if ($item->isOverdue())
                                            <span class="block text-[10px] font-semibold uppercase text-rose-500">Overdue</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-5">
            {{ $requests->links() }}
        </div>
    @endif
@endsection

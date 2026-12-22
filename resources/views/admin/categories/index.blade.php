@extends('layouts.app')

@section('title', 'Service Categories')
@section('header', 'Service Categories')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Organize incoming customer requests by service line and control category availability.
        </p>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Add Category
        </a>
    </div>

    @if ($categories->isEmpty())
        <x-empty-state title="No service categories" description="Create categories so customers can classify their requests." action-label="Add Category" :action-href="route('admin.categories.create')" />
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50/70 text-left text-xs font-medium uppercase tracking-wider text-slate-500 dark:bg-slate-800/40 dark:text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Category</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3 text-right">Requests</th>
                            <th class="px-4 py-3">Order</th>
                            <th class="px-4 py-3">Availability</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach ($categories as $category)
                            <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <span class="inline-flex items-center gap-2 font-medium text-slate-900 dark:text-white">
                                        <span class="h-2.5 w-2.5 rounded-full {{ $category->dotClasses() }}"></span>
                                        {{ $category->name }}
                                    </span>
                                </td>
                                <td class="max-w-md px-4 py-3.5 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $category->description ?? '—' }}
                                </td>
                                <td class="px-4 py-3.5 text-right text-xs font-semibold tabular-nums text-slate-700 dark:text-slate-300">
                                    {{ $category->service_requests_count }}
                                </td>
                                <td class="px-4 py-3.5 text-xs tabular-nums text-slate-500">{{ $category->sort_order }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $category->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }}">
                                        {{ $category->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right text-xs font-medium">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Edit</a>
                                    @if ($category->service_requests_count === 0)
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="ml-3 inline" data-confirm-title="Delete category" data-confirm="Delete {{ $category->name }} permanently?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-700 dark:text-rose-400">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection

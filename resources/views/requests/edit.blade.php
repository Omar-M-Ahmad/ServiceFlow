@extends('layouts.app')

@section('title', 'Edit '.$serviceRequest->reference_number)
@section('header', 'Edit '.$serviceRequest->reference_number)

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-5">
            <a href="{{ route('requests.show', $serviceRequest) }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">&larr; Back to request</a>
        </div>

        <form method="POST" action="{{ route('requests.update', $serviceRequest) }}" class="space-y-6 rounded-xl border border-slate-200/80 bg-white p-6 sm:p-7 dark:border-slate-800 dark:bg-slate-900">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title', $serviceRequest->title) }}" required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @error('title') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="service_category_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Category</label>
                    <select id="service_category_id" name="service_category_id" required class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('service_category_id', $serviceRequest->service_category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="priority" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Priority</label>
                    <select id="priority" name="priority" required class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @foreach (App\Enums\RequestPriority::cases() as $priorityCase)
                            <option value="{{ $priorityCase->value }}" @selected(old('priority', $serviceRequest->priority->value) === $priorityCase->value)>{{ $priorityCase->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Due date</label>
                    <input id="due_date" type="date" name="due_date" value="{{ old('due_date', $serviceRequest->due_date?->toDateString()) }}"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
            </div>

            @if (auth()->user()->isAgent())
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Status</label>
                        <select id="status" name="status" class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            @foreach (App\Enums\RequestStatus::cases() as $statusCase)
                                <option value="{{ $statusCase->value }}" @selected(old('status', $serviceRequest->status->value) === $statusCase->value)>{{ $statusCase->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <div>
                            <label for="assigned_to" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Assignee</label>
                            <select id="assigned_to" name="assigned_to" class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                <option value="">Unassigned</option>
                                @foreach ($agents as $agent)
                                    <option value="{{ $agent->id }}" @selected(old('assigned_to', $serviceRequest->assigned_to) == $agent->id)>{{ $agent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
            @endif

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Description</label>
                <textarea id="description" name="description" rows="6" required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('description', $serviceRequest->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5 dark:border-slate-800">
                <a href="{{ route('requests.show', $serviceRequest) }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    Cancel
                </a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection

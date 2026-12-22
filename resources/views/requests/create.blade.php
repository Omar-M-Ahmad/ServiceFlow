@extends('layouts.app')

@section('title', 'New Service Request')
@section('header', 'Submit Service Request')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-5">
            <a href="{{ route('requests.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">&larr; Back to requests</a>
        </div>

        <form method="POST" action="{{ route('requests.store') }}" enctype="multipart/form-data" data-loading-submit class="space-y-6 rounded-xl border border-slate-200/80 bg-white p-6 sm:p-7 dark:border-slate-800 dark:bg-slate-900">
            @csrf

            <div>
                <h2 class="text-base font-semibold text-slate-900 dark:text-white">Request details</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Provide clear context so our team can resolve your request quickly.</p>
            </div>

            @if (auth()->user()->isAdmin())
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Customer</label>
                        <select id="customer_id" name="customer_id" required class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Select customer...</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                    {{ $customer->name }}{{ $customer->company ? " ({$customer->company})" : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="assigned_to" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Assign to <span class="text-slate-400">(optional)</span></label>
                        <select id="assigned_to" name="assigned_to" class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Unassigned</option>
                            @foreach ($agents as $agent)
                                <option value="{{ $agent->id }}" @selected(old('assigned_to') == $agent->id)>{{ $agent->name }}</option>
                            @endforeach
                        </select>
                        @error('assigned_to') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endif

            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Title</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required placeholder="e.g., Configure automated weekly database backups"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @error('title') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="service_category_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Service category</label>
                    <select id="service_category_id" name="service_category_id" required class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        <option value="">Select category...</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('service_category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('service_category_id') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="priority" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Priority</label>
                    <select id="priority" name="priority" required class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @foreach (App\Enums\RequestPriority::cases() as $priorityCase)
                            <option value="{{ $priorityCase->value }}" @selected(old('priority', 'normal') === $priorityCase->value)>{{ $priorityCase->label() }}</option>
                        @endforeach
                    </select>
                    @error('priority') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Target due date <span class="text-slate-400">(optional)</span></label>
                    <input id="due_date" type="date" name="due_date" value="{{ old('due_date') }}" min="{{ today()->toDateString() }}"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    @error('due_date') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Description</label>
                <textarea id="description" name="description" rows="6" required placeholder="Describe what you need, expected outcome, and any relevant URLs or constraints..."
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="attachments" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Attachments <span class="text-slate-400">(optional, up to 5 files, 10MB each)</span></label>
                <input id="attachments" type="file" name="attachments[]" multiple
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:file:bg-indigo-500/20 dark:file:text-indigo-300">
                <p class="mt-1 text-xs text-slate-400">Accepted: PDF, DOC/DOCX, XLS/XLSX, CSV, TXT, PNG, JPG, WEBP, ZIP.</p>
                @error('attachments') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                @error('attachments.*') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5 dark:border-slate-800">
                <a href="{{ route('requests.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    Cancel
                </a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                    Submit Request
                </button>
            </div>
        </form>
    </div>
@endsection

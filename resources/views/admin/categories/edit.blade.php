@extends('layouts.app')

@section('title', 'Edit '.$category->name)
@section('header', 'Edit Service Category')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-5">
            <a href="{{ route('admin.categories.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">&larr; Back to categories</a>
        </div>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-4 rounded-xl border border-slate-200/80 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Category name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Description</label>
                <textarea id="description" name="description" rows="3"
                    class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="color" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Indicator color</label>
                    <select id="color" name="color" class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        @foreach (['indigo', 'blue', 'emerald', 'amber', 'rose', 'purple', 'sky', 'slate'] as $color)
                            <option value="{{ $color }}" @selected(old('color', $category->color) === $color)>{{ ucfirst($color) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Sort order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $category->sort_order) }}"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active)) class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                Available for new requests
            </label>

            <div class="flex justify-end gap-2.5 border-t border-slate-100 pt-4 dark:border-slate-800">
                <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">Cancel</a>
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-medium text-white hover:bg-indigo-700">Save Changes</button>
            </div>
        </form>
    </div>
@endsection

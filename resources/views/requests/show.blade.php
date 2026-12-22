@extends('layouts.app')

@section('title', $serviceRequest->reference_number)
@section('header', $serviceRequest->reference_number)

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('requests.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
            &larr; Back to requests
        </a>
        <div class="flex items-center gap-2">
            @can('update', $serviceRequest)
                <a href="{{ route('requests.edit', $serviceRequest) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    Edit Request
                </a>
            @endcan
            @can('delete', $serviceRequest)
                <form method="POST" action="{{ route('requests.destroy', $serviceRequest) }}" data-confirm-title="Delete service request" data-confirm="This will permanently delete {{ $serviceRequest->reference_number }} along with its conversation and attachments.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-white px-3.5 py-2 text-xs font-medium text-rose-600 transition hover:bg-rose-50 dark:border-rose-500/30 dark:bg-slate-900 dark:text-rose-400 dark:hover:bg-rose-500/10">
                        Delete
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl border border-slate-200/80 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-medium text-slate-400">{{ $serviceRequest->reference_number }}</span>
                    <x-status-badge :status="$serviceRequest->status" />
                    <x-priority-badge :priority="$serviceRequest->priority" />
                    @if ($serviceRequest->isOverdue())
                        <span class="inline-flex items-center rounded-md bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700 ring-1 ring-inset ring-rose-600/20 dark:bg-rose-500/15 dark:text-rose-300">
                            Overdue
                        </span>
                    @endif
                </div>

                <h2 class="mt-3 text-xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ $serviceRequest->title }}</h2>

                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    Submitted by <span class="font-medium text-slate-700 dark:text-slate-200">{{ $serviceRequest->customer?->name }}</span>
                    on {{ $serviceRequest->created_at->format('M j, Y \a\t g:i A') }}
                </p>

                <div class="mt-5 whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $serviceRequest->description }}</div>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between border-b border-slate-200/80 px-6 py-4 dark:border-slate-800">
                    <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Conversation</h3>
                    <span class="text-xs text-slate-400 tabular-nums">{{ $messages->count() }} {{ \Illuminate\Support\Str::plural('message', $messages->count()) }}</span>
                </div>

                <div class="space-y-4 p-6">
                    @forelse ($messages as $message)
                        <div class="rounded-xl border p-4 {{ $message->is_internal ? 'border-amber-200 bg-amber-50/70 dark:border-amber-500/30 dark:bg-amber-500/10' : 'border-slate-200/80 bg-slate-50/50 dark:border-slate-800 dark:bg-slate-800/40' }}">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full text-[11px] font-semibold {{ $message->is_internal ? 'bg-amber-200/70 text-amber-900 dark:bg-amber-500/30 dark:text-amber-200' : 'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/20 dark:text-indigo-300' }}">
                                        {{ $message->user?->initials() ?? 'U' }}
                                    </span>
                                    <div>
                                        <span class="text-xs font-semibold text-slate-900 dark:text-white">{{ $message->user?->name ?? 'Deleted user' }}</span>
                                        @if ($message->user)
                                            <span class="ml-1.5 text-[11px] text-slate-500 dark:text-slate-400">{{ $message->user->role->label() }}</span>
                                        @endif
                                    </div>
                                    @if ($message->is_internal)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-800 ring-1 ring-inset ring-amber-600/20 dark:bg-amber-500/20 dark:text-amber-300">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                                            Internal note
                                        </span>
                                    @endif
                                </div>
                                <span class="text-[11px] text-slate-400" title="{{ $message->created_at->format('M j, Y g:i A') }}">
                                    {{ $message->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700 dark:text-slate-200">{{ $message->body }}</div>

                            @if ($message->attachments->isNotEmpty())
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($message->attachments as $file)
                                        <a href="{{ route('requests.attachments.download', [$serviceRequest, $file]) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 hover:border-indigo-300 hover:text-indigo-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                            <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" /></svg>
                                            <span>{{ $file->original_name }}</span>
                                            <span class="text-[11px] text-slate-400">({{ $file->humanSize() }})</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="py-4 text-center text-sm text-slate-500 dark:text-slate-400">No replies yet. Start the conversation below.</p>
                    @endforelse
                </div>

                @can('reply', $serviceRequest)
                    <form method="POST" action="{{ route('requests.messages.store', $serviceRequest) }}" enctype="multipart/form-data" data-loading-submit class="border-t border-slate-200/80 bg-slate-50/50 p-5 dark:border-slate-800 dark:bg-slate-800/20">
                        @csrf
                        <input type="hidden" id="reply-is-internal" name="is_internal" value="0">

                        @can('addInternalNote', $serviceRequest)
                            <div class="mb-3 inline-flex rounded-lg bg-slate-200/70 p-1 text-xs font-medium dark:bg-slate-800">
                                <button type="button" data-reply-mode="public" class="rounded-md bg-white px-3 py-1.5 text-slate-900 shadow-xs transition dark:bg-slate-800 dark:text-white">
                                    Public reply
                                </button>
                                <button type="button" data-reply-mode="internal" class="rounded-md px-3 py-1.5 text-slate-600 transition dark:text-slate-400">
                                    Internal note
                                </button>
                            </div>
                            <p id="reply-mode-notice" class="mb-3 hidden text-xs font-medium text-amber-700 dark:text-amber-300">
                                This note will only be visible to staff and administrators. The customer will not be notified.
                            </p>
                        @endcan

                        <textarea
                            id="reply-body"
                            name="body"
                            rows="4"
                            required
                            placeholder="Write a reply visible to the customer..."
                            class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white"
                        >{{ old('body') }}</textarea>
                        @error('body') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                            <input type="file" name="attachments[]" multiple class="max-w-xs text-xs text-slate-500 file:mr-2 file:rounded-md file:border-0 file:bg-slate-200 file:px-2.5 py-1 file:text-xs file:font-medium file:text-slate-700 hover:file:bg-slate-300 dark:text-slate-400 dark:file:bg-slate-700 dark:file:text-slate-200">
                            <button id="reply-submit-btn" type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">
                                Send reply
                            </button>
                        </div>
                    </form>
                @endcan
            </div>
        </div>

        <div class="space-y-6">
            @can('updateStatus', $serviceRequest)
                <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Workflow Controls</h3>

                    <form method="POST" action="{{ route('requests.status', $serviceRequest) }}" class="mt-3">
                        @csrf
                        @method('PATCH')
                        <label for="quick-status" class="block text-xs font-medium text-slate-700 dark:text-slate-300">Status</label>
                        <div class="mt-1.5 flex gap-2">
                            <select id="quick-status" name="status" class="flex-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                @foreach (App\Enums\RequestStatus::cases() as $statusCase)
                                    <option value="{{ $statusCase->value }}" @selected($serviceRequest->status === $statusCase)>{{ $statusCase->label() }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-slate-800 dark:bg-indigo-600 dark:hover:bg-indigo-700">
                                Update
                            </button>
                        </div>
                    </form>

                    @can('assign', $serviceRequest)
                        <form method="POST" action="{{ route('requests.assign', $serviceRequest) }}" class="mt-4 border-t border-slate-100 pt-4 dark:border-slate-800">
                            @csrf
                            @method('PATCH')
                            <label for="quick-assign" class="block text-xs font-medium text-slate-700 dark:text-slate-300">Assigned Staff</label>
                            <div class="mt-1.5 flex gap-2">
                                <select id="quick-assign" name="assigned_to" class="flex-1 rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-900 focus:border-indigo-500 focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                    <option value="">Unassigned</option>
                                    @foreach ($agents as $agent)
                                        <option value="{{ $agent->id }}" @selected($serviceRequest->assigned_to === $agent->id)>{{ $agent->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-slate-800 dark:bg-indigo-600 dark:hover:bg-indigo-700">
                                    Assign
                                </button>
                            </div>
                        </form>
                    @endcan
                </div>
            @endcan

            <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Details</h3>
                <dl class="mt-3.5 space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500 dark:text-slate-400">Category</dt>
                        <dd class="inline-flex items-center gap-1.5 font-medium text-slate-900 dark:text-white">
                            <span class="h-2 w-2 rounded-full {{ $serviceRequest->category?->dotClasses() ?? 'bg-slate-400' }}"></span>
                            {{ $serviceRequest->category?->name ?? 'General' }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500 dark:text-slate-400">Assignee</dt>
                        <dd class="font-medium text-slate-900 dark:text-white">{{ $serviceRequest->assignee?->name ?? 'Unassigned' }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500 dark:text-slate-400">Due date</dt>
                        <dd class="font-medium tabular-nums {{ $serviceRequest->isOverdue() ? 'text-rose-600 dark:text-rose-400' : 'text-slate-900 dark:text-white' }}">
                            {{ $serviceRequest->due_date?->format('M j, Y') ?? 'Not set' }}
                        </dd>
                    </div>
                    @if ($serviceRequest->completed_at)
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-500 dark:text-slate-400">Completed</dt>
                            <dd class="font-medium text-emerald-600 dark:text-emerald-400">{{ $serviceRequest->completed_at->format('M j, Y') }}</dd>
                        </div>
                    @endif
                    <div class="border-t border-slate-100 pt-3 dark:border-slate-800">
                        <dt class="text-slate-500 dark:text-slate-400">Customer</dt>
                        <dd class="mt-1">
                            @if (auth()->user()->isAdmin() && $serviceRequest->customer)
                                <a href="{{ route('admin.customers.show', $serviceRequest->customer) }}" class="font-medium text-indigo-600 hover:underline dark:text-indigo-400">
                                    {{ $serviceRequest->customer->name }}
                                </a>
                            @else
                                <span class="font-medium text-slate-900 dark:text-white">{{ $serviceRequest->customer?->name }}</span>
                            @endif
                            @if ($serviceRequest->customer?->company)
                                <p class="text-[11px] text-slate-400">{{ $serviceRequest->customer->company }}</p>
                            @endif
                            <p class="text-[11px] text-slate-400">{{ $serviceRequest->customer?->email }}</p>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Attachments</h3>
                <div class="mt-3 space-y-2">
                    @forelse ($serviceRequest->attachments as $attachment)
                        @if (! $attachment->message?->is_internal || auth()->user()->can('viewInternalNotes', $serviceRequest))
                            <a href="{{ route('requests.attachments.download', [$serviceRequest, $attachment]) }}" class="flex items-center justify-between gap-2 rounded-lg border border-slate-200/80 px-3 py-2 text-xs transition hover:border-indigo-300 hover:bg-indigo-50/30 dark:border-slate-800 dark:hover:border-indigo-500/40">
                                <span class="truncate font-medium text-slate-700 dark:text-slate-200">{{ $attachment->original_name }}</span>
                                <span class="shrink-0 tabular-nums text-slate-400">{{ $attachment->humanSize() }}</span>
                            </a>
                        @endif
                    @empty
                        <p class="text-xs text-slate-400">No files attached yet.</p>
                    @endforelse
                </div>

                @can('uploadAttachment', $serviceRequest)
                    <form method="POST" action="{{ route('requests.attachments.store', $serviceRequest) }}" enctype="multipart/form-data" class="mt-3 border-t border-slate-100 pt-3 dark:border-slate-800">
                        @csrf
                        <input type="file" name="attachment" required class="block w-full text-[11px] text-slate-500 file:mr-2 file:rounded file:border-0 file:bg-slate-100 file:px-2 file:py-1 file:text-[11px] file:font-medium file:text-slate-700 dark:file:bg-slate-800 dark:file:text-slate-200">
                        @error('attachment') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        <button type="submit" class="mt-2 w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                            Upload file
                        </button>
                    </form>
                @endcan
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Activity History</h3>
                <div class="mt-3.5 space-y-3">
                    @forelse ($activityLogs as $log)
                        <div class="flex items-start gap-2.5 text-xs">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full {{ $log->event === 'completed' ? 'bg-emerald-500' : ($log->event === 'internal_note_added' ? 'bg-amber-500' : 'bg-indigo-500') }}"></span>
                            <div class="min-w-0 flex-1">
                                <p class="text-slate-700 dark:text-slate-300">{{ $log->description }}</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">
                                    {{ $log->user?->name ?? 'System' }} &middot; {{ $log->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No activity recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Notifications')
@section('header', 'Notifications')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-5 flex items-center justify-between">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Updates about your service requests, assignments, statuses, and messages.
            </p>
            @if (auth()->user()->unreadNotifications()->exists())
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        @if ($notifications->isEmpty())
            <x-empty-state title="No notifications yet" description="When there are updates to your requests, they will show up here." />
        @else
            <div class="overflow-hidden rounded-xl border border-slate-200/80 bg-white divide-y divide-slate-100 dark:border-slate-800 dark:bg-slate-900 dark:divide-slate-800">
                @foreach ($notifications as $notification)
                    <div class="flex items-start justify-between gap-4 px-5 py-4 {{ $notification->read_at === null ? 'bg-indigo-50/40 dark:bg-indigo-500/5' : '' }}">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notification->read_at === null ? 'bg-indigo-600' : 'bg-slate-300 dark:bg-slate-700' }}"></span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ data_get($notification->data, 'title', 'Update') }}</p>
                                <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-300">{{ data_get($notification->data, 'message') }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }} &middot; {{ $notification->created_at->format('M j, Y g:i A') }}</p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                {{ data_get($notification->data, 'url') ? 'Open' : 'Mark read' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="mt-5">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
@endsection

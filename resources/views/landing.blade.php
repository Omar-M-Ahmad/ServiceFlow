@extends('layouts.marketing')

@section('title', 'ServiceFlow — Service Request Management & Customer Portal')
@section('description', 'Bring customer requests, team assignments, conversations, and service delivery into one organized workspace with ServiceFlow.')

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200/70 bg-gradient-to-b from-slate-50 to-white pb-20 pt-16 sm:pt-24 dark:border-slate-800/80 dark:from-slate-900/60 dark:to-slate-950">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700 dark:border-indigo-500/30 dark:bg-indigo-500/10 dark:text-indigo-300">
                    Service Request Management &amp; Customer Portal
                </span>
                <h1 class="mt-6 text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl dark:text-white">
                    Manage every customer request. Deliver every service.
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-slate-600 dark:text-slate-400">
                    Replace scattered chats, lost emails, and messy spreadsheets with one centralized workspace where customers submit requests, track progress, and collaborate with your team.
                </p>
                <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <?php if (auth()->check()): ?>
                        <a href="{{ route('dashboard') }}" class="inline-flex h-11 w-full items-center justify-center rounded-lg bg-indigo-600 px-6 text-sm font-medium text-white transition hover:bg-indigo-700 sm:w-auto">
                            Go to your workspace
                        </a>
                    <?php else: ?>
                        <?php if ($settings->allow_customer_registration): ?>
                            <a href="{{ route('register') }}" class="inline-flex h-11 w-full items-center justify-center rounded-lg bg-indigo-600 px-6 text-sm font-medium text-white transition hover:bg-indigo-700 sm:w-auto">
                                Create customer account
                            </a>
                        <?php endif; ?>
                        <a href="{{ route('login') }}" class="inline-flex h-11 w-full items-center justify-center rounded-lg border border-slate-200 bg-white px-6 text-sm font-medium text-slate-700 transition hover:bg-slate-50 sm:w-auto dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                            Sign in to workspace
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-14 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xl shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-center justify-between border-b border-slate-200/80 bg-slate-50/80 px-4 py-3 dark:border-slate-800 dark:bg-slate-800/40">
                    <div class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                    </div>
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">ServiceFlow Workspace &middot; Request Queue</span>
                    <span class="text-xs text-slate-400">Workspace preview</span>
                </div>
                <p class="px-5 pt-4 text-[11px] text-slate-400 sm:px-6">Illustrative sample data — not live customer metrics.</p>
                <div class="grid gap-4 p-5 sm:grid-cols-3 sm:p-6">
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 dark:border-slate-800 dark:bg-slate-800/30">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Open Requests</p>
                        <p class="mt-1.5 text-2xl font-semibold tabular-nums text-slate-900 dark:text-white">24</p>
                        <p class="mt-1 text-xs text-slate-500">Organized by priority &amp; due date</p>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 dark:border-slate-800 dark:bg-slate-800/30">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Avg. Resolution</p>
                        <p class="mt-1.5 text-2xl font-semibold tabular-nums text-indigo-600 dark:text-indigo-400">18.4 hrs</p>
                        <p class="mt-1 text-xs text-slate-500">Real-time completion tracking</p>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 dark:border-slate-800 dark:bg-slate-800/30">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Completion Rate</p>
                        <p class="mt-1.5 text-2xl font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">94.2%</p>
                        <p class="mt-1 text-xs text-slate-500">Full audit &amp; status history</p>
                    </div>
                </div>
                <div class="border-t border-slate-200/80 px-5 pb-5 pt-4 sm:px-6 dark:border-slate-800">
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        <div class="flex flex-wrap items-center justify-between gap-2 py-2.5 text-sm">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-xs text-slate-400">SF-2026-0042</span>
                                <span class="font-medium text-slate-900 dark:text-white">Checkout webhook retry configuration</span>
                            </div>
                            <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-medium text-indigo-700 ring-1 ring-inset ring-indigo-600/20 dark:bg-indigo-500/10 dark:text-indigo-300">In Progress</span>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 py-2.5 text-sm">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-xs text-slate-400">SF-2026-0041</span>
                                <span class="font-medium text-slate-900 dark:text-white">Q4 landing page conversion audit</span>
                            </div>
                            <span class="rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-medium text-purple-700 ring-1 ring-inset ring-purple-600/20 dark:bg-purple-500/10 dark:text-purple-300">Waiting for Customer</span>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 py-2.5 text-sm">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-xs text-slate-400">SF-2026-0040</span>
                                <span class="font-medium text-slate-900 dark:text-white">Monthly SSL &amp; firewall maintenance</span>
                            </div>
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300">Completed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="problem" class="py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">The Problem</p>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    Stop losing customer requests across disconnected channels.
                </h2>
                <p class="mt-3 text-base text-slate-600 dark:text-slate-400">
                    When requests arrive through WhatsApp, email threads, phone calls, and spreadsheets, teams lose accountability and customers lose trust.
                </p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['title' => 'Zero lost requests', 'desc' => 'Every request gets a unique reference number, category, priority, and due date the moment it is submitted.'],
                    ['title' => 'Clear team ownership', 'desc' => 'Assign requests to specific staff members so everyone knows who is responsible and what is due next.'],
                    ['title' => 'Structured conversations', 'desc' => 'Keep customer-visible replies and private internal staff notes in one thread without leaking internal context.'],
                    ['title' => 'Customer self-service portal', 'desc' => 'Give clients a dedicated portal to submit requests, upload files, reply to updates, and track progress.'],
                    ['title' => 'Real activity & audit trail', 'desc' => 'Automatically record creation, assignment, priority, status changes, and messages for full transparency.'],
                    ['title' => 'Actionable analytics', 'desc' => 'Measure request volume, status distribution, average completion time, and staff workload using real database data.'],
                ] as $feature)
                    <div id="features" class="rounded-xl border border-slate-200/80 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-sm font-semibold text-slate-900 dark:text-white">{{ $feature['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="roles" class="border-y border-slate-200/70 bg-slate-50/70 py-20 dark:border-slate-800/80 dark:bg-slate-900/30">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Built for every role</p>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    One platform, three focused experiences
                </h2>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-7 dark:border-slate-800 dark:bg-slate-900">
                    <span class="inline-flex rounded-md bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">Admin</span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">Full operational control</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600 dark:text-slate-400">
                        <li>&bull; View, filter, and assign all requests</li>
                        <li>&bull; Manage customers, staff, and categories</li>
                        <li>&bull; Monitor analytics and workload balance</li>
                        <li>&bull; Configure organization settings</li>
                    </ul>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-7 dark:border-slate-800 dark:bg-slate-900">
                    <span class="inline-flex rounded-md bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-500/15 dark:text-sky-300">Staff</span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">Focused delivery queue</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600 dark:text-slate-400">
                        <li>&bull; Work only on assigned requests</li>
                        <li>&bull; Track upcoming and overdue deadlines</li>
                        <li>&bull; Reply to customers and add internal notes</li>
                        <li>&bull; Update statuses as work progresses</li>
                    </ul>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-7 dark:border-slate-800 dark:bg-slate-900">
                    <span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">Customer</span>
                    <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">Transparent self-service</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600 dark:text-slate-400">
                        <li>&bull; Submit new requests with attachments</li>
                        <li>&bull; Follow status updates in real time</li>
                        <li>&bull; Reply directly inside the request thread</li>
                        <li>&bull; Review full history of past requests</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <?php if ($categories->isNotEmpty()): ?>
        <section class="py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Service Catalog</p>
                        <h2 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">Supported service categories</h2>
                    </div>
                    <?php if ($settings->allow_customer_registration): ?>
                        <a href="{{ route('register') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Submit a request &rarr;</a>
                    <?php else: ?>
                        <a href="{{ route('login') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">Sign in to submit a request &rarr;</a>
                    <?php endif; ?>
                </div>
                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categories as $category)
                        <div class="rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-center gap-2.5">
                                <span class="h-2.5 w-2.5 rounded-full {{ $category->dotClasses() }}"></span>
                                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ $category->name }}</h3>
                            </div>
                            <?php if ($category->description): ?>
                                <p class="mt-2 text-xs leading-relaxed text-slate-500 dark:text-slate-400">{{ $category->description }}</p>
                            <?php endif; ?>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="py-20">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200/80 bg-slate-900 px-6 py-12 text-white dark:border-slate-800 dark:bg-indigo-950/40">
                <h2 class="text-2xl font-semibold tracking-tight sm:text-3xl">Ready to centralize your service requests?</h2>
                <p class="mx-auto mt-3 max-w-xl text-sm text-slate-300">
                    Launch a clean customer portal and team workflow built for agencies, IT support teams, consultants, and service providers.
                </p>
                <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <?php if ($settings->allow_customer_registration): ?>
                        <a href="{{ route('register') }}" class="inline-flex h-10 w-full items-center justify-center rounded-lg bg-indigo-500 px-5 text-sm font-medium text-white transition hover:bg-indigo-400 sm:w-auto">
                            Get started free
                        </a>
                    <?php endif; ?>
                    <a href="{{ route('login') }}" class="inline-flex h-10 w-full items-center justify-center rounded-lg border border-slate-700 px-5 text-sm font-medium text-slate-200 transition hover:bg-slate-800 sm:w-auto">
                        Sign in
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

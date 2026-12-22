@props(['compact' => false])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-600 text-white shadow-xs">
        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 7h10" />
            <path d="M4 12h16" />
            <path d="M4 17h7" />
            <circle cx="17.5" cy="17" r="2.5" />
        </svg>
    </span>
    @unless ($compact)
        <span class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">ServiceFlow</span>
    @endunless
</div>

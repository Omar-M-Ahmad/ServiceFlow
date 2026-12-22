@props([
    'label',
    'value',
    'subtitle' => null,
    'href' => null,
    'accent' => 'slate',
])

@php
    $accentClasses = match ($accent) {
        'indigo' => 'text-indigo-600 dark:text-indigo-400',
        'blue' => 'text-blue-600 dark:text-blue-400',
        'emerald' => 'text-emerald-600 dark:text-emerald-400',
        'amber' => 'text-amber-600 dark:text-amber-400',
        'rose' => 'text-rose-600 dark:text-rose-400',
        default => 'text-slate-900 dark:text-white',
    };
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'group block rounded-xl border border-slate-200/80 bg-white p-5 transition dark:border-slate-800 dark:bg-slate-900 '.($href ? 'hover:border-slate-300 hover:shadow-sm dark:hover:border-slate-700' : '')]) }}>
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ $label }}</p>
            <p class="mt-2 text-2xl font-semibold tracking-tight tabular-nums {{ $accentClasses }}">{{ $value }}</p>
            @if ($subtitle)
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $subtitle }}</p>
            @endif
        </div>
        @if (isset($icon))
            <div class="rounded-lg border border-slate-200/70 bg-slate-50 p-2 text-slate-500 dark:border-slate-800 dark:bg-slate-800/70 dark:text-slate-400">
                {{ $icon }}
            </div>
        @endif
    </div>
</{{ $tag }}>

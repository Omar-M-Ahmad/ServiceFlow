@props(['status'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset '.$status->badgeClasses()]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $status->dotColor() }}"></span>
    {{ $status->label() }}
</span>

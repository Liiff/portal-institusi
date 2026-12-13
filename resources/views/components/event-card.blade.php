@props(['event'])

@php
    $start = \Carbon\Carbon::parse($event['startDate']);
@endphp

<article class="flex gap-4 rounded-md border border-outline-variant bg-surface-container-lowest p-5 shadow-sm">
    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded bg-primary text-on-primary">
        <span class="font-display text-xl font-extrabold leading-none">{{ $start->format('d') }}</span>
        <span class="mt-1 font-mono text-[11px] uppercase tracking-wider text-secondary-container">{{ $start->translatedFormat('M Y') }}</span>
    </div>
    <div class="min-w-0">
        <h3 class="font-display text-base font-bold leading-snug text-primary">{{ $event['title'] }}</h3>
        <p class="mt-1 text-sm text-on-surface-variant">
            <span class="font-mono">{{ $start->translatedFormat('d M Y') }}</span>@if (!empty($event['time'])) · {{ $event['time'] }} @endif
        </p>
        <p class="mt-0.5 text-sm text-on-surface-variant">{{ $event['location'] }}</p>
        @if (!empty($event['description']))
            <p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ $event['description'] }}</p>
        @endif
    </div>
</article>

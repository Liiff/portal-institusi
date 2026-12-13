@props(['event'])

<article class="flex gap-4 rounded-md border border-outline-variant bg-surface-container-lowest p-5 shadow-sm">
    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded bg-primary text-on-primary">
        <span class="font-display text-xl font-extrabold leading-none">{{ $event->start_date->format('d') }}</span>
        <span class="mt-1 font-mono text-[11px] uppercase tracking-wider text-secondary-container">{{ $event->start_date->translatedFormat('M Y') }}</span>
    </div>
    <div class="min-w-0">
        <h3 class="font-display text-base font-bold leading-snug text-primary">{{ $event->title }}</h3>
        <p class="mt-1 text-sm text-on-surface-variant">
            <span class="font-mono">{{ $event->start_date->translatedFormat('d M Y') }}</span>
        </p>
        <p class="mt-0.5 text-sm text-on-surface-variant">{{ $event->location }}</p>
        @if (!empty($event->description))
            <p class="mt-2 text-sm leading-6 text-on-surface-variant">{{ $event->description }}</p>
        @endif
    </div>
</article>

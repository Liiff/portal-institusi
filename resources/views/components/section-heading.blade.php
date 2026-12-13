@props([
    'title',
    'description' => null,
    'href' => null,
    'linkLabel' => null,
])

<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div class="max-w-2xl">
        <span class="mb-2 block h-1 w-12 rounded-full bg-secondary-container" aria-hidden="true"></span>
        <h2 class="font-display text-2xl font-extrabold leading-tight text-primary sm:text-3xl">{{ $title }}</h2>
        @if ($description)
            <p class="mt-2 text-sm leading-6 text-on-surface-variant sm:text-base">{{ $description }}</p>
        @endif
    </div>
    @if ($href && $linkLabel)
        <a href="{{ $href }}" class="inline-flex items-center gap-1.5 rounded bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">
            {{ $linkLabel }}
            <span aria-hidden="true">→</span>
        </a>
    @endif
</div>

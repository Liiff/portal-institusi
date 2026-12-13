@props(['post'])

@php
    $isAnnouncement = $post['type'] === 'announcement';
    $badgeLabel = $isAnnouncement ? 'Pengumuman' : 'Berita';
    $date = \Carbon\Carbon::parse($post['date']);
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-outline-variant bg-surface-container-lowest shadow-sm transition hover:shadow-md">
    <a href="{{ route('news.show', $post['slug']) }}" class="block" aria-label="{{ $post['title'] }}">
        <div class="flex h-44 items-end bg-gradient-to-br {{ $post['gradient'] ?? 'from-primary to-primary-container' }} p-4">
            <span class="rounded-full {{ $isAnnouncement ? 'bg-warning-container text-warning' : 'bg-secondary-container text-on-secondary-container' }} px-3 py-1 text-[11px] font-bold uppercase tracking-wider">
                {{ $post['category'] }}
            </span>
        </div>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <p class="text-xs font-semibold uppercase tracking-wide text-on-surface-variant">
            <span class="font-mono">{{ $date->translatedFormat('d M Y') }}</span>
            <span class="mx-1.5" aria-hidden="true">·</span>{{ $badgeLabel }}
        </p>
        <h3 class="mt-2 font-display text-lg font-bold leading-snug text-primary">
            <a href="{{ route('news.show', $post['slug']) }}" class="transition group-hover:text-primary-container">{{ $post['title'] }}</a>
        </h3>
        <p class="mt-2 flex-1 text-sm leading-6 text-on-surface-variant">{{ $post['excerpt'] }}</p>
        <a href="{{ route('news.show', $post['slug']) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-secondary transition hover:text-primary">
            Baca Selengkapnya <span aria-hidden="true">→</span>
        </a>
    </div>
</article>

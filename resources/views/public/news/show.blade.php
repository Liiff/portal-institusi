<x-layouts.public :title="$post->title" :description="$post->excerpt">
    @php $isAnnouncement = $post->type === 'announcement'; @endphp

    <article class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="mb-6 text-sm text-on-surface-variant">
            <a href="{{ route('home') }}" class="transition hover:text-primary">Beranda</a>
            <span aria-hidden="true" class="mx-1.5">›</span>
            <a href="{{ route('news.index') }}" class="transition hover:text-primary">Berita &amp; Pengumuman</a>
            <span aria-hidden="true" class="mx-1.5">›</span>
            <span class="font-semibold text-on-surface">{{ $isAnnouncement ? 'Pengumuman' : 'Berita' }}</span>
        </nav>

        <span class="inline-block rounded-full {{ $isAnnouncement ? 'bg-warning-container text-warning' : 'bg-secondary-container text-on-secondary-container' }} px-3 py-1 text-[11px] font-bold uppercase tracking-wider">
            {{ $post->category }}
        </span>
        <h1 class="mt-4 font-display text-3xl font-extrabold leading-tight text-primary sm:text-4xl">{{ $post->title }}</h1>
        <p class="mt-3 text-sm text-on-surface-variant">
            @if ($post->published_at)<span class="font-mono tabular-nums">{{ $post->published_at->translatedFormat('d F Y') }}</span><span class="mx-1.5" aria-hidden="true">·</span>@endif{{ $post->user?->name ?? 'Humas Poliban' }}
        </p>

        @if ($post->image)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($post->image) }}" alt="{{ $post->title }}" class="mt-8 h-64 w-full rounded-xl object-cover sm:h-80">
        @else
            <div class="mt-8 flex h-64 items-end rounded-xl bg-gradient-to-br from-primary to-primary-container p-6 sm:h-80" role="img" aria-label="Sampul {{ $post->category }}">
                <span class="rounded-full bg-white/90 px-4 py-1.5 font-display text-sm font-bold text-primary">{{ $post->category }}</span>
            </div>
        @endif

        <div class="mt-8 space-y-5 text-base leading-8 text-on-surface">
            @foreach ($paragraphs as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        <a href="{{ route('news.index', ['type' => $isAnnouncement ? 'pengumuman' : 'berita']) }}" class="mt-10 inline-flex items-center gap-1.5 text-sm font-semibold text-secondary transition hover:text-primary">
            <span aria-hidden="true">←</span> Kembali ke Daftar {{ $isAnnouncement ? 'Pengumuman' : 'Berita' }}
        </a>
    </article>

    @if ($relatedPosts->isNotEmpty())
        <section class="bg-surface-container-low" aria-labelledby="terkait-judul">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <x-section-heading :title="$isAnnouncement ? 'Pengumuman Terkait' : 'Berita Terkait'" />
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedPosts as $related)
                        <x-news-card :post="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.public>

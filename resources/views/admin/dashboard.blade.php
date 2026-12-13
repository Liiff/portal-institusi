<x-layouts.admin title="Dashboard Ringkasan">
    <p class="text-sm text-on-surface-variant">Selamat datang, <span class="font-semibold text-primary">{{ auth()->user()->name }}</span> ({{ auth()->user()->role }}).</p>

    <dl class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-3">
        @foreach ([
            ['label' => 'Total Berita & Pengumuman', 'value' => $postsCount],
            ['label' => 'Published', 'value' => $publishedPostsCount],
            ['label' => 'Draft', 'value' => $draftPostsCount],
            ['label' => 'Agenda Mendatang', 'value' => $upcomingEventsCount],
            ['label' => 'Program Studi', 'value' => $studyProgramsCount],
            ['label' => 'Pengguna', 'value' => $usersCount],
        ] as $stat)
            <div class="rounded-md border border-outline-variant bg-surface-bright p-5 shadow-sm">
                <dd class="font-mono text-3xl font-medium tabular-nums text-primary">{{ $stat['value'] }}</dd>
                <dt class="mt-1 text-sm text-on-surface-variant">{{ $stat['label'] }}</dt>
            </div>
        @endforeach
    </dl>

    <section class="mt-8 rounded-md border border-outline-variant bg-surface-bright p-6 shadow-sm" aria-labelledby="terakhir-judul">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 id="terakhir-judul" class="font-display text-lg font-bold text-primary">Publikasi Berita Terakhir</h2>
            <a href="{{ route('admin.posts.index') }}" class="text-sm font-semibold text-secondary transition hover:text-primary">Kelola Berita →</a>
        </div>
        <ul class="mt-4 divide-y divide-outline-variant">
            @forelse ($latestPosts as $post)
                <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                    <span>
                        <span class="block font-display text-sm font-bold text-primary">{{ $post->title }}</span>
                        <span class="font-mono text-xs text-on-surface-variant">{{ $post->published_at?->translatedFormat('d M Y') ?? $post->created_at->translatedFormat('d M Y') }}</span>
                    </span>
                    <span class="rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider {{ $post->status === 'published' ? 'bg-secondary-container text-on-secondary-container' : 'bg-warning-container text-warning' }}">{{ $post->status }}</span>
                </li>
            @empty
                <li class="py-3 text-sm text-on-surface-variant">Belum ada berita/pengumuman.</li>
            @endforelse
        </ul>
    </section>
</x-layouts.admin>

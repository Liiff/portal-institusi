<x-layouts.public title="Berita &amp; Pengumuman" description="Daftar berita dan pengumuman resmi Politeknik Negeri Banjarmasin.">
    <section class="bg-primary text-on-primary">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <p class="text-sm font-semibold uppercase tracking-wider text-secondary-container">Kabar Kampus</p>
            <h1 class="mt-2 font-display text-3xl font-extrabold sm:text-4xl">Berita &amp; Pengumuman Poliban</h1>
            <p class="mt-3 max-w-3xl leading-7 text-on-primary-container">Liputan kegiatan kampus dan informasi resmi Politeknik Negeri Banjarmasin.</p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('news.index') }}" class="mb-8 flex flex-col gap-3 rounded-md border border-outline-variant bg-surface-container-lowest p-4 shadow-sm sm:flex-row sm:items-end" role="search">
            <div class="flex-1">
                <label for="q" class="mb-1.5 block text-sm font-semibold text-primary">Cari Berita / Pengumuman</label>
                <input id="q" name="q" type="search" value="{{ $query }}" placeholder="Ketik kata kunci judul atau isi…"
                       class="w-full rounded border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20">
            </div>
            <div>
                <label for="type" class="mb-1.5 block text-sm font-semibold text-primary">Kategori</label>
                <select id="type" name="type" class="w-full rounded border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20 sm:w-48">
                    <option value="" @selected($activeType === '')>Semua</option>
                    <option value="berita" @selected($activeType === 'berita')>Berita</option>
                    <option value="pengumuman" @selected($activeType === 'pengumuman')>Pengumuman</option>
                </select>
            </div>
            <button type="submit" class="rounded bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">Cari</button>
            @if ($activeType !== '' || $query !== '')
                <a href="{{ route('news.index') }}" class="rounded px-3 py-2.5 text-center text-sm font-semibold text-secondary transition hover:text-primary">Atur Ulang</a>
            @endif
        </form>

        @if ($query !== '' || $activeType !== '')
            <p class="mb-6 text-sm text-on-surface-variant">
                Menampilkan <span class="font-mono font-semibold tabular-nums text-primary">{{ $posts->total() }}</span> hasil
                @if ($query !== '') untuk “<span class="font-semibold text-on-surface">{{ $query }}</span>” @endif
                @if ($activeType !== '') pada kategori <span class="font-semibold capitalize text-on-surface">{{ $activeType }}</span> @endif.
            </p>
        @endif

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <x-news-card :post="$post" />
            @empty
                <p class="rounded-md border border-outline-variant bg-surface-container-lowest p-6 text-sm text-on-surface-variant md:col-span-2 lg:col-span-3">
                    Tidak ada berita atau pengumuman yang sesuai. Coba ubah kata kunci atau kategori pencarian.
                </p>
            @endforelse
        </div>

        <div class="mt-8">{{ $posts->links() }}</div>
    </section>
</x-layouts.public>

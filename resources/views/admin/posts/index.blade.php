<x-layouts.admin title="Kelola Berita">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-extrabold text-primary">Kelola Berita &amp; Pengumuman</h1>
            <p class="mt-1 text-sm text-on-surface-variant">Tulis, sunting, dan atur status publikasi konten.</p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="rounded bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">Tulis Baru</a>
    </div>

    <form method="GET" action="{{ route('admin.posts.index') }}" class="mt-6 flex flex-col gap-3 rounded-md border border-outline-variant bg-surface-bright p-4 shadow-sm sm:flex-row sm:items-end" role="search">
        <div class="flex-1">
            <label for="q" class="mb-1.5 block text-sm font-semibold text-primary">Cari</label>
            <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Judul, ringkasan, atau kategori…" class="w-full rounded border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
        </div>
        <div>
            <label for="type" class="mb-1.5 block text-sm font-semibold text-primary">Jenis</label>
            <select id="type" name="type" class="w-full rounded border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 sm:w-44">
                <option value="" @selected($type === '' || $type === null)>Semua</option>
                <option value="news" @selected($type === 'news')>Berita</option>
                <option value="announcement" @selected($type === 'announcement')>Pengumuman</option>
            </select>
        </div>
        <button type="submit" class="rounded bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">Cari</button>
    </form>

    <div class="mt-6 overflow-x-auto rounded-md border border-outline-variant bg-surface-bright shadow-sm">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead>
                <tr class="border-b border-outline-variant bg-surface-container-low text-on-surface-variant">
                    <th class="px-5 py-3 font-semibold">Judul</th>
                    <th class="px-5 py-3 font-semibold">Jenis</th>
                    <th class="px-5 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 font-semibold">Penulis</th>
                    <th class="px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($posts as $post)
                    <tr class="hover:bg-surface-container-low">
                        <td class="px-5 py-4">
                            <span class="block font-display font-bold text-primary">{{ $post->title }}</span>
                            <span class="font-mono text-xs text-on-surface-variant">{{ $post->slug }}</span>
                        </td>
                        <td class="px-5 py-4">{{ $post->type === 'announcement' ? 'Pengumuman' : 'Berita' }}<span class="block text-xs text-on-surface-variant">{{ $post->category }}</span></td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider {{ $post->status === 'published' ? 'bg-secondary-container text-on-secondary-container' : 'bg-warning-container text-warning' }}">{{ $post->status }}</span>
                        </td>
                        <td class="px-5 py-4">{{ $post->user?->name ?? '-' }}</td>
                        <td class="px-5 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="rounded border border-outline-variant px-3 py-1.5 text-xs font-semibold text-primary transition hover:bg-surface-container-low">Edit</a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus konten ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="rounded border border-error/40 px-3 py-1.5 text-xs font-semibold text-error transition hover:bg-error-container/40">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-6 text-on-surface-variant">Belum ada konten.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
</x-layouts.admin>

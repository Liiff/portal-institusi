<x-layouts.admin title="Kelola Hero Slider">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <h1 class="font-display text-2xl font-extrabold text-primary">Hero Slider</h1>
        <a href="{{ route('admin.hero-slides.create') }}" class="rounded bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">Tambah Slide</a>
    </div>
    <form method="GET" action="{{ route('admin.hero-slides.index') }}" class="mt-6 flex gap-3 rounded-md border border-outline-variant bg-surface-bright p-4 shadow-sm" role="search">
        <input name="q" type="search" value="{{ $q }}" placeholder="Cari judul, deskripsi, atau lencana…" class="flex-1 rounded border border-outline-variant bg-white px-3 py-2.5 text-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
        <button type="submit" class="rounded bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">Cari</button>
    </form>
    <div class="mt-6 overflow-x-auto rounded-md border border-outline-variant bg-surface-bright shadow-sm">
        <table class="w-full min-w-[680px] text-left text-sm">
            <thead><tr class="border-b border-outline-variant bg-surface-container-low text-on-surface-variant"><th class="px-5 py-3 font-semibold">Judul</th><th class="px-5 py-3 font-semibold">Urutan</th><th class="px-5 py-3 font-semibold">Aktif</th><th class="px-5 py-3 font-semibold">Aksi</th></tr></thead>
            <tbody class="divide-y divide-outline-variant">
            @forelse ($heroSlides as $slide)
                <tr class="hover:bg-surface-container-low">
                    <td class="px-5 py-4"><span class="block font-display font-bold text-primary">{{ $slide->title }}</span><span class="text-xs text-on-surface-variant">{{ $slide->badge }}</span></td>
                    <td class="px-5 py-4 font-mono tabular-nums">{{ $slide->sort_order }}</td>
                    <td class="px-5 py-4">{{ $slide->is_active ? 'Ya' : 'Tidak' }}</td>
                    <td class="px-5 py-4"><div class="flex gap-2"><a href="{{ route('admin.hero-slides.edit', $slide) }}" class="rounded border border-outline-variant px-3 py-1.5 text-xs font-semibold text-primary hover:bg-surface-container-low">Edit</a><form method="POST" action="{{ route('admin.hero-slides.destroy', $slide) }}" onsubmit="return confirm('Hapus slide ini?')">@csrf @method('DELETE')<button class="rounded border border-error/40 px-3 py-1.5 text-xs font-semibold text-error hover:bg-error-container/40">Hapus</button></form></div></td>
                </tr>
            @empty <tr><td colspan="4" class="px-5 py-6 text-on-surface-variant">Belum ada slide.</td></tr> @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $heroSlides->links() }}</div>
</x-layouts.admin>

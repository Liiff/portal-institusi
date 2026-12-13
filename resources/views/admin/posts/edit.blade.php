<x-layouts.admin title="Sunting Berita / Pengumuman">
    <h1 class="font-display text-2xl font-extrabold text-primary">Tulis / Sunting Berita</h1>
    <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" class="mt-6">
        @csrf @method('PUT')
        @include('admin.posts._form')
        <div class="mt-6 flex gap-3">
            <button type="submit" class="rounded bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">Simpan Publikasi</button>
            <a href="{{ route('admin.posts.index') }}" class="rounded border border-outline-variant px-5 py-2.5 text-sm font-semibold text-primary transition hover:bg-surface-container-low">Batal</a>
        </div>
    </form>
</x-layouts.admin>

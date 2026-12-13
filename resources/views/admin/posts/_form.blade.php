<div class="grid gap-6 lg:grid-cols-3">
    <div class="space-y-5 lg:col-span-2">
        <x-admin.field label="Judul" name="title" :value="$post->title" required placeholder="Tulis judul berita/pengumuman" />
        <x-admin.field label="Ringkasan" name="excerpt" type="textarea" :value="$post->excerpt" :rows="3" />
        <x-admin.field label="Isi Konten" name="body" type="textarea" :value="$post->body" :rows="12" required />
        <x-admin.image-field :current-path="$post->image" />
    </div>

    <div class="space-y-5">
        <section class="rounded-md border border-outline-variant bg-surface-bright p-5 shadow-sm" aria-labelledby="publikasi-judul">
            <h2 id="publikasi-judul" class="font-display text-base font-bold text-primary">Pengaturan Publikasi</h2>
            <div class="mt-4 space-y-4">
                <x-admin.field label="Jenis" name="type" type="select" :value="$post->type" required :options="['news' => 'Berita', 'announcement' => 'Pengumuman']" />
                <x-admin.field label="Status" name="status" type="select" :value="$post->status" required :options="['draft' => 'Draft', 'published' => 'Published']" />
                <x-admin.field label="Tanggal Publikasi" name="published_at" type="datetime-local" :value="$post->published_at?->format('Y-m-d\TH:i')" hint="Wajib diisi bila status Published." />
            </div>
        </section>

        <section class="rounded-md border border-outline-variant bg-surface-bright p-5 shadow-sm" aria-labelledby="slug-judul">
            <h2 id="slug-judul" class="font-display text-base font-bold text-primary">Slug &amp; Kategori</h2>
            <div class="mt-4 space-y-4">
                <x-admin.field label="Slug" name="slug" :value="$post->slug" hint="Huruf kecil, angka, dan tanda hubung. Kosongkan untuk dibuat otomatis dari judul." />
                <x-admin.field label="Kategori" name="category" :value="$post->category" />
            </div>
        </section>
    </div>
</div>

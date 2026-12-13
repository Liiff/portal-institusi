<div class="max-w-3xl space-y-5">
    <x-admin.field label="Judul" name="title" :value="$heroSlide->title" required />
    <x-admin.field label="Deskripsi" name="description" type="textarea" :value="$heroSlide->description" :rows="4" required />
    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.field label="Lencana" name="badge" :value="$heroSlide->badge" />
        <x-admin.field label="Urutan" name="sort_order" type="number" :value="$heroSlide->sort_order ?? 0" />
        <x-admin.field label="Label Tombol/CTA" name="cta_label" :value="$heroSlide->cta_label" />
        <x-admin.field label="URL/Kolom CTA" name="cta_url" :value="$heroSlide->cta_url" placeholder="/program-studi atau https://…" />
    </div>
    <x-admin.image-field :current-path="$heroSlide->image" />
    <label class="flex items-center gap-2 text-sm font-medium text-on-surface">
        <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-outline-variant accent-primary" @checked(old('is_active', $heroSlide->is_active))> Slide aktif
    </label>
</div>

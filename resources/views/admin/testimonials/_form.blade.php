<div class="max-w-3xl space-y-5">
    <x-admin.field label="Kutipan" name="quote" type="textarea" :value="$testimonial->quote" :rows="4" required />
    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.field label="Nama" name="name" :value="$testimonial->name" required />
        <x-admin.field label="Peran" name="role" :value="$testimonial->role" />
        <x-admin.field label="Urutan" name="sort_order" type="number" :value="$testimonial->sort_order ?? 0" />
    </div>
    <label class="flex items-center gap-2 text-sm font-medium text-on-surface"><input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-outline-variant accent-primary" @checked(old('is_active', $testimonial->is_active))> Testimoni aktif</label>
</div>

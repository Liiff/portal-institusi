<div class="max-w-3xl space-y-5">
    <x-admin.field label="Nama Fasilitas" name="name" :value="$facility->name" required />
    <x-admin.field label="Deskripsi" name="description" type="textarea" :value="$facility->description" :rows="4" required />
    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.field label="Lokasi" name="location" :value="$facility->location" />
        <x-admin.field label="Urutan" name="sort_order" type="number" :value="$facility->sort_order ?? 0" />
    </div>
    <x-admin.image-field :current-path="$facility->image" />
</div>

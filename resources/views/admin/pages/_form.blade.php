<div class="max-w-3xl space-y-5">
    <x-admin.field label="Key" name="key" :value="$page->key" required hint="Mis. sambutan atau visi-misi. Huruf kecil, angka, dan tanda hubung." />
    <x-admin.field label="Judul" name="title" :value="$page->title" />
    <x-admin.field label="Isi" name="content" type="textarea" :value="$page->content" :rows="10" required />
    <x-admin.image-field :current-path="$page->image" />
</div>

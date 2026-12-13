<div class="max-w-3xl space-y-5">
    <x-admin.field label="Label" name="label" :value="$siteLink->label" required />
    <x-admin.field label="URL" name="url" :value="$siteLink->url" required placeholder="https://… atau /jalur" />
    <x-admin.field label="Urutan" name="sort_order" type="number" :value="$siteLink->sort_order ?? 0" />
    <label class="flex items-center gap-2 text-sm font-medium text-on-surface"><input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-outline-variant accent-primary" @checked(old('is_active', $siteLink->is_active))> Tautan aktif</label>
</div>

<div class="max-w-3xl space-y-5">
    <x-admin.field label="Judul Agenda" name="title" :value="$event->title" required />
    <x-admin.field label="Slug" name="slug" :value="$event->slug" hint="Kosongkan untuk dibuat otomatis dari judul (unik)." />
    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.field label="Tanggal Mulai" name="start_date" type="datetime-local" :value="$event->start_date?->format('Y-m-d\TH:i')" required />
        <x-admin.field label="Tanggal Selesai" name="end_date" type="datetime-local" :value="$event->end_date?->format('Y-m-d\TH:i')" />
        <x-admin.field label="Lokasi" name="location" :value="$event->location" />
    </div>
    <x-admin.field label="Deskripsi" name="description" type="textarea" :value="$event->description" :rows="4" />
</div>

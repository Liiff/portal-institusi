<div class="max-w-3xl space-y-5">
    <x-admin.field label="Nama Program Studi" name="name" :value="$studyProgram->name" required />
    <div class="grid gap-5 sm:grid-cols-2">
        <x-admin.field label="Jurusan" name="department" :value="$studyProgram->department" required />
        <x-admin.field label="Jenjang" name="level" :value="$studyProgram->level" required placeholder="D3 atau D4" />
        <x-admin.field label="Akreditasi" name="accreditation" :value="$studyProgram->accreditation" />
        <x-admin.field label="Urutan" name="sort_order" type="number" :value="$studyProgram->sort_order ?? 0" />
    </div>
    <x-admin.field label="Deskripsi" name="description" type="textarea" :value="$studyProgram->description" :rows="4" />
</div>

<div class="max-w-3xl space-y-5">
    <x-admin.field label="Nama" name="name" :value="$user->name" required />
    <x-admin.field label="Email" name="email" type="email" :value="$user->email" required />
    <x-admin.field label="Role" name="role" type="select" :value="$user->role" required :options="['admin' => 'Admin — semua modul', 'editor' => 'Editor — berita & pengumuman']" />
    <x-admin.field label="Kata Sandi" name="password" type="password" hint="{{ $user->exists ? 'Kosongkan bila tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.' }}" />
    <x-admin.field label="Konfirmasi Kata Sandi" name="password_confirmation" type="password" />
</div>

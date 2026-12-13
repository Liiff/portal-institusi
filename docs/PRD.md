# PRD Portal Institusi Politeknik Negeri Banjarmasin

## 1. Latar belakang dan tujuan
Portal profil resmi sebagai pusat informasi, yang kontennya dikelola admin.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan pimpinan, berita, pengumuman, program studi,
fasilitas, testimoni, agenda terdekat), profil (visi-misi), program studi,
fasilitas, agenda, daftar, detail, dan pencarian berita/pengumuman,
footer berisi tautan sistem informasi.

## 4. Fitur admin
Login, logout, dashboard, CRUD: hero slider, sambutan, visi-misi, berita,
pengumuman, program studi, fasilitas, testimoni, tautan, agenda, pengguna.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita dan pengumuman.
Tanpa registrasi publik.

## 6. Data
- users (role: admin/editor)
- posts (type: news/announcement, slug unik, status: draft/published)
- pages (key: sambutan, visi-misi)
- study_programs, facilities, hero_slides, testimonials, site_links
- events (judul, slug, tanggal mulai, tanggal selesai, lokasi, deskripsi)

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik,
batas percobaan login, ukuran gambar maksimal 2 MB (jpg, png, webp).

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal),
PostgreSQL (produksi). Pakai Eloquent, hindari SQL khusus MySQL.

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Konten berstatus draft tidak bisa dibuka pengunjung
- Editor mendapat 403 saat membuka manajemen pengguna
- Agenda yang belum lewat tampil di beranda, diurutkan dari yang terdekat
- Tampilan rapi pada lebar 360 px dan 1366 px
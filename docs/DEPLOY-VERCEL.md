# Deploy ke Vercel (Praktikum 12)

Aplikasi berjalan di Vercel sebagai container FrankenPHP. Berkas yang dipakai:

- `Dockerfile.vercel` — multi-stage build (PHP 8.4 + intl, zip, pdo_pgsql; Composer; Node 22 untuk `npm run build`).
- `Caddyfile` — server FrankenPHP, root `/app/public`, `try_files`.
- `vercel.json` — service container + rewrite semua path ke service `app`.
- `.dockerignore` — `.env`, `node_modules`, `vendor`, dll. tidak ikut ke image.
- `bootstrap/app.php` — `$middleware->trustProxies(at: '*')` agar URL HTTPS di balik proxy Vercel terbaca benar.

## Prasyarat

1. Praktikum 11 selesai: database Supabase (PostgreSQL) berisi tabel, bucket publik `portal` + S3 access key sudah dibuat.
2. `.env` tidak ikut ke Git (sudah ada di `.gitignore`; cek dengan `git check-ignore .env`).
3. Kode sudah di-commit dan di-push ke repositori GitHub.

## 1. Push ke GitHub

```bash
git add Dockerfile.vercel Caddyfile vercel.json .dockerignore bootstrap/app.php docs/DEPLOY-VERCEL.md
git commit -m "Siapkan deployment Vercel"
git push origin main
```

## 2. Impor proyek di Vercel

1. Buka vercel.com → **Add New Project** → impor repositori GitHub.
2. Jangan ubah build command (build dilakukan di dalam Dockerfile).
3. Isi **Environment Variables** untuk Production (dan Preview bila perlu).

## 3. Environment Variables

Wajib:

| Variabel | Nilai |
| --- | --- |
| `APP_NAME` | `Portal Institusi` (atau nama institusi) |
| `APP_ENV` | `production` |
| `APP_KEY` | hasil `php artisan key:generate --show` dijalankan lokal |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://nama-proyek.vercel.app` (diisi setelah deploy pertama) |
| `APP_LOCALE` | `id` |
| `LOG_CHANNEL` | `stderr` |
| `SESSION_DRIVER` | `database` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` |
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | host Session pooler Supabase |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | `postgres.PROJECT_REF` |
| `DB_PASSWORD` | password database Supabase |
| `DB_SSLMODE` | `require` |
| `FILESYSTEM_DISK` | `s3` |
| `AWS_ACCESS_KEY_ID` | access key Supabase Storage |
| `AWS_SECRET_ACCESS_KEY` | secret key Supabase Storage |
| `AWS_DEFAULT_REGION` | region proyek (mis. `ap-southeast-1`) |
| `AWS_BUCKET` | `portal` |
| `AWS_ENDPOINT` | `https://PROJECT_REF.storage.supabase.co/storage/v1/s3` |
| `AWS_URL` | `https://PROJECT_REF.supabase.co/storage/v1/object/public/portal` |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `true` |

Opsional (hanya dipakai seeder): `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`.

Jangan menempelkan nilai kredensial ke repositori, prompt, atau laporan.

## 4. Deploy dan migrasi

1. Klik **Deploy**. Setelah selesai, salin domain yang didapat.
2. Perbarui `APP_URL` di Environment Variables, lalu **Redeploy**.
3. Jalankan migrasi + seeder **dari komputer lokal** (jangan saat container dinyalakan). Pastikan `.env` lokal mengarah ke database Supabase produksi, lalu:

   ```bash
   php artisan config:clear
   php artisan migrate --force --seed
   ```

   Tabel `sessions` dan `cache` ikut dibuat oleh migration sehingga driver `database` berfungsi.

## 5. Pemeriksaan

- Buka `https://nama-proyek.vercel.app` — CSS dan gambar tampil, tidak ada error 500.
- Login admin, buat satu berita, unggah gambar (tersimpan di Supabase Storage), lalu cek tampil di halaman publik.
- Cek `https://nama-proyek.vercel.app/up` mengembalikan status 200.
- Bila error 500, cek **Runtime Logs** dan pastikan `APP_KEY` serta variabel `DB_*`/`AWS_*` terisi.

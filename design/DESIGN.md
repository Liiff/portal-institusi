# Portal Poliban — Design System (`DESIGN.md`)

Sistem desain resmi, modern, dan bersih untuk portal web publik dan dashboard admin **Politeknik Negeri Banjarmasin (Poliban)** dengan palet biru tua dan aksen kuning emas.

---

## 1. Warna (Colors)

Palet warna berakar pada identitas institusional Poliban: **Biru Tua** sebagai warna utama, dipadukan dengan **Kuning Emas** sebagai aksen, di atas permukaan terang yang bersih.

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `primary` | `#00183E` | Navigasi utama, header institusional, tombol aksi primer, penekanan resmi |
| `on-primary` | `#FFFFFF` | Teks/ikon di atas `primary` |
| `primary-container` | `#0B2C5F` | Kontainer primer |
| `on-primary-container` | `#EDF0FF` | Teks/ikon di atas `primary-container` |
| `secondary` | `#795900` | Aksen kuning emas |
| `on-secondary` | `#FFFFFF` | Teks/ikon di atas `secondary` |
| `secondary-container` | `#FFC641` | Sorotan informasi, lencana kategori unggulan, indikator aktif |
| `on-secondary-container` | `#261A00` | Teks/ikon di atas `secondary-container` |
| `accent` | `#D4A017` | Aksen emas tambahan |
| `on-accent` | `#1A1200` | Teks/ikon di atas `accent` |
| `tertiary` | `#2F0F00` | Aksen tersier |
| `on-tertiary` | `#FFFFFF` | Teks/ikon di atas `tertiary` |
| `tertiary-container` | `#501F00` | Kontainer tersier |
| `on-tertiary-container` | `#FFDBCA` | Teks/ikon di atas `tertiary-container` |
| `success` | `#146C2E` | Status sukses / terbit |
| `on-success` | `#FFFFFF` | Teks/ikon di atas `success` |
| `success-container` | `#D3F2D8` | Latar lencana sukses |
| `on-success-container` | `#0A3D17` | Teks di atas `success-container` |
| `warning` | `#8C5A00` | Status peringatan / draf |
| `on-warning` | `#FFFFFF` | Teks/ikon di atas `warning` |
| `warning-container` | `#FFDEA8` | Latar lencana peringatan |
| `on-warning-container` | `#332000` | Teks di atas `warning-container` |
| `error` | `#BA1A1A` | Status error / hapus / validasi gagal |
| `on-error` | `#FFFFFF` | Teks/ikon di atas `error` |
| `error-container` | `#FFDAD6` | Latar pesan error |
| `on-error-container` | `#93000A` | Teks di atas `error-container` |
| `background` | `#FAF9FE` | Latar belakang utama halaman |
| `on-background` | `#1A1B1F` | Teks utama di atas `background` |
| `surface` | `#FAF9FE` | Permukaan dasar |
| `surface-dim` | `#DAD9DE` | Permukaan redup |
| `surface-bright` | `#FFFFFF` | Permukaan terang |
| `surface-container-lowest` | `#FFFFFF` | Kartu / kontainer paling terang |
| `surface-container-low` | `#F4F3F8` | Kontainer tingkat rendah |
| `surface-container` | `#EEEDF2` | Kontainer standar |
| `surface-container-high` | `#E9E7EC` | Kontainer tingkat tinggi |
| `surface-container-highest` | `#E3E2E7` | Kontainer tertinggi |
| `on-surface` | `#1A1B1F` | Teks utama di atas `surface` |
| `surface-variant` | `#E0E2ED` | Variasi permukaan |
| `on-surface-variant` | `#44474F` | Teks sekunder / keterangan |
| `outline` | `#747780` | Garis batas standar |
| `outline-variant` | `#C4C6D1` | Garis batas halus (low-contrast) |
| `inverse-surface` | `#2F3034` | Permukaan terbalik (gelap) |
| `inverse-on-surface` | `#F1F0F5` | Teks di atas `inverse-surface` |
| `inverse-primary` | `#AEC6FF` | Aksen primer di atas permukaan gelap |

---

## 2. Font & Tipografi (Typography)

- **Heading / Display:** `Mulish` (proporsi geometris modern dan berwibawa)
- **Body / UI:** `Instrument Sans` (keterbacaan optimal pada berita panjang dan tabel data)
- **Monospace:** `Spline Sans Mono` (kode program studi, angka statistik, stempel waktu)

| Token | Font Family | Size | Weight | Line Height | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Mulish | `44px` | `800` | `52px` | `-0.5px` |
| `display-lg-mobile` | Mulish | `30px` | `800` | `38px` | `-0.25px` |
| `display-md` | Mulish | `36px` | `700` | `44px` | `-0.25px` |
| `display-md-mobile` | Mulish | `26px` | `700` | `34px` | `-0.2px` |
| `headline-lg` | Mulish | `34px` | `700` | `42px` | `-0.2px` |
| `headline-lg-mobile` | Mulish | `24px` | `700` | `32px` | `-0.15px` |
| `headline-md` | Mulish | `24px` | `700` | `32px` | `-0.1px` |
| `headline-sm` | Mulish | `20px` | `700` | `28px` | `0px` |
| `title-lg` | Mulish | `18px` | `700` | `26px` | `0px` |
| `title-md` | Instrument Sans | `16px` | `600` | `24px` | `0.1px` |
| `body-lg` | Instrument Sans | `16px` | `400` | `26px` | `0px` |
| `body-md` | Instrument Sans | `14px` | `400` | `22px` | `0px` |
| `body-sm` | Instrument Sans | `12px` | `400` | `18px` | `0.1px` |
| `label-lg` | Instrument Sans | `14px` | `600` | `20px` | `0.1px` |
| `label-md` | Instrument Sans | `12px` | `600` | `16px` | `0.25px` |
| `label-sm` | Instrument Sans | `11px` | `600` | `14px` | `0.4px` |
| `mono-md` | Spline Sans Mono | `13px` | `500` | `18px` | `0px` |

---

## 3. Jarak, Tata Letak & Bentuk (Spacing, Layout & Shapes)

### Tata Letak (Layout)
- **Portal Publik:** Fixed-Max-Width Grid (`max-width: 1280px`), 12 kolom pada desktop, reflow 1 kolom pada mobile (`390px`).
- **Dashboard Admin:** Sidebar Persisten + Area Konten Fleksibel.

### Skala Jarak (Spacing)
Mengikuti kelipatan `4px` / `8px`:

| Token | Nilai |
| :--- | :--- |
| `gutter-xs` | `4px` |
| `gutter-sm` | `8px` |
| `gutter-md` | `16px` |
| `gutter-lg` | `24px` |
| `gutter-xl` | `32px` |
| `section` | `56px` |
| `page-margin` | `24px` |

### Sudut Membulat (Border Radius)
| Token | Nilai | Kegunaan |
| :--- | :--- | :--- |
| `sm` | `4px` | Elemen kecil |
| `DEFAULT` | `8px` | Tombol dan kolom input |
| `md` | `12px` | Kartu dan kontainer utama |
| `lg` | `16px` | Kontainer besar |
| `xl` | `24px` | Hero / panel besar |
| `full` | `9999px` | Lencana kategori kecil dan avatar |

### Elevasi & Kedalaman
- Gunakan **Tonal Layers** (`surface` -> `surface-container-lowest` / `surface-container-low`) dan **Low-Contrast Outlines** (`outline-variant`).
- Bayangan halus (`shadow-sm` / `shadow-md`) hanya untuk elemen melayang (dropdown, modal, kartu hero). Hindari `backdrop-blur` pada kartu konten.

### Gerakan (Motion)
- `state-change`: `120ms ease-out`
- `surface-enter`: `240ms cubic-bezier(0.2, 0, 0, 1)`
- `surface-exit`: `150ms cubic-bezier(0.3, 0, 1, 1)`

---

## 4. Komponen (Components)

Komponen utama yang digunakan di seluruh halaman:
- **Button:** `button-primary`, `button-icon`, `button-with-icon`
- **Card:** `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field:** `input-field-text`, `input-field-icon`
- **Table:** `table-standard`, `table-interactive`, `table-selectable`
- **Typography:** `typography-display`, `typography-body`, `typography-label`

---

## 5. Daftar Halaman Ekspor Stitch

Seluruh 9 halaman proyek `portal-institusi` tersedia di folder `design/`:

1. `1._beranda_portal_poliban_desktop/code.html` — 1. Beranda Portal Poliban (Desktop)
2. `1b._beranda_portal_poliban_mobile/code.html` — 1b. Beranda Portal Poliban (Mobile)
3. `2._profil_program_studi_fasilitas_agenda/code.html` — 2. Profil, Program Studi, Fasilitas & Agenda
4. `3a._daftar_berita/code.html` — 3a. Daftar Berita
5. `3b._detail_berita/code.html` — 3b. Detail Berita
6. `4._login_admin/code.html` — 4. Login Admin
7. `5._dashboard_admin/code.html` — 5. Dashboard Admin
8. `6a._tabel_kelola_berita/code.html` — 6a. Tabel Kelola Berita
9. `6b._form_kelola_berita/code.html` — 6b. Form Kelola Berita

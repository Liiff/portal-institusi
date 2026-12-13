---
name: "Portal Poliban — Sistem Desain"
description: "Sistem desain resmi, modern, dan bersih untuk portal web dan dashboard admin Politeknik Negeri Banjarmasin dengan palet biru tua dan aksen kuning emas."
---

## Overview

Sistem desain ini dirancang untuk portal informasi publik dan sistem administrasi internal **Politeknik Negeri Banjarmasin (Poliban)**. Antarmuka memancarkan karakter **resmi, modern, bersih, dan terpercaya** sebagai perguruan tinggi vokasi negeri perintis di Kalimantan Selatan.

- **Audiens:** Calon mahasiswa, mahasiswa aktif, dosen, mitra industri, masyarakat umum, serta administrator konten kampus.
- **Gaya Visual:** Corporate / Modern dengan tata letak berbasis grid yang terstruktur, ruang bernapas yang lega, tipografi tegas dan mudah dipindai, serta hierarki permukaan tonal yang rapi tanpa dekorasi berlebihan.

## Colors

Palet warna berakar pada identitas institusional Politeknik Negeri Banjarmasin: **Biru Tua** sebagai warna utama yang melambangkan otoritas akademik dan keandalan, dipadukan dengan **Kuning Emas** sebagai aksen kehormatan dan penanda aksi penting, di atas kanvas terang yang bersih.

- **Primary (`#00183E`) & Primary Container (`#0B2C5F`):** Digunakan untuk navigasi utama, header institusional, tombol aksi primer, dan elemen penekanan resmi.
- **Secondary (`#795900`) & Secondary Container (`#FFC641`):** Aksen kuning emas untuk sorotan informasi, lencana kategori unggulan, indikator aktif, dan penekanan visual terbatas.
- **Neutral Surfaces (`#FAF9FE` hingga `#E3E2E7`):** Permukaan terang berlapis untuk memisahkan bagian konten tanpa ketergantungan pada garis batas berat.
- **Status (`success`, `warning`, `error`):** Hanya digunakan untuk status sistem, validasi formulir, dan lencana status publikasi di dashboard admin.

```yaml
colors:
  primary: "#00183E"
  on-primary: "#FFFFFF"
  primary-container: "#0B2C5F"
  on-primary-container: "#EDF0FF"
  secondary: "#795900"
  on-secondary: "#FFFFFF"
  secondary-container: "#FFC641"
  on-secondary-container: "#261A00"
  accent: "#D4A017"
  on-accent: "#1A1200"
  tertiary: "#2F0F00"
  on-tertiary: "#FFFFFF"
  tertiary-container: "#501F00"
  on-tertiary-container: "#FFDBCA"
  success: "#146C2E"
  on-success: "#FFFFFF"
  success-container: "#D3F2D8"
  on-success-container: "#0A3D17"
  warning: "#8C5A00"
  on-warning: "#FFFFFF"
  warning-container: "#FFDEA8"
  on-warning-container: "#332000"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  error-container: "#FFDAD6"
  on-error-container: "#93000A"
  background: "#FAF9FE"
  on-background: "#1A1B1F"
  surface: "#FAF9FE"
  surface-dim: "#DAD9DE"
  surface-bright: "#FFFFFF"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#F4F3F8"
  surface-container: "#EEEDF2"
  surface-container-high: "#E9E7EC"
  surface-container-highest: "#E3E2E7"
  on-surface: "#1A1B1F"
  surface-variant: "#E0E2ED"
  on-surface-variant: "#44474F"
  outline: "#747780"
  outline-variant: "#C4C6D1"
  inverse-surface: "#2F3034"
  inverse-on-surface: "#F1F0F5"
  inverse-primary: "#AEC6FF"
```

## Typography

Strategi tipografi menggunakan **Mulish** untuk judul dan tajuk karena proporsi geometrisnya yang modern dan berwibawa, **Instrument Sans** untuk teks isi dan kontrol antarmuka agar keterbacaan tetap optimal pada berita panjang maupun tabel data, serta **Spline Sans Mono** untuk kode program studi, angka statistik, dan stempel waktu.

```yaml
typography:
  display-lg:
    fontFamily: "Mulish"
    fontSize: 44px
    fontWeight: 800
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Mulish"
    fontSize: 30px
    fontWeight: 800
    lineHeight: 38px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Mulish"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  display-md-mobile:
    fontFamily: "Mulish"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-lg:
    fontFamily: "Mulish"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.2px
  headline-lg-mobile:
    fontFamily: "Mulish"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "Mulish"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.1px
  headline-sm:
    fontFamily: "Mulish"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Mulish"
    fontSize: 18px
    fontWeight: 700
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0.1px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 11px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.4px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak portal publik menggunakan **Fixed-Max-Width Grid** (maksimal `1280px`) dengan sistem 12 kolom pada desktop dan reflow 1 kolom yang rapi pada perangkat mobile (`390px`). Dashboard admin menggunakan tata letak **Sidebar Persisten + Area Konten Fleksibel**. Skala jarak mengikuti kelipatan `4px` / `8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** (perbedaan tingkat warna permukaan dari `surface` ke `surface-container-lowest` dan `surface-container-low`) serta **Low-Contrast Outlines** (`outline-variant`) yang tipis. Bayangan halus (`shadow-sm` / `shadow-md`) hanya dipakai untuk elemen melayang seperti menu dropdown, modal, dan kartu hero yang menonjol. Hindari efek kaca buram (`backdrop-blur`) pada kartu konten agar teks selalu tajam.

## Shapes

Bahasa bentuk memadukan ketegasan institusional dengan keramahan modern: sudut membulat moderat (`8px` hingga `12px`) untuk kartu dan kontainer utama, `8px` untuk tombol dan kolom input, serta `9999px` hanya untuk lencana kategori kecil atau avatar.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, fungsional, dan tidak berlebihan. Umpan balik interaktif pada tombol, tautan navigasi, dan baris tabel merespons seketika, sedangkan peralihan slide hero dan panel tab melambat secara halus. Hormati `prefers-reduced-motion` dan animasikan hanya `transform`, `opacity`, serta warna.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Suara:** Resmi, informatif, lugas, dan ramah akademik dalam Bahasa Indonesia baku yang modern (hindari jargon berlebihan).
- **Kapitalisasi:** Gunakan *Title Case* untuk judul halaman, nama jurusan/program studi, dan item menu utama; gunakan *Sentence case* untuk kalimat isi, ringkasan berita, dan keterangan formulir.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas dan spesifik, seperti *"Lihat Semua Berita"*, *"Simpan Publikasi"*, *"Masuk ke Dashboard"*, bukan sekadar *"OK"* atau *"Kirim"*.
- **Format Tanggal & Angka:** Gunakan format tanggal Indonesia (`12 Desember 2026`) dan `tabular-nums` untuk seluruh angka statistik, kode prodi, dan tanggal pada tabel.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`

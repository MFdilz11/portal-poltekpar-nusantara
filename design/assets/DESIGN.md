---
name: "Politeknik Pariwisata Nusantara"
description: "Sistem desain portal resmi perguruan tinggi vokasi pariwisata Nusantara yang bersih, hangat, akademis, dan ramah hospitality."
---

## Overview

Portal resmi **Politeknik Pariwisata Nusantara** memadukan wibawa institusi pendidikan tinggi vokasi dengan kehangatan keramahtamahan (*hospitality*) tropis Nusantara. Antarmuka dirancang untuk calon mahasiswa, mitra industri, wisatawan edukasi, serta sivitas akademika agar mudah menavigasi program studi, berita kampus, fasilitas praktik, dan paket wisata edukasi.

Gaya visual mengusung **Modern Academic Hospitality**: tata letak lapang dengan *whitespace* lega, kartu bersudut membulat lembut, bayangan ambient halus, serta kontras teks tinggi yang nyaman dibaca di desktop maupun perangkat seluler.

## Colors

Palet warna berpusat pada **Deep Ocean Teal** (`#0F4C5C`) sebagai warna primer yang mencerminkan kedalaman ilmu dan ketenangan laut Nusantara, dipadukan dengan **Warm Sand Gold** (`#D99B26`) sebagai aksen hangat yang merepresentasikan keramahan dan prestasi. Latar utama menggunakan off-white bersih (`#F8FAFC`) dan putih murni (`#FFFFFF`) dengan teks slate gelap (`#1E293B`) dan slate sekunder (`#475569`).

- **Deep Ocean Teal (`#0F4C5C`):** Warna utama untuk tombol aksi primer, header aksen, ikon aktif, dan elemen identitas kampus.
- **Warm Sand Gold (`#D99B26`):** Warna aksen untuk badge kategori, penanda akreditasi, dan sorotan wisata edukasi.
- **Off-White & Pure White (`#F8FAFC` / `#FFFFFF`):** Latar halaman utama dan permukaan kartu agar foto kampus dan kuliner tampil menonjol.
- **Slate Gelap & Sekunder (`#1E293B` / `#475569`):** Hirarki teks utama dan deskripsi dengan keterbacaan optimal.

```yaml
colors:
  deep-ocean-teal: "#0F4C5C"
  warm-sand-gold: "#D99B26"
  primary: "#0F4C5C"
  primary-deep: "#0A3742"
  on-primary: "#FFFFFF"
  primary-container: "#DCF5FF"
  on-primary-container: "#003542"
  secondary: "#D99B26"
  on-secondary: "#0F2A33"
  secondary-container: "#FFEEDA"
  on-secondary-container: "#432C00"
  surface: "#F8FAFC"
  surface-container-lowest: "#FFFFFF"
  surface-container-low: "#EFF1F3"
  surface-container: "#EAF2F6"
  surface-container-high: "#DCE4E7"
  on-surface: "#1E293B"
  on-surface-variant: "#475569"
  outline: "#70787C"
  outline-variant: "#DCE4E7"
  inverse-surface: "#001F28"
  inverse-on-surface: "#F9FDFF"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#166534"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
```

## Typography

Sistem tipografi memadukan **Plus Jakarta Sans** untuk judul dan label navigasi yang tegas serta berkarakter modern, dengan **Inter** untuk teks isi agar nyaman dibaca pada paragraf panjang seperti profil visi-misi, itinerary wisata, dan pengumuman akademik.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 800
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 800
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.25px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** 12 kolom (maksimum `1280px` dengan margin halaman responsif) pada desktop dan **Fluid Grid** 1 kolom pada perangkat seluler (`360px`–`390px`). Skala spasi berbasis kelipatan `4px` / `8px` menjaga ritme visual yang konsisten antara jarak komponen internal dan jarak antarseksi.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hirarki visual dibangun melalui lapisan permukaan (*tonal layers*) antara `#F8FAFC` (latar halaman), `#FFFFFF` (kartu utama), dan `#EAF2F6` (area sorotan lembut), dipadukan dengan bayangan ambient halus (`shadow-sm` hingga `shadow-md`) dan garis tepi tipis `outline-variant` (`#DCE4E7`) tanpa efek berat atau *glassmorphism* berlebihan.

## Shapes

Bahasa bentuk menekankan sudut membulat yang lembut dan ramah namun tetap terstruktur rapi untuk konteks akademik.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 10px
  lg: 8px
  xl: 12px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat tenang, cepat, dan fungsional. Transisi warna dan elevasi tombol berlangsung instan, sementara perpindahan kartu atau tab menggunakan kurva deselerasi halus tanpa animasi berulang yang mengganggu.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Nada Suara:** Akademik, ramah, informatif, dan meyakinkan dalam Bahasa Indonesia baku yang hangat (*hospitality-driven*).
- **Kapitalisasi:** *Title Case* untuk nama menu, judul kartu, dan program studi; *Sentence case* untuk deskripsi, kutipan, dan rincian itinerary.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas seperti *"Jelajahi Paket Wisata"*, *"Lihat Program Studi"*, *"Lihat Detail"*, dan *"Daftar Sekarang"*.
- **Format Angka & Tanggal:** Harga menggunakan format Rupiah Indonesia (`Rp 350.000 / orang`), durasi dalam format jelas (`1 Hari (08.00 – 16.00 WIB)`), dan tanggal lengkap (`15 November 2026`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Tabs** → `@components/tabs.html` — `tabs-horizontal`, `tabs-with-icon`

---
name: Warta BM3
description: Sistem desain portal berita dan agenda modern berbasis blok komponen Flowbite dan mikro-interaksi Uiverse untuk SMK Bina Mandiri Multimedia.
colors:
  royal-brand: "#2563eb"
  royal-deep: "#1d4ed8"
  royal-soft: "#eff6ff"
  emerald-verified: "#059669"
  emerald-soft: "#ecfdf5"
  amber-curation: "#d97706"
  amber-soft: "#fffbeb"
  crimson-urgent: "#dc2626"
  slate-canvas: "#f8fafc"
  card-white: "#ffffff"
  slate-well: "#f1f5f9"
  slate-ink: "#0f172a"
  slate-body: "#334155"
  slate-muted: "#64748b"
  slate-border: "#e2e8f0"
  midnight-canvas: "#0b1120"
  midnight-card: "#111827"
typography:
  display:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 700
    lineHeight: 1.2
  headline:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.28
  title:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 700
    lineHeight: 1.35
  body:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.55
  control:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 600
    lineHeight: 1.4
  label:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 600
    lineHeight: 1.3
  caption:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.35
  mono:
    fontFamily: "JetBrains Mono, ui-monospace, monospace"
    fontSize: "0.875rem"
    fontWeight: 700
    lineHeight: 1.3
rounded:
  md: "12px"
  lg: "16px"
  pill: "9999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "40px"
components:
  button-primary:
    backgroundColor: "{colors.royal-brand}"
    textColor: "{colors.card-white}"
    rounded: "{rounded.md}"
    padding: "11px 19px"
  button-primary-hover:
    backgroundColor: "{colors.royal-deep}"
  button-secondary:
    backgroundColor: "{colors.card-white}"
    textColor: "{colors.slate-ink}"
    rounded: "{rounded.md}"
    padding: "10px 18px"
  pill-filter:
    backgroundColor: "{colors.card-white}"
    textColor: "{colors.slate-body}"
    rounded: "{rounded.pill}"
    padding: "7px 15px"
  pill-filter-active:
    backgroundColor: "{colors.royal-brand}"
    textColor: "{colors.card-white}"
    rounded: "{rounded.pill}"
    padding: "7px 15px"
---

# Design System: Warta BM3

## Overview

**Creative North Star: "Flowbite Architecture, Uiverse Tactile Craft"**

Warta BM3 menggabungkan ketegasan arsitektur blok UI **Flowbite** (Sticky Navbar dengan menu dropdown interaktif, Banner Pengumuman yang dapat ditutup, Bento Hero Overlay Card, Vertical Timeline, Blog Card Grid 3 kolom, dan Tabel Data Dasbor) dengan komponen mikro-interaksi terpoles khas **Uiverse** (sakelar tema matahari/bulan geser, tombol kapsul dengan ikon meluncur, bilah pencarian `Ctrl+K`, ubin penghitung mundur digital, serta kartu sorot angkat-halus).

**Key Characteristics:**
- Permukaan kartu modern bersih (`#FFFFFF` di atas kanvas `#F8FAFC`, serta `#111827` di atas `#0B1120` pada mode gelap `.dark`).
- Sudut kartu lembut modern (`12px` hingga `16px`) dengan bayangan bertingkat yang terangkat halus saat disentuh.
- Komponen JS interaktif resmi Flowbite (`dropdown`, `collapse`, `dismiss`) dipadukan transisi CSS `transform` 60fps bergaya Uiverse.
- Tipografi sans geometris modern `Archivo` swahost dengan angka digital tabular `JetBrains Mono`.

## Colors

Palet bertumpu pada kontras bersih Slate dengan sinyal utama Royal Blue khas Flowbite serta indikator status fungsional.

### Primary
- **Royal Brand**: Digunakan untuk tombol aksi utama Uiverse, navigasi aktif, lencana rubrik utama, cincin fokus, dan sorotan garis atas kartu saat disentuh.

### Secondary
- **Emerald Verified**: Menandai widget Agenda Terdekat, status artikel resmi terbit, dan konfirmasi kehadiran RSVP.

### Tertiary
- **Amber Curation**: Menandai naskah siswa di antrean Meja Kurasi Pembina serta edaran resmi penting.

### Neutral
- **Slate Canvas & Midnight Canvas**: Latar belakang halaman utama pada mode terang dan gelap.
- **Card White & Midnight Card**: Permukaan kartu berita, panel kalender, navbar, dan tabel dasbor.
- **Slate Ink, Slate Body & Slate Muted**: Hirarki teks kontras tinggi untuk judul, isi artikel, dan metadata waktu.
- **Slate Border**: Garis pembatas halus pada kartu, tabel, dan input formulir.

### Named Rules
**The Clean Slate Rule.** Seluruh permukaan netral menggunakan spektrum Slate bersih dan tajam pada mode terang maupun gelap, tanpa rona krem kekuningan.

## Typography

**Display & Body Font:** Archivo (dengan fallback system-ui, sans-serif)
**Label/Mono Font:** JetBrains Mono (untuk ubin hitung mundur digital, tanggal, dan penghitung statistik)

**Character:** Penggunaan `Archivo` secara konsisten di seluruh tajuk, kartu, dan kontrol menghasilkan tampilan portal teknologi sekolah yang modern, ringkas, dan cepat dipindai, didukung `JetBrains Mono` untuk ketepatan angka waktu nyata.

### Hierarchy
- **Display** (700, 1.875rem–2.25rem, line-height 1.2): Tajuk berita utama pada Bento Hero Overlay dan halaman baca artikel.
- **Headline** (700, 1.25rem–1.5rem, line-height 1.28): Kepala seksi beranda, kalender bulanan, dan meja redaksi.
- **Title** (700, 1.125rem, line-height 1.35): Judul kartu berita pada grid 3 kolom dan kartu agenda.
- **Body** (400, 0.875rem–1.0625rem, line-height 1.55–1.8): Ringkasan kartu serta isi artikel penuh dengan lebar baca `70ch`.
- **Label & Pill** (600–700, 0.75rem–0.8125rem): Lencana status berbentuk kapsul penuh (`rounded-full`).

## Layout

Kontainer utama (`portal-container`) dibatasi pada `82rem` di tengah layar. Halaman depan dibuka dengan **Bento Grid 12 Kolom**: 7 kolom kiri untuk kartu Hero foto penuh berlapis scrim gelap bawah, dan 5 kolom kanan untuk kartu Radar Agenda Terdekat yang memuat 4 ubin hitung mundur digital beserta linimasa vertikal Flowbite. Daftar berita di bawahnya tersusun dalam grid responsif 3 kolom (`1 -> 2 -> 3` kolom).

## Elevation & Depth

Kartu memiliki bayangan dasar tipis (`--shadow-card`) saat diam dan terangkat `-4px` disertai bayangan lembut (`--shadow-lift`) serta garis aksen biru di tepi atas ketika disentuh kursor.

### Shadow Vocabulary
- **Card Rest** (`0 1px 3px rgba(15, 23, 42, 0.06)`): Bayangan dasar seluruh kartu putih.
- **Uiverse Hover Lift** (`0 16px 32px -10px rgba(15, 23, 42, 0.14)`): Elevasi interaktif saat kartu berita atau peran akun uji disentuh.

## Shapes

Kartu kontainer menggunakan radius `16px` (`rounded-2xl`), tombol dan kolom input menggunakan radius `12px` (`rounded-xl`), sedangkan lencana status, sakelar tema, dan tab filter memakai bentuk kapsul penuh (`9999px`).

## Components

### Buttons
- **Shape:** Kapsul persegi-lembut (`12px` radius).
- **Primary (`uiv-btn-primary`):** Latar Royal Brand dengan bayangan biru halus dan kotak ikon transparan di sisi kanan yang bergeser `3px` saat disentuh.
- **Secondary (`uiv-btn-secondary`):** Tombol taktil Uiverse berbingkai tegas dengan bibir bayangan bawah `2px` yang menekan turun saat diklik.

### Chips
- **Style (`uiv-pill`):** Kapsul penuh (`9999px`) berbingkai tipis Slate Border.
- **State:** Status aktif mengubah latar menjadi Royal Brand penuh dengan teks putih dan bayangan biru lembut.

### Cards / Containers
- **Corner Style:** `16px` (`rounded-2xl`) dengan animasi garis sorot atas `3px` (`transform: scaleX()`).
- **Background:** Card White (`#FFFFFF`) di mode terang dan Midnight Card (`#111827`) di mode gelap.

### Inputs / Fields
- **Style (`fb-input`):** Kolom masukan bergaya Flowbite dengan radius `12px`, ikon kaca pembesar di kiri, dan petunjuk pintasan `Ctrl K` di kanan.
- **Focus:** Cincin fokus `2px` Royal Brand muncul seketika.

### Navigation
- **Style:** Flowbite Sticky Navbar berlapis kaca halus (`backdrop-blur-md`) dengan dropdown Lensa Pembaca, sakelar matahari/bulan Uiverse, dropdown profil pengguna, serta menu lipat seluler resmi Flowbite.

### Uiverse Sun/Moon Theme Switch & Digital Countdown Tiles
Sakelar geser bulat dengan ikon matahari dan bulan sabit untuk mengganti tema `.dark` seketika, serta 4 kotak jam digital gelap (`uiv-digit-tile`) untuk hitung mundur detik nyata menuju acara sekolah terdekat.

## Do's and Don'ts

### Do:
- **Do** gunakan pola komponen resmi Flowbite (`data-dropdown-toggle`, `data-collapse-toggle`, `data-dismiss-target`) bersama kelas interaksi `.uiv-*`.
- **Do** pastikan setiap warna permukaan memiliki pasangan mode terang dan `.dark` yang kontras dan bersih.

### Don't:
- **Don't** menggunakan `transition: all` atau menganimasikan properti tata letak (`width`, `height`, `left`, `top`).
- **Don't** mengembalikan warna latar kertas krem atau tipografi koran jadul ke komponen mana pun.

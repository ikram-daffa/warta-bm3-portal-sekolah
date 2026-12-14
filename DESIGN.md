---
name: Warta BM3
description: Sistem desain portal berita dan agenda sekolah yang natural, bersih, dan ramah perangkat seluler berbasis komponen Flowbite dengan tipografi humanis Source Sans 3.
colors:
  school-blue: "#1d4ed8"
  school-blue-deep: "#1e40af"
  school-blue-soft: "#eff6ff"
  emerald-verified: "#047857"
  emerald-soft: "#ecfdf5"
  amber-notice: "#b45309"
  amber-soft: "#fffbeb"
  crimson-alert: "#b91c1c"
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
    fontFamily: "Source Sans 3, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif"
    fontSize: "1.875rem"
    fontWeight: 700
    lineHeight: 1.25
  headline:
    fontFamily: "Source Sans 3, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif"
    fontSize: "1.375rem"
    fontWeight: 700
    lineHeight: 1.3
  title:
    fontFamily: "Source Sans 3, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 700
    lineHeight: 1.35
  body:
    fontFamily: "Source Sans 3, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.6
  control:
    fontFamily: "Source Sans 3, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 600
    lineHeight: 1.35
  label:
    fontFamily: "Source Sans 3, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 600
    lineHeight: 1.3
  caption:
    fontFamily: "Source Sans 3, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.35
rounded:
  sm: "6px"
  md: "8px"
  lg: "12px"
  pill: "9999px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "20px"
  xl: "32px"
components:
  button-primary:
    backgroundColor: "{colors.school-blue}"
    textColor: "{colors.card-white}"
    rounded: "{rounded.md}"
    padding: "9px 17px"
  button-primary-hover:
    backgroundColor: "{colors.school-blue-deep}"
  button-secondary:
    backgroundColor: "{colors.card-white}"
    textColor: "{colors.slate-ink}"
    rounded: "{rounded.md}"
    padding: "9px 16px"
  pill-filter:
    backgroundColor: "{colors.card-white}"
    textColor: "{colors.slate-body}"
    rounded: "{rounded.md}"
    padding: "6px 14px"
  pill-filter-active:
    backgroundColor: "{colors.slate-ink}"
    textColor: "{colors.card-white}"
    rounded: "{rounded.md}"
    padding: "6px 14px"
---

# Design System: Warta BM3

## Overview

**Creative North Star: "Natural Campus Clarity"**

Warta BM3 dirancang sebagai portal berita dan agenda resmi SMK Bina Mandiri Multimedia yang terasa jujur, natural, dan nyaman diakses sehari-hari baik lewat ponsel siswa maupun layar laptop guru. Sistem ini memanfaatkan struktur interaktif **Flowbite** yang bersih serta kontrol taktil halus tanpa dekorasi berlebihan yang biasa ditemukan pada antarmuka generik buatan AI.

**Key Characteristics:**
- Tipografi humanis **`Source Sans 3`** swahost untuk seluruh judul, navigasi, isi bacaan, dan angka tabular (`tabular-nums`), memberikan proporsi huruf yang hangat dan alami dalam bahasa Indonesia.
- Foto liputan tampil utuh tanpa tertutupi tumpukan lencana mengambang atau lapisan gradasi pekat di atas wajah subjek.
- Optimalisasi mobile-first: bilah navigasi bawah khusus layar seluler, saringan rubrik geser satu baris (`overflow-x: auto`), indikator titik acara pada kalender seluler, dan tampilan kartu responsif pengganti tabel lebar di layar sempit.
- Bebas efek pendaran neon, lompatan kartu berlebih, avatar inisial repetitif, maupun spanduk pemasaran SaaS.

## Colors

Palet menggunakan spektrum Slate terang dan gelap yang bersih dengan aksen biru sekolah yang tenang serta warna status fungsional berasio kontras AA.

### Primary
- **School Blue**: Digunakan secara terukur pada tombol aksi utama, penanda rubrik berita, tanggal aktif pada kalender, serta bilah progres baca.

### Secondary
- **Emerald Verified**: Menandai bagian agenda sekolah terdekat dan status artikel resmi terbit.

### Tertiary
- **Amber Notice**: Digunakan untuk bilah pengumuman/edaran penting di puncak beranda serta antrean naskah kurasi pembina.

### Neutral
- **Slate Canvas & Midnight Canvas**: Latar dasar halaman pada mode terang dan gelap.
- **Card White & Midnight Card**: Permukaan kartu berita, panel kalender, navbar, dan meja redaksi.
- **Slate Ink, Slate Body & Slate Muted**: Hirarki warna teks dengan kontras minimal 4.7:1 untuk metadata dan di atas 12:1 untuk judul.
- **Slate Border**: Garis batas halus `1px` pada seluruh kontainer dan kontrol.

### Named Rules
**The Zero-Glow Rule.** Tombol dan kartu tidak pernah memakai bayangan berwarna berpendar (colored glow shadow); penekanan diperoleh dari kontras warna solid yang bersih.

## Typography

**Display & Body Font:** Source Sans 3 (dengan fallback sistem `-apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif`)

**Character:** `Source Sans 3` memiliki bukaan huruf lebar dan proporsi humanis yang tidak kaku, sehingga nyaman dibaca cepat pada layar ponsel kecil maupun artikel panjang.

### Hierarchy
- **Display** (700, 1.5rem–1.875rem, line-height 1.25): Judul berita utama dan halaman baca artikel.
- **Headline** (700, 1.125rem–1.375rem, line-height 1.3): Kepala seksi beranda, kalender, dan meja redaksi.
- **Title** (700, 1rem–1.125rem, line-height 1.35): Judul kartu daftar berita dan agenda.
- **Body** (400, 0.9375rem–1.0625rem, line-height 1.55–1.78): Teks antarmuka dan kolom baca artikel (`max-width: 68ch`).
- **Label & Control** (600, 0.75rem–0.875rem): Tombol saringan, penanda kategori teks, dan metadata tanggal berfitur `font-variant-numeric: tabular-nums`.

## Layout

Kontainer utama (`portal-container`) dibatasi pada `78rem`. Di desktop, bagian atas halaman depan menampilkan grid 12 kolom (`7` kolom berita utama dengan foto bersih di atas teks + `5` kolom panel hitung mundur agenda terdekat). Di layar seluler (`<768px`), seluruh saringan rubrik menjadi baris geser horizontal tunggal, tabel dasbor berubah menjadi daftar kartu vertikal, kalender menampilkan titik penanda acara yang rapi, dan bilah navigasi tetap hadir di tepi bawah layar.

## Elevation & Depth

Permukaan kartu mengandalkan bingkai `1px` dan bayangan netral sangat tipis (`0 1px 2px rgba(15, 23, 42, 0.04)`), tanpa animasi angkat berlebih.

## Shapes

Kontainer kartu menggunakan sudut natural `12px` (`rounded-xl`), sedangkan tombol, kolom input, ubin hitung mundur, dan tab saringan memakai sudut `8px` (`rounded-lg`).

## Components

### Buttons
- **Shape:** Sudut `8px` (`rounded-lg`) tanpa kapsul ikon dekoratif tambahan.
- **Primary (`uiv-btn-primary`):** Latar School Blue solid dengan teks putih bersih.
- **Secondary (`uiv-btn-secondary`):** Latar Card White dengan bingkai Slate Border tegas.

### Chips
- **Style (`uiv-pill`):** Tombol saringan `8px` tidak terbungkus (`whitespace-nowrap`) untuk geser horizontal mulus di layar ponsel; status aktif memakai latar Slate Ink kontras tinggi.

### Cards / Containers
- **Corner Style:** `12px` (`rounded-xl`) dengan pemisahan jelas antara bingkai foto dan ruang teks di bawahnya.

### Inputs / Fields
- **Style (`fb-input`):** Kolom pencarian dan formulir `8px` bersih tanpa label pintasan pengembang yang tidak relevan bagi warga sekolah.

### Navigation
- **Style:** Sticky Header ringkas di seluruh ukuran layar, dilengkapi **Mobile Bottom Navigation Bar** 4 menu utama (`Beranda`, `Berita`, `Agenda`, `Redaksi`/`Masuk`) khusus perangkat seluler.

## Do's and Don'ts

### Do:
- **Do** tampilkan foto dokumentasi/liputan secara utuh tanpa menumpuk lencana di atas gambar.
- **Do** gunakan `.scroll-strip` untuk baris tombol filter di layar seluler agar halaman tidak memanjang ke bawah.

### Don't:
- **Don't** menambahkan bayangan biru berpendar, avatar inisial warna-warni berulang, atau blok spanduk promosi bergaya landing page SaaS.
- **Don't** menggunakan `transition: all` atau menganimasikan properti tata letak (`width`, `height`, `top`, `left`).

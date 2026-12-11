---
name: Warta BM3
description: Sistem desain surat kabar kampus modern untuk Portal Berita dan Agenda SMK Bina Mandiri Multimedia.
colors:
  vermilion-press: "#b93822"
  vermilion-deep: "#942917"
  vermilion-wash: "#f5e4df"
  academic-forest: "#1f5e43"
  forest-wash: "#dfeee6"
  curation-amber: "#8c5210"
  amber-wash: "#f5ead8"
  newsprint-paper: "#f6f3ec"
  sheet-surface: "#fdfbf7"
  column-well: "#ece7dc"
  carbon-ink: "#161514"
  charcoal-ink: "#433f39"
  caption-stone: "#655f56"
  column-rule: "#d5cec2"
typography:
  display:
    fontFamily: "Literata, Georgia, Cambria, serif"
    fontSize: "2.6rem"
    fontWeight: 700
    lineHeight: 1.16
    letterSpacing: "-0.015em"
  headline:
    fontFamily: "Literata, Georgia, Cambria, serif"
    fontSize: "1.5rem"
    fontWeight: 700
    lineHeight: 1.25
  title:
    fontFamily: "Literata, Georgia, Cambria, serif"
    fontSize: "1.125rem"
    fontWeight: 700
    lineHeight: 1.32
  body:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.55
  label:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 600
    lineHeight: 1.3
    letterSpacing: "0em"
  caption:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.35
  control:
    fontFamily: "Archivo, system-ui, -apple-system, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 600
    lineHeight: 1.4
  mono:
    fontFamily: "JetBrains Mono, ui-monospace, monospace"
    fontSize: "0.875rem"
    fontWeight: 600
    lineHeight: 1.35
rounded:
  xs: "3px"
  sm: "4px"
  md: "6px"
spacing:
  xs: "4px"
  sm: "8px"
  md: "16px"
  lg: "24px"
  xl: "40px"
components:
  button-primary:
    backgroundColor: "{colors.vermilion-press}"
    textColor: "{colors.sheet-surface}"
    rounded: "{rounded.xs}"
    padding: "10px 20px"
  button-primary-hover:
    backgroundColor: "{colors.vermilion-deep}"
  button-ink:
    backgroundColor: "{colors.carbon-ink}"
    textColor: "{colors.newsprint-paper}"
    rounded: "{rounded.xs}"
    padding: "10px 19px"
  button-outline:
    backgroundColor: "{colors.sheet-surface}"
    textColor: "{colors.carbon-ink}"
    rounded: "{rounded.xs}"
    padding: "9px 16px"
  chip-filter:
    backgroundColor: "{colors.sheet-surface}"
    textColor: "{colors.charcoal-ink}"
    rounded: "{rounded.xs}"
    padding: "7px 14px"
  chip-filter-active:
    backgroundColor: "{colors.carbon-ink}"
    textColor: "{colors.newsprint-paper}"
    rounded: "{rounded.xs}"
    padding: "7px 14px"
---

# Design System: Warta BM3

## Overview

**Creative North Star: "The Living Campus Broadsheet"**

Warta BM3 memperlakukan portal informasi SMK Bina Mandiri Multimedia layaknya edisi harian surat kabar kampus modern yang hidup, berwibawa, dan mudah dipindai dalam hitungan detik. Tata letaknya bertumpu pada hirarki tajuk berwibawa, pemisahan garis kolom struktural nyata, serta kepadatan informasi yang tenang—menghadirkan berita utama redaksi siswa berdampingan langsung dengan radar hitung mundur agenda kegiatan sekolah.

Sistem ini secara tegas menolak klise antarmuka generik buatan AI: tidak ada gradasi ungu-biru, tidak ada kartu seragam tiga kolom berisi ikon dekoratif, tidak ada efek kaca buram tanpa fungsi, tidak ada label huruf kapital berjarak lebar di atas judul (eyebrow), dan tidak ada karakter emoji sebagai pengganti sistem ikon garis.

**Key Characteristics:**
- Grid surat kabar asimetris dengan pembatas garis kolom tipis (`1px`) dan garis tajuk tegas (`2px`).
- Kontras tinta cetak pekat di atas kertas hangat yang dilengkapi mode malam ruang cetak (`data-theme="dark"`).
- Tipografi swahost (self-hosted WOFF2) yang memadukan ketajaman serif bacaan `Literata`, kejelasan UI `Archivo`, dan presisi angka tabular `JetBrains Mono`.
- Ilustrasi sampul bergaya etsa garis dan sapuan tinta transparan (pen-and-ink line & translucent wash).

## Colors

Palet berangkat dari material fisik kertas koran hangat dan tinta cetak karbon dengan tiga sinyal fungsional redaksi.

### Primary
- **Vermilion Press**: Digunakan secara terukur untuk tombol aksi utama, penanda berita penting, lencana rubrik sorotan, cincin fokus papan ketik, dan bilah progres baca.

### Secondary
- **Academic Forest**: Menandai status artikel resmi terbit, konfirmasi kehadiran agenda (RSVP), serta pesan umpan balik keberhasilan sistem.

### Tertiary
- **Curation Amber**: Digunakan khusus pada alur meja redaksi untuk naskah siswa yang sedang menunggu kurasi pembina.

### Neutral
- **Newsprint Paper**: Latar dasar seluruh halaman pada mode terang yang meredam silau layar saat membaca lama.
- **Sheet Surface**: Permukaan lembar konten, panel agenda, tabel redaksi, dan kolom masukan formulir.
- **Column Well**: Bidang sekunder teredam untuk bilah utilitas atas, kotak penghitung waktu mundur, dan kepala tabel.
- **Carbon Ink**: Warna teks utama, judul, garis pemisah tajuk `2px`, serta tombol sekunder kontras tinggi.
- **Charcoal Ink**: Warna teks ringkasan teras berita dan paragraf penjelas yang diturunkan dari rona tinta utama (bukan abu-abu dingin).
- **Caption Stone**: Warna keterangan foto, penanggalan, dan metadata penulis dengan rasio kontras tetap memenuhi standar keterbacaan AA.
- **Column Rule**: Garis struktur kolom `1px` dan bingkai kontainer.

### Named Rules
**The Press Signal Rule.** Aksen Vermilion Press dibatasi hanya untuk tindakan primer, status darurat/sorotan, serta indikator interaktif aktif agar mata pembaca langsung tertuju pada informasi paling krusial.
**The Warm Ink Rule.** Seluruh teks sekunder dan garis pemisah wajib mewarisi rona hangat kertas-tinta; abu-abu netral kebiruan dilarang di permukaan terang maupun gelap.

## Typography

**Display Font:** Literata (dengan fallback Georgia, Cambria, serif)
**Body Font:** Archivo (dengan fallback system-ui, sans-serif)
**Label/Mono Font:** JetBrains Mono (khusus angka tabular hitung mundur, cap waktu, dan statistik)

**Character:** Perpaduan `Literata` yang dirancang khusus untuk kenyamanan bacaan panjang digital dengan `Archivo` yang berakar pada tradisi grotesk pers modern menghasilkan kontras tegas antara ruang baca jurnalistik dan instrumen navigasi aplikasi.

### Hierarchy
- **Display** (700, 2.15rem–2.6rem, line-height 1.16): Judul berita utama halaman depan dan tajuk artikel penuh.
- **Headline** (700, 1.5rem–1.875rem, line-height 1.25): Kepala seksi utama seperti Ruang Berita, Kalender Agenda, dan Meja Kurasi.
- **Title** (700, 1.125rem–1.25rem, line-height 1.32): Judul artikel pada daftar arsip dan panel rincian tanggal agenda.
- **Body** (400, 1rem pada UI / 1.08rem skalabel pada badan artikel `Literata`, line-height 1.55–1.78): Teks antarmuka dan kolom baca artikel dengan lebar ideal `65–70ch`.
- **Label** (600, 0.8125rem, letter-spacing 0em, sentence case): Tag rubrik, sasaran pembaca, kepala kolom tabel, dan tombol filter.

### Named Rules
**The Sentence-Case Tag Rule.** Seluruh lencana rubrik, kepala tabel, dan tautan navigasi ditulis dalam huruf kalimat (sentence case) tanpa perenggangan huruf kapital berlebih.
**The Tabular Time Rule.** Penghitung mundur detik-demi-detik, tanggal kalender, dan jumlah kunjungan wajib memakai `JetBrains Mono` dengan `font-variant-numeric: tabular-nums` agar tata letak tidak bergeser saat angka berubah.

## Layout

Kontainer utama (`broadsheet-shell`) dibatasi pada lebar maksimum `82rem` di tengah layar dengan bantalan tepi responsif (`clamp(1rem, 2.5vw, 2.25rem)`), sehingga pada layar lebar `1920px` margin kiri-kanan melebar secara proporsional tanpa merusak lebar baris baca.

Viewport pertama halaman depan memakai grid asimetris `7fr : 1px : 4fr`: tujuh bagian kiri memuat Berita Utama beserta Edaran Resmi Disematkan, dipisahkan garis vertikal `1px` dari empat bagian kanan yang memuat Radar Hitung Mundur Agenda Terdekat. Pada perangkat tablet dan ponsel, grid melipat rapi menjadi satu kolom berurutan tanpa pemotongan horizontal (`overflow-x: clip` pada `html` dan `body`).

## Elevation & Depth

Sistem ini mengutamakan struktur bidang datar berbatas garis cetak (`1px` dan `2px`) ketimbang tumpukan bayangan mengambang. Kedalaman disampaikan melalui perbedaan rona kertas (`Newsprint Paper`, `Sheet Surface`, `Column Well`) dan ketebalan garis bingkai.

### Shadow Vocabulary
- **Press Lift** (`box-shadow: 0 8px 24px -6px rgba(22, 21, 20, 0.08)`): Muncul secara halus hanya ketika tombol aksi utama disentuh kursor (`:hover`).

### Named Rules
**The Flat-At-Rest Rule.** Seluruh panel berita, kotak agenda, dan tabel dasbor tampil rata dengan bingkai `1px` saat diam; bayangan hanya hadir sebagai respons interaksi tombol.

## Shapes

Sudut komponen menggunakan lengkung mikro presisi cetak (`3px` untuk tombol, lencana, dan kotak masukan; `4px` untuk bingkai gambar dan panel lembar konten). Pembatas satu sisi pada kotak melengkung (seperti garis tebal hanya di sisi kiri) dilarang; penekanan kotak kurasi menggunakan bingkai utuh di keempat sisi.

## Components

### Buttons
- **Shape:** Sudut tegas beradius mikro (`3px`) dengan bingkai `1px` penuh.
- **Primary:** Latar Vermilion Press dengan teks terang dan bantalan `10px 20px`.
- **Hover / Focus:** Saat disentuh bergeser naik `-1px` dengan rona Vermilion Deep; saat difokuskan papan ketik langsung menampilkan cincin fokus `2px` Vermilion Press dengan jarak `2px` tanpa jeda transisi.
- **Secondary / Ghost:** Varian `button-ink` menggunakan latar Carbon Ink pekat untuk aksi ekspor kalender; varian `button-outline` memakai latar Sheet Surface dengan bingkai Column Rule yang berubah menjadi Carbon Ink saat disentuh.

### Chips
- **Style:** Latar Sheet Surface dengan teks Charcoal Ink dan bingkai `1px` Column Rule (`3px` radius).
- **State:** Status terpilih (`is-active` / `aria-pressed="true"`) membalik warna menjadi latar Carbon Ink penuh dengan teks Newsprint Paper untuk kejelasan status saringan instan.

### Cards / Containers
- **Corner Style:** Radius `4px` tanpa kartu bersarang di dalam kartu lain.
- **Background:** Sheet Surface di atas latar halaman Newsprint Paper.
- **Shadow Strategy:** Tanpa bayangan saat diam (mengacu pada The Flat-At-Rest Rule).
- **Border:** `1px solid` Column Rule untuk kontainer standar, atau `1px/2px solid` Carbon Ink untuk panel sorotan hitung mundur dan tajuk seksi.
- **Internal Padding:** `16px` hingga `24px` sesuai kepadatan peran layar.

### Inputs / Fields
- **Style:** Latar Sheet Surface dengan bingkai `1px` Column Rule, radius `3px`, dan bantalan `10px 14px`.
- **Focus:** Bingkai dan cincin fokus `2px` Vermilion Press muncul seketika.

### Navigation
- **Style:** Masthead dua tingkat—bilah utilitas tanggal edisi dan pengubah tema di atas, diikuti baris identitas Warta BM3 serta tautan halaman dalam huruf kalimat `Archivo` `14px` yang menyorot halaman aktif menggunakan blok Carbon Ink penuh, dilengkapi laci menu responsif pada layar seluler.

### Live Agenda Countdown Radar
Panel khas Warta BM3 yang menampilkan empat kotak angka tabular (`Hari`, `Jam`, `Menit`, `Detik`) di atas latar Column Well bersama lokasi pelaksanaan dan dua tombol ekspor langsung (`Simpan ke Google Calendar` dan `Unduh .ics`).

## Do's and Don'ts

### Do:
- **Do** gunakan variabel token `:root` (`--color-*`, `--font-*`) untuk seluruh warna dan jenis huruf di setiap komponen.
- **Do** batasi panjang baris bacaan artikel penuh menggunakan `max-width: 68ch` dengan kontrol skala ukuran teks (`A-`, `Normal`, `A+`).
- **Do** gunakan hanya properti `transform`, `opacity`, dan warna eksplisit pada transisi interaktif disertai dukungan `prefers-reduced-motion: reduce`.

### Don't:
- **Don't** menggunakan `transition: all` atau menganimasikan `width`, `height`, `top`, maupun `left` (bilah progres baca wajib memakai `transform: scaleX()`).
- **Don't** menambahkan label huruf kapital berjarak lebar (eyebrow/kicker), tanda titik tengah pemisah metadata, panah menempel pada teks tautan, atau emoji sebagai ikon.
- **Don't** menumpuk kartu di dalam kartu atau menerapkan gradasi warna dekoratif pada latar maupun teks.

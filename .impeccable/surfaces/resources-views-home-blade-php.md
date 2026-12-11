---
version: 1
slug: "resources-views-home-blade-php"
primary_target: "resources/views/home.blade.php"
related_targets: ["resources/views/posts/show.blade.php","resources/views/agendas/index.blade.php","resources/views/dashboard/index.blade.php"]
---

# Surface Brief: Warta BM3 — Flowbite & Uiverse Modern Campus Portal Redesign

- **Scope & Mode**: Redesign penuh seluruh antarmuka publik dan dasbor redaksi Warta BM3 atas permintaan langsung pengguna ("ambil desain di uiverse ama flowbite aja"), menggantikan total tampilan kertas koran krem lama dengan komponen struktural **Flowbite** dan mikro-interaksi **Uiverse**.
- **Audience & Job**: Siswa, guru, pengurus OSIS, wali murid, dan dewan juri lomba PPLG SMK Bina Mandiri Multimedia menjelajahi berita utama, edaran resmi, dan kalender agenda interaktif dengan antarmuka web modern yang tajam, responsif, dan interaktif.

## Direction contract

THESIS: Portal berita dan agenda sekolah dibangun dengan blok struktural Flowbite modern (Sticky Navbar ber-dropdown, Bento Hero Overlay Card, Vertical Agenda Timeline, Blog Card Grid 3 kolom, dan Data Table Dasbor) yang diperkaya komponen mikro-interaksi khas Uiverse (sakelar tema matahari/bulan geser, tombol kapsul ikon meluncur, bilah pencarian `Ctrl+K`, ubin hitung mundur digital, serta kartu angkat-sorot).

OWN-WORLD: Kanvas bersih `slate-50` (`#F8FAFC`) dan kartu putih tajam (`#FFFFFF`) berbingkai `slate-200` (`#E2E8F0`) dengan mode gelap penuh `slate-950`/`gray-900` (`#0B1120` / `#111827`), aksen utama Flowbite Royal Blue (`#2563EB` / `#1D4ED8`), Emerald (`#059669`) untuk agenda & status terverifikasi, serta Amber (`#D97706`) untuk kurasi redaksi; seluruh tipografi memakai sans modern `Archivo` dan angka tabular `JetBrains Mono` dengan sudut kartu `12px–16px` (`rounded-xl` / `rounded-2xl`).

STORY: Pengunjung disambut navbar Flowbite lengket dan banner edaran penting, langsung melihat Bento Hero foto liputan penuh berdampingan dengan widget hitung mundur digital & timeline agenda terdekat, lalu menyaring kartu berita 3 kolom secara live atau mengekspor jadwal ke Google Calendar / `.ics`.

FIRST VIEWPORT: Flowbite Sticky Navbar di puncak (logo BM3, menu pill, dropdown Lensa Pembaca, sakelar tema Uiverse, tombol akun), diikuti banner edaran penting yang dapat ditutup dan Bento Grid 12 kolom: kolom 1–7 memuat Hero Overlay Story Card berfoto penuh dengan tombol Uiverse "Baca Liputan Utama", sementara kolom 8–12 memuat Flowbite Agenda Radar Card berisi ubin hitung mundur digital 4 kotak, aksi ekspor kalender, dan timeline jadwal berikutnya.

FORM: `seed: none (pinned)` — "ambil desain di uiverse ama flowbiteaja"

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance

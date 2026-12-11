---
version: 1
slug: "resources-views-home-blade-php"
primary_target: "resources/views/home.blade.php"
related_targets: ["resources/views/posts/show.blade.php","resources/views/agendas/index.blade.php","resources/views/dashboard/index.blade.php"]
---

# Surface Brief: Warta BM3 Front Page & Editorial Portal

- **Scope & Mode**: Portal publik berita & agenda sekolah (`Read` untuk halaman beranda/artikel redaksi, `Operate` untuk kalender agenda interaktif & dashboard meja redaksi multi-peran).
- **Audience & Job**: Siswa, guru, pengurus OSIS, dan orang tua SMK Bina Mandiri Multimedia memeriksa berita utama, buletin resmi, serta agenda kegiatan terdekat tanpa tertimbun chat grup.

## Direction contract

THESIS: Halaman depan berfungsi sebagai edisi harian surat kabar kampus hidup yang memadukan liputan utama redaksi siswa dan radar hitung mundur agenda sekolah terdekat dalam satu tatapan asimetris, menolak tata letak kartu seragam tiga kolom bergaya template SaaS.

OWN-WORLD: Kertas koran hangat (`#F6F3EC`) dan lembaran baca terang (`#FDFBF7`) dengan tinta cetak pekat (`#161514`), garis kolom struktural 1px (`#D5CEC2`) serta garis tajuk 2px, dipadukan aksen merah bata redaksi (`#B93822`) dan hijau terverifikasi (`#1F5E43`); tipografi `Literata` untuk tajuk/bacaan, `Archivo` untuk navigasi dan kontrol UI, serta `JetBrains Mono` khusus angka tabular hitung mundur dan penanggalan, dilengkapi mode malam ruang cetak (`#131210`).

STORY: Pengunjung langsung mengenali edisi hari ini, menangkap berita utama sekolah atau pengumuman penting yang disematkan, melihat hitung mundur acara sekolah berikutnya, lalu menyaring berita per kategori/audiens atau menyimpan agenda ke Google Calendar / `.ics`.

FIRST VIEWPORT: Masthead surat kabar di puncak dengan edisi tanggal, pemilih lensa audiens (Semua, Siswa, Guru, Wali Murid), dan tombol mode terang/gelap; di bawahnya grid 12 kolom asimetris berbatas garis vertikal nyata: kolom 1–8 memuat Berita Utama (foto liputan proporsional, judul `Literata` tegas, ringkasan satu kalimat, penulis/estimasi waktu baca, dan tombol baca liputan), sedangkan kolom 9–12 memuat Panel Radar Agenda Terdekat dengan hitung mundur langsung dan 3 jadwal berikutnya beserta aksi ekspor kalender.

FORM: `seed: none (pinned)` — "Editorial Surat Kabar Modern (Tajam, tipografi koran/majalah kampus kayak The Verge / Bloomberg / Monocle, warna kertas hangat + aksen merah-bata/terracotta & tinta hitam, zero AI-slop)"

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance

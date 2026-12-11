# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Laravel (PHP 8.x, Blade, Tailwind CSS, Vite) dengan database MySQL di XAMPP untuk eksekusi lokal serta dukungan deployment live di Vercel dan repositori GitHub.

## Users

- **Siswa SMK Bina Mandiri Multimedia (BM3)** (khususnya kelas 10, 11, dan 12 jurusan PPLG, DKV, TJKT, dan BCF): mencari pengumuman akademik resmi, jadwal ujian praktik/lomba/classmeet, menyimpan agenda ke kalender ponsel, membaca liputan prestasi teman sekolah, serta memberi komentar atau konfirmasi kehadiran (RSVP).
- **Pengurus OSIS & Ekstrakurikuler Jurnalistik (Redaktur Siswa)**: menulis draf liputan kegiatan sekolah, mengunggah foto dokumentasi, memantau status kurasi dari pembina, memperbaiki revisi, dan mengusulkan agenda kegiatan.
- **Admin Sekolah / Pembina OSIS & Humas**: meninjau draf artikel siswa di meja redaksi (setujui, minta revisi dengan catatan, atau terbitkan), menyematkan pengumuman penting (pinned bulletin), serta mengelola jadwal agenda resmi sekolah dan akun pengguna.
- **Guru, Orang Tua / Wali Murid, dan Tamu / Juri Lomba**: memantau kalender akademik serta berita resmi sekolah tanpa harus bergantung pada pesan berantai grup WhatsApp yang mudah tenggelam.

## Product Purpose

**Warta BM3** adalah portal berita, buletin resmi, dan agenda terpadu satu pintu untuk SMK Bina Mandiri Multimedia. Produk ini menggantikan penyebaran informasi sekolah yang tercecer di puluhan grup WhatsApp dan unggahan media sosial sementara dengan ruang redaksi terverifikasi dan kalender kegiatan yang dapat langsung disimpan ke perangkat warga sekolah.

## Positioning

Menggabungkan alur kerja redaksi jurnalisme siswa berjenjang (Pengajuan Draf OSIS/Jurnalistik hingga Kurasi & Catatan Revisi Pembina) dengan kalender agenda sekolah interaktif berfitur hitung mundur langsung, ekspor iCalendar (`.ics`) / Google Calendar satu klik, serta penyaringan audiens (Siswa, Guru, Wali Murid) tanpa muat ulang halaman.

## Operating Context

Digunakan di lingkungan SMK Bina Mandiri Multimedia: diakses siswa lewat ponsel di sela jam istirahat atau laboratorium komputer (Lab PPLG/Multimedia), dikelola pengurus OSIS dan pembina melalui peramban laptop, serta didemonstrasikan secara lokal menggunakan XAMPP (Apache & MySQL) di hadapan juri lomba Web Development Kelas 11 & 12 PPLG pada 21 Desember 2026.

## Capabilities and Constraints

- Wajib menggunakan framework **Laravel** sesuai ketentuan Modul A Lomba Web Development SMK Bina Mandiri Multimedia.
- Wajib berjalan lancar secara lokal menggunakan **XAMPP (MySQL)** lengkap dengan akun uji multi-peran dan data uji realistis.
- Mendukung **Multi-Role Dashboard** (`admin` / Pembina, `editor` / Pengurus OSIS & Jurnalistik, `student` / Siswa & Warga Sekolah).
- Mendukung **Kalender Agenda Interaktif** dengan hitung mundur waktu nyata (countdown), detail lokasi/penyelenggara, RSVP kehadiran, tautan Google Calendar, dan unduhan berkas `.ics`.
- Mendukung **Pencarian & Penyaringan Kategori/Audiens Instan** tanpa reload halaman penuh.
- Mendukung **Mode Baca Nyaman** dengan estimasi waktu baca otomatis dari jumlah kata, pengatur ukuran teks, indikator progres baca, dan mode terang/gelap.
- Menyertakan berkas pendukung lomba berupa ERD database, Flowchart alur publikasi berita, daftar akun uji, serta panduan menjalankan proyek di XAMPP.

## Brand Commitments

- Identitas resmi konteks sekolah: **Warta BM3 — Portal Berita & Agenda SMK Bina Mandiri Multimedia**.
- Gaya visual mengadopsi surat kabar/majalah kampus modern yang tajam, berwibawa, dan bebas dari klise tampilan generik buatan AI (tanpa gradasi ungu-biru, tanpa susunan kartu generik seragam, tanpa ikon emoji).

## Evidence on Hand

- Dokumen ketentuan lomba Modul A Web Development Kelas 11 & 12 PPLG SMK Bina Mandiri Multimedia (presentasi 21 Desember 2026).
- Seluruh artikel berita, pengumuman, dan agenda awal pada seeder merupakan data uji demonstrasi lomba yang realistis untuk konteks SMK Bina Mandiri Multimedia (dilabeli sebagai data uji/simulasi redaksi sekolah; tidak mengklaim metrik komersial, sponsor palsu, atau kutipan tokoh nyata tanpa izin).

## Product Principles

1. **Kejelasan Informasi di Atas Dekorasi**: Pengumuman darurat, tenggat agenda terdekat, dan berita utama harus langsung terbaca dalam hitungan detik sejak halaman dibuka.
2. **Redaksi Siswa yang Terbimbing**: Alur tulis-tinjau-terbit memberi ruang belajar jurnalistik bagi siswa sekaligus menjaga akurasi informasi resmi sekolah lewat meja kurasi pembina.
3. **Jadwal yang Bisa Ditindaklanjuti**: Setiap agenda sekolah bukan sekadar poster teks, melainkan objek jadwal nyata dengan hitung mundur, status waktu, lokasi ruang, dan ekspor kalender langsung.
4. **Kenyamanan Membaca Lintas Perangkat**: Tipografi dan kontras dirancang ramah dibaca lama baik di layar proyektor ruang presentasi, laptop lab, maupun ponsel siswa.

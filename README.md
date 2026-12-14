# Warta BM3 — Portal Berita & Agenda SMK Bina Mandiri Multimedia

Aplikasi **Modul A — Portal Berita dan Agenda Sekolah** berbasis **Laravel 13**, dirancang untuk Lomba Web Development Kelas 11 & 12 PPLG SMK Bina Mandiri Multimedia.

- **Live Demo (Vercel):** https://warta-bm3-portal.vercel.app
- **Repositori Kode Sumber (GitHub):** https://github.com/ikram-daffa/warta-bm3-portal-sekolah

## Fitur Utama

- **Edisi Harian Surat Kabar Kampus & Buletin Resmi:** Menampilkan berita utama, sematan edaran penting, serta radar hitung mundur agenda sekolah terdekat dalam satu tampilan terstruktur.
- **Filter Rubrik, Lensa Audiens & Pencarian Instan Tanpa Reload:** Menyaring berita berdasarkan kategori (*Pengumuman Akademik, Prestasi & Kompetisi, Kegiatan OSIS, Karya Jurusan, Dunia Industri*) dan sasaran pembaca (*Semua Warga, Siswa, Guru, Orang Tua/Wali*) menggunakan Laravel Blade Fragments.
- **Meja Redaksi Multi-Peran Berjenjang:**
  - **Admin / Pembina:** Mengkurasi draf siswa (setujui terbit atau minta revisi dengan catatan), menyematkan edaran penting, serta mengelola kalender agenda dan rubrik.
  - **Redaktur OSIS & Jurnalistik:** Menulis naskah berita melalui editor teks kaya, memilih ilustrasi sampul atau mengunggah foto dokumentasi, dan memantau riwayat revisi (`post_revisions`).
  - **Siswa & Warga Sekolah:** Menyimpan daftar bacaan (*Bookmark*), mengirim tanggapan diskusi pada berita, serta melakukan konfirmasi kehadiran (*RSVP*) pada agenda.
- **Kalender Agenda Interaktif + Ekspor Kalender:** Grid kalender bulanan interaktif dengan panel inspeksi tanggal, *live countdown timer*, tautan **Simpan ke Google Calendar**, dan unduhan berkas **iCalendar (`.ics`)**.
- **Mode Baca Nyaman:** Estimasi waktu baca otomatis dari jumlah kata, bilah progres baca, pengatur ukuran huruf (`A-`, `Normal`, `A+`), bagikan ringkasan ke WhatsApp, serta tema Kertas Terang & Malam Gelap dengan tipografi lokal mandiri (*offline-ready*).

---

## Cara Paling Mudah Menjalankan dengan XAMPP (Windows)

### Cara Instan (1 Klik)
1. Pastikan **XAMPP** terpasang di `C:\xampp`.
2. Klik dua kali berkas **`JALANKAN_XAMPP.bat`** di folder proyek ini.
3. Skrip otomatis menyalakan MySQL XAMPP, memastikan database `db_portal_bm3` tersedia, menjalankan server Laravel, dan membuka `http://127.0.0.1:8000` di peramban.

### Cara Manual Langkah demi Langkah (Untuk Demonstrasi / Instalasi Baru)
1. Buka **XAMPP Control Panel**, lalu klik tombol **Start** pada modul **Apache** dan **MySQL**.
2. Buka `http://localhost/phpmyadmin` di browser, buat database baru bernama **`db_portal_bm3`**, lalu pilih salah satu:
   - **Opsi Impor SQL Langsung:** Masuk ke tab **Import** di phpMyAdmin dan pilih berkas **`database/db_portal_bm3.sql`** (sudah terisi struktur 8 tabel + data berita & agenda uji).
   - **Opsi Migrasi Laravel:** Jalankan `migrate:fresh --seed` melalui terminal seperti di bawah.
3. Buka terminal (PowerShell / CMD) di folder proyek ini, lalu jalankan:
   ```powershell
   copy .env.example .env
   C:\xampp\php\php.exe artisan key:generate
   C:\xampp\php\php.exe artisan migrate:fresh --seed
   C:\xampp\php\php.exe artisan storage:link
   npm install
   npm run build
   C:\xampp\php\php.exe artisan serve
   ```
4. Buka **`http://127.0.0.1:8000`** di browser.
   *(Opsional: Jika ingin membuka lewat Apache `http://localhost/warta-bm3/public`, jalankan `PASANG_KE_HTDOCS_XAMPP.bat` satu kali).*

---

## Akun Uji Demonstrasi

Kata sandi untuk seluruh akun uji: **`password123`** (tersedia tombol isi-otomatis di halaman `/masuk`).
Pendaftaran mandiri (`/daftar`) khusus membuat akun **Siswa**, sedangkan akun **Guru, Pembina, Redaktur OSIS, atau jabatan lainnya** dibuat langsung oleh **Admin** melalui menu **Meja Redaksi**.

- **Admin / Pembina Redaksi:** `pembina@bm3.sch.id`
- **Guru Produktif & Kepala Lab PPLG:** `guru.pplg@bm3.sch.id`
- **Redaktur OSIS (XII PPLG 1):** `redaksi.osis@bm3.sch.id`
- **Redaktur Ekskul Multimedia (XI DKV 2):** `jurnalistik@bm3.sch.id`
- **Siswa / Murid (XI PPLG 2):** `siswa.pplg@bm3.sch.id`

---

## Berkas Desain & Diagram Lomba (Sesuai Ketentuan Poin f & i)

Berkas desain, diagram, dan panduan lokal disimpan rapi sebagai dokumen repositori pendukung demonstrasi (tidak dicampur ke dalam menu navigasi publik portal sekolah):

- **ERD Database 8 Tabel, Flowchart Alur Redaksi, & Panduan Tanya Jawab Juri:** Lihat [DOKUMEN_PENDUKUNG_LOMBA.md](./DOKUMEN_PENDUKUNG_LOMBA.md)
- **Dump Database MySQL XAMPP Siap Impor:** [database/db_portal_bm3.sql](./database/db_portal_bm3.sql)
- **Konteks Produk:** Lihat [PRODUCT.md](./PRODUCT.md)
- **Dokumentasi Sistem Desain:** Lihat [DESIGN.md](./DESIGN.md)

## Menjalankan Pengujian Otomatis (PHPUnit)

```powershell
C:\xampp\php\php.exe artisan test --compact
```

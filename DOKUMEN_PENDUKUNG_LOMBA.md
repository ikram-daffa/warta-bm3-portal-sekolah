# Berkas Pendukung Lomba — Modul A (Warta BM3)

Dokumen ini disusun untuk memenuhi ketentuan **Poin 6.f, 6.i, dan 6.k** Lomba Web Development Kelas 11 & 12 PPLG SMK Bina Mandiri Multimedia (Presentasi & Demonstrasi: **21 Desember 2026**).

---

## 1. Rumusan Masalah & Konsep Solusi

### Masalah Nyata di Lingkungan Sekolah
1. **Informasi Penting Tenggelam di Grup Pesan Instan:** Pengumuman ujian praktik, edaran pembagian rapor orang tua, hingga info lomba sering tertumpuk ratusan pesan di grup WhatsApp kelas atau hilang dalam 24 jam di cerita media sosial.
2. **Publikasi Jurnalisme Siswa Belum Terstruktur:** Pengurus OSIS dan ekstrakurikuler kesulitan mempublikasikan liputan kegiatan secara cepat namun tetap terverifikasi oleh pembina sekolah.
3. **Jadwal Acara Mudah Terlewat:** Warga sekolah sering lupa tanggal dan lokasi acara karena jadwal hanya dibagikan berupa gambar poster tanpa pengingat kalender perangkat.

### Solusi Warta BM3
- **Portal Informasi Satu Pintu Berbasis Lensa Audiens:** Memisahkan dan menyaring informasi secara instan tanpa reload halaman berdasarkan rubrik serta sasaran pembaca (*Semua Warga, Siswa, Guru & Staf, Orang Tua/Wali*).
- **Meja Redaksi Berjenjang (Multi-Role Editorial Workflow):** Redaktur OSIS/Jurnalistik menulis draf melalui editor teks kaya, Pembina/Admin meninjau di Meja Kurasi (menyetujui terbit atau mengembalikan dengan catatan revisi terstruktur), disertai pencatatan jejak audit (`post_revisions`).
- **Kalender Agenda Interaktif + Ekspor Kalender Perangkat:** Dilengkapi hitung mundur waktu nyata (*live countdown*), inspeksi acara per tanggal, konfirmasi kehadiran (*RSVP*), tombol **Simpan ke Google Calendar**, serta unduhan berkas standar **iCalendar (`.ics`)**.
- **Mode Baca Nyaman:** Menghitung estimasi waktu baca otomatis dari jumlah kata, bilah progres baca di puncak layar, pengatur skala huruf (`A-`, `Normal`, `A+`), simpan daftar bacaan (*Bookmark*), dan tema terang/malam.

---

## 2. Daftar Akun Uji Demonstrasi (Data Uji Seeder)

Seluruh akun uji dibuat otomatis saat menjalankan `php artisan migrate:fresh --seed`.  
Kata sandi seragam untuk seluruh akun uji: **`password123`** (tersedia pula tombol isi-otomatis 1 klik di halaman `/masuk`).

| Peran (`role`) | Nama Pengguna | Surel Login | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin / Pembina** (`admin`) | Hendra Wijaya, S.Kom. | `pembina@bm3.sch.id` | Meja kurasi naskah siswa, terbitkan berita langsung, buat akun Guru/jabatan sekolah, kelola agenda & rubrik. |
| **Guru & Staf** (`teacher`) | Budi Santoso, M.Kom. | `guru.pplg@bm3.sch.id` | Akun khusus yang dibuat Admin; menerbitkan edaran akademik/jurusan dan jadwal agenda kegiatan. |
| **Redaktur OSIS** (`editor`) | Nadia Putri Pratama | `redaksi.osis@bm3.sch.id` | Tulis draf berita dengan editor kaya, ajukan ke pembina, perbaiki revisi, usulkan agenda kegiatan. |
| **Redaktur Ekskul** (`editor`) | Rafi Akbar Ramadhan | `jurnalistik@bm3.sch.id` | Tulis liputan kegiatan ekskul/jurusan, pantau catatan revisi pembina pada dasbor redaktur. |
| **Siswa / Murid** (`student`) | Dimas Arya Saputra | `siswa.pplg@bm3.sch.id` | Pendaftaran mandiri (`/daftar`), simpan bacaan (*bookmark*), komentar diskusi, dan *RSVP* agenda. |

---

## 3. Entity Relationship Diagram (ERD Basis Data)

Basis data MySQL (`db_portal_bm3`) terdiri atas **8 tabel aplikasi inti** yang ternormalisasi dengan relasi kunci asing (*foreign key*) berintegritas referensial:

```mermaid
erDiagram
    USERS ||--o{ POSTS : "menulis (author_id)"
    USERS ||--o{ POSTS : "mengkurasi (reviewer_id)"
    USERS ||--o{ POST_REVISIONS : "mencatat_aksi (actor_id)"
    USERS ||--o{ AGENDAS : "membuat (creator_id)"
    USERS ||--o{ AGENDA_RSVPS : "konfirmasi_hadir"
    USERS ||--o{ COMMENTS : "menanggapi"
    USERS ||--o{ BOOKMARKS : "menyimpan_bacaan"

    CATEGORIES ||--o{ POSTS : "mengelompokkan"

    POSTS ||--o{ POST_REVISIONS : "memiliki_riwayat"
    POSTS ||--o{ COMMENTS : "memiliki_diskusi"
    POSTS ||--o{ BOOKMARKS : "ditandai_oleh"

    AGENDAS ||--o{ AGENDA_RSVPS : "dihadiri_oleh"

    USERS {
        bigint id PK
        string name
        string email UK
        string role "admin | teacher | editor | student"
        string unit
        text bio
        string password
        timestamps created_at_updated_at
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        string description
        string accent_tone
        smallint sort_order
    }

    POSTS {
        bigint id PK
        bigint category_id FK
        bigint author_id FK
        bigint reviewer_id FK
        string title
        string slug UK
        text excerpt
        longtext body
        string cover_image
        string cover_caption
        string status "draft | pending_review | needs_revision | published"
        string target_audience "all | students | teachers | parents"
        boolean is_featured
        boolean is_pinned
        boolean is_urgent
        text revision_note
        smallint reading_time_minutes
        uint views_count
        timestamp submitted_at
        timestamp published_at
    }

    POST_REVISIONS {
        bigint id PK
        bigint post_id FK
        bigint actor_id FK
        string from_status
        string to_status
        text note
        timestamps created_at_updated_at
    }

    AGENDAS {
        bigint id PK
        bigint creator_id FK
        string title
        string slug UK
        string category "akademik | lomba | osis | industri | acara_sekolah"
        string target_audience
        string department_scope
        text description
        string location
        string organizer
        datetime starts_at
        datetime ends_at
        boolean is_all_day
        boolean is_featured
        string status "published | pending_review | cancelled"
    }

    AGENDA_RSVPS {
        bigint id PK
        bigint agenda_id FK
        bigint user_id FK
        string attendance_status "going | interested"
        string note
    }

    COMMENTS {
        bigint id PK
        bigint post_id FK
        bigint user_id FK
        text body
        boolean is_approved
    }

    BOOKMARKS {
        bigint id PK
        bigint user_id FK
        bigint post_id FK
    }
```

---

## 4. Flowchart Alur Publikasi Berita & Kalender Agenda

### A. Flowchart Alur Meja Redaksi Berjenjang

```mermaid
flowchart TD
    A["Mulai: Redaktur OSIS / Pembina Masuk ke /redaksi"] --> B["Tulis Naskah Berita & Pilih Rubrik / Sampul"]
    B --> C{"Peran Pengguna?"}

    C -- "Redaktur OSIS / Ekskul (editor)" --> D{"Pilih Aksi Simpan"}
    D -- "Simpan Draf" --> E["Status: draft (Tersimpan Pribadi)"]
    D -- "Kirim ke Pembina" --> F["Status: pending_review + Catat ke post_revisions"]

    C -- "Admin / Pembina (admin)" --> G["Terbitkan Langsung"]
    G --> H["Status: published + Hitung Waktu Baca Otomatis"]

    F --> I["Muncul di Antrean Meja Kurasi Pembina"]
    I --> J{"Keputusan Kurasi Pembina?"}
    J -- "Kembalikan untuk Revisi" --> K["Isi Catatan Revisi -> Status: needs_revision"]
    K --> L["Tampil Peringatan Revisi di Dasbor Redaktur Siswa"]
    L --> B

    J -- "Setujui & Terbitkan" --> H
    H --> M["Tayang di Halaman Depan & Pencarian Live Warga Sekolah"]
```

### B. Flowchart Interaksi Pembaca & Ekspor Agenda

```mermaid
flowchart LR
    P["Pengunjung Membuka Warta BM3"] --> Q{"Pilih Kebutuhan"}
    Q -- "Cari / Saring Berita" --> R["Filter Rubrik, Lensa Pembaca, atau Kata Kunci"]
    R --> S["Fetch Header X-Fragment-Request -> Laravel Render Fragmen Tanpa Reload"]
    S --> T["Baca Artikel: Estimasi Menit Baca, Skala Huruf A+/A-, Mode Malam"]

    Q -- "Cek Jadwal Kegiatan" --> U["Klik Tanggal pada Kalender Bulanan Interaktif"]
    U --> V["Tampil Rincian Acara + Hitung Mundur Detik Nyata"]
    V --> W["Simpan ke Google Calendar / Unduh Berkas .ics / Konfirmasi RSVP"]
```

---

## 5. Panduan Tanya Jawab Juri (Poin 6.k — Pemahaman Kode Program)

Berikut ringkasan lokasi berkas penting apabila dewan juri menanyakan cara kerja fitur tertentu:

1. **Di mana perhitungan otomatis "Estimasi Waktu Baca" dilakukan?**
   - Berada di `app/Models/Post.php` pada method `calculateReadingTime()` yang dipanggil otomatis oleh lifecycle hook `booted() -> static::saving(...)`. Sistem menghapus tag HTML (`strip_tags`), menghitung jumlah kata bersih, lalu membaginya dengan kecepatan baca rata-rata `190 kata/menit`.
2. **Bagaimana pencarian dan filter kategori bisa berjalan tanpa me-reload seluruh halaman (tanpa berat memakai framework SPA penuh)?**
   - Menggunakan fitur resmi **Blade Fragment** di Laravel (`$view->fragment('news-stream')` pada `app/Http/Controllers/HomeController.php` dan `@fragment('news-stream')` di `resources/views/home.blade.php`). Saat JavaScript (`resources/js/app.js`) mengirim header `X-Fragment-Request: 1`, server hanya mengirimkan potongan HTML daftar berita terbaru.
3. **Bagaimana keamanan hak akses antara Siswa, Redaktur OSIS, dan Admin/Pembina dijaga?**
   - Dikelola di `app/Policies/PostPolicy.php` dan Form Request (`StorePostRequest`, `ReviewPostRequest`). Sebagai contoh, method `review()` pada `PostPolicy` hanya mengizinkan `$user->isAdmin()`, sehingga jika akun Siswa atau Redaktur mencoba mengakses endpoint `/redaksi/artikel/{post}/kurasi`, Laravel otomatis menolak dengan status `403 Forbidden`.
4. **Bagaimana fitur tombol "Unduh .ics" dan "Simpan ke Google Calendar" dibuat?**
   - Berada di `app/Models/Agenda.php` pada method `toIcsContent()` (menyusun format kalender standar RFC 5545 `BEGIN:VCALENDAR` ... `BEGIN:VEVENT`) yang dikirimkan oleh `AgendaController@downloadIcs` dengan header `Content-Type: text/calendar`, serta `googleCalendarUrl()` yang membangun parameter query `calendar.google.com/calendar/render`.

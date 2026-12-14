<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\AgendaRsvp;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\PostRevision;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic SMK Bina Mandiri Multimedia data.
     */
    public function run(): void
    {
        $password = Hash::make('password123');

        $pembina = User::query()->updateOrCreate(
            ['email' => 'pembina@bm3.sch.id'],
            [
                'name' => 'Hendra Wijaya, S.Kom.',
                'role' => User::ROLE_ADMIN,
                'unit' => 'Wakasek Humas & Pembina Redaksi BM3',
                'bio' => 'Penanggung jawab kurasi buletin resmi, publikasi berita sekolah, dan sinkronisasi kalender akademik SMK Bina Mandiri Multimedia.',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'guru.pplg@bm3.sch.id'],
            [
                'name' => 'Budi Santoso, M.Kom.',
                'role' => User::ROLE_TEACHER,
                'unit' => 'Guru Produktif & Kepala Lab PPLG',
                'bio' => 'Guru pengampu rekayasa perangkat lunak yang menyampaikan edaran praktikum dan jadwal kegiatan laboratorium.',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        $osisEditor = User::query()->updateOrCreate(
            ['email' => 'redaksi.osis@bm3.sch.id'],
            [
                'name' => 'Nadia Putri Pratama',
                'role' => User::ROLE_EDITOR,
                'unit' => 'Divisi Jurnalistik OSIS — XII PPLG 1',
                'bio' => 'Redaktur siswa yang meliput agenda kompetisi teknologi, kegiatan OSIS, serta inovasi laboratorium PPLG.',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        $dkvEditor = User::query()->updateOrCreate(
            ['email' => 'jurnalistik@bm3.sch.id'],
            [
                'name' => 'Rafi Akbar Ramadhan',
                'role' => User::ROLE_EDITOR,
                'unit' => 'Ekskul BM3 Creative Press — XI DKV 2',
                'bio' => 'Jurnalis visual dan dokumentasi pameran karya siswa lintas jurusan multimedia.',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        $student = User::query()->updateOrCreate(
            ['email' => 'siswa.pplg@bm3.sch.id'],
            [
                'name' => 'Dimas Arya Saputra',
                'role' => User::ROLE_STUDENT,
                'unit' => 'Siswa Kelas XI PPLG 2',
                'bio' => 'Peserta kelas pengembangan perangkat lunak yang aktif mengikuti kompetisi web development sekolah.',
                'password' => $password,
                'email_verified_at' => now(),
            ]
        );

        $categories = collect([
            [
                'name' => 'Pengumuman Akademik',
                'slug' => 'pengumuman-akademik',
                'description' => 'Edaran resmi kurikulum, jadwal ujian, pembagian rapor, dan ketentuan akademik sekolah.',
                'accent_tone' => 'vermilion',
                'sort_order' => 1,
            ],
            [
                'name' => 'Prestasi & Kompetisi',
                'slug' => 'prestasi-kompetisi',
                'description' => 'Liputan lomba kompetensi siswa, hackathon internal, serta pencapaian delegasi SMK BM3.',
                'accent_tone' => 'forest',
                'sort_order' => 2,
            ],
            [
                'name' => 'Kegiatan OSIS & Ekskul',
                'slug' => 'kegiatan-osis-ekskul',
                'description' => 'Agenda classmeet, program kerja OSIS, dan aktivitas ekstrakurikuler kreatif.',
                'accent_tone' => 'amber',
                'sort_order' => 3,
            ],
            [
                'name' => 'Karya & Inovasi Jurusan',
                'slug' => 'karya-inovasi-jurusan',
                'description' => 'Sorotan proyek perangkat lunak PPLG, desain visual DKV, jaringan TJKT, dan produksi siaran BCF.',
                'accent_tone' => 'ink',
                'sort_order' => 4,
            ],
            [
                'name' => 'Dunia Industri & PKL',
                'slug' => 'dunia-industri-pkl',
                'description' => 'Informasi praktik kerja lapangan, kelas industri, dan persiapan karier lulusan.',
                'accent_tone' => 'forest',
                'sort_order' => 5,
            ],
        ])->mapWithKeys(function (array $item): array {
            $category = Category::query()->updateOrCreate(['slug' => $item['slug']], $item);

            return [$item['slug'] => $category];
        });

        $now = now();

        $postsData = [
            [
                'slug' => 'kompetisi-web-development-pplg-tiga-modul-desember-2026',
                'category_id' => $categories['prestasi-kompetisi']->id,
                'author_id' => $osisEditor->id,
                'reviewer_id' => $pembina->id,
                'title' => 'Kompetisi Web Development Kelas 11 & 12 PPLG Tantang Siswa Bangun Tiga Modul Aplikasi Utuh',
                'excerpt' => 'Perwakilan setiap kelas PPLG SMK Bina Mandiri Multimedia merancang portal berita Laravel, permainan Python, dan sistem jajak pendapat menjelang sesi demonstrasi 21 Desember.',
                'body' => '<p>Program Keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) SMK Bina Mandiri Multimedia resmi menggelar kompetisi internal pengembangan aplikasi lintas tiga modul untuk seluruh perwakilan kelas 11 dan 12. Setiap kelas mengirimkan satu hingga lima delegasi terbaik yang mengerjakan proyek secara mandiri dari rumah dengan standar rekayasa perangkat lunak nyata.</p>
<h2>Tiga Modul dengan Fokus Arsitektur Berbeda</h2>
<p>Berbeda dari latihan praktikum biasa, kompetisi akhir semester ini menguji keluwesan peserta dalam tiga ranah sekaligus: <strong>Modul A</strong> mewajibkan pembangunan Portal Berita dan Agenda Sekolah berbasis framework Laravel, <strong>Modul B</strong> menantang logika interaktif melalui Permainan Phytons, sementara <strong>Modul C</strong> menguji perancangan Sistem Jajak Pendapat YukPilih.</p>
<p>Panitia menegaskan bahwa peserta diperbolehkan memanfaatkan dokumentasi internet, referensi terbuka, serta asisten kecerdasan buatan selama proses pengembangan, namun setiap peserta wajib memahami struktur kode secara menyeluruh untuk menjawab sesi tanya jawab langsung di hadapan dewan juri.</p>
<blockquote>Keberhasilan proyek tidak semata diukur dari tampilan antarmuka, melainkan dari kelengkapan alur kerja, kesiapan eksekusi lokal, kerapian basis data, serta kemampuan peserta menjelaskan keputusan teknis di balik kodenya.</blockquote>
<h2>Persiapan Berkas & Demonstrasi 21 Desember 2026</h2>
<p>Seluruh tautan repositori kode sumber wajib dapat diakses oleh juri lengkap dengan petunjuk instalasi lokal, daftar akun uji, skema ERD basis data, serta diagram alur sistem. Puncak presentasi dan demonstrasi langsung dijadwalkan berlangsung pada Senin, 21 Desember 2026.</p>',
                'cover_image' => '/images/covers/pplg-competition.jpg',
                'cover_caption' => 'Kolaborasi siswa PPLG merancang arsitektur aplikasi web tiga modul di laboratorium komputer (Foto ilustrasi simulasi portal lomba).',
                'status' => Post::STATUS_PUBLISHED,
                'target_audience' => 'students',
                'is_featured' => true,
                'is_pinned' => false,
                'is_urgent' => false,
                'views_count' => 284,
                'submitted_at' => $now->copy()->subDays(2)->subHours(3),
                'published_at' => $now->copy()->subDays(2),
            ],
            [
                'slug' => 'edaran-resmi-jadwal-ujian-praktik-kejuruan-dan-pengumpulan-proyek-akhir-semester',
                'category_id' => $categories['pengumuman-akademik']->id,
                'author_id' => $pembina->id,
                'reviewer_id' => $pembina->id,
                'title' => 'Edaran Resmi: Jadwal Ujian Praktik Kejuruan & Pengumpulan Proyek Akhir Semester Ganjil',
                'excerpt' => 'Bidang Kurikulum SMK Bina Mandiri Multimedia menetapkan jadwal ujian praktik laboratorium serta batas pengumpulan karya akhir semester bagi siswa kelas 10 hingga kelas 12.',
                'body' => '<p>Diberitahukan kepada seluruh siswa/i kelas 10, 11, dan 12 SMK Bina Mandiri Multimedia bahwa rangkaian Penilaian Praktik Kejuruan dan pengumpulan proyek terpadu semester ganjil dilaksanakan sesuai jadwal laboratorium masing-masing program keahlian.</p>
<h2>Ketentuan Pelaksanaan di Laboratorium</h2>
<ul>
<li>Setiap siswa wajib hadir 15 menit sebelum sesi praktik dimulai dengan mengenakan seragam produktif jurusan dan kartu pelajar aktif.</li>
<li>Pengumpulan berkas proyek perangkat lunak (PPLG), aset desain (DKV), konfigurasi jaringan (TJKT), serta materi produksi siaran (BCF) dikoordinasikan bersama guru pengampu produktif.</li>
<li>Peminjaman ruang laboratorium tambahan di luar jam pelajaran wajib tercatat melalui wali kelas dan kepala laboratorium.</li>
<li>Hasil karya terpilih dari tiap kelas akan ditampilkan pada agenda Gelar Karya Akhir Semester di Aula Utama.</li>
</ul>
<p>Seluruh siswa diimbau memeriksa kelengkapan proyeknya lebih awal agar pelaksanaan ujian praktik dan sesi presentasi berjalan tertib tepat waktu.</p>',
                'cover_image' => '/images/covers/academic-edaran.jpg',
                'cover_caption' => 'Persiapan berkas akademik dan jadwal pelaksanaan ujian praktik semester ganjil di SMK Bina Mandiri Multimedia.',
                'status' => Post::STATUS_PUBLISHED,
                'target_audience' => 'all',
                'is_featured' => false,
                'is_pinned' => true,
                'is_urgent' => true,
                'views_count' => 412,
                'submitted_at' => $now->copy()->subDay()->subHours(5),
                'published_at' => $now->copy()->subDay()->subHours(4),
            ],
            [
                'slug' => 'kolaborasi-lintas-jurusan-gelar-karya-multimedia-dan-aplikasi-siswa-bm3',
                'category_id' => $categories['karya-inovasi-jurusan']->id,
                'author_id' => $dkvEditor->id,
                'reviewer_id' => $pembina->id,
                'title' => 'Kolaborasi Empat Jurusan di Gelar Karya Akhir Semester: Dari Sistem Informasi Sekolah hingga Produksi Siaran Langsung',
                'excerpt' => 'Siswa PPLG, DKV, TJKT, dan Broadcasting berkolaborasi menata ruang pamer proyek terpadu di Aula Utama SMK Bina Mandiri Multimedia.',
                'body' => '<p>Suasana laboratorium kreatif dan aula utama SMK Bina Mandiri Multimedia tampak lebih sibuk pada pekan penutup semester ganjil. Empat jurusan unggulan menyatukan hasil proyek berbasis masalah nyata ke dalam satu pameran terkurasi yang terbuka bagi guru serta orang tua murid.</p>
<h2>Sinergi Teknis di Balik Layar</h2>
<p>Tim siswa PPLG menyiapkan aplikasi web layanan kampus dan purwarupa gim edukasi, sementara rekan-rekan Desain Komunikasi Visual (DKV) merancang identitas visual pameran serta tata letak katalog cetak. Di sisi infrastruktur, siswa TJKT membangun jaringan lokal khusus server demonstrasi agar pengunjung dapat mencoba aplikasi langsung lewat ponsel masing-masing tanpa hambatan kuota.</p>
<p>Seluruh rangkaian presentasi panggung direkam dan disiarkan melalui kanal internal oleh tim produksi Broadcasting dan Perfilman (BCF), menghadirkan standar dokumentasi acara layaknya ruang siar profesional.</p>',
                'cover_image' => '/images/covers/multimedia-showcase.jpg',
                'cover_caption' => 'Persiapan ruang pamer kolaborasi proyek empat jurusan SMK Bina Mandiri Multimedia (Foto ilustrasi simulasi redaksi).',
                'status' => Post::STATUS_PUBLISHED,
                'target_audience' => 'all',
                'is_featured' => false,
                'is_pinned' => false,
                'is_urgent' => false,
                'views_count' => 196,
                'submitted_at' => $now->copy()->subDays(3)->subHours(2),
                'published_at' => $now->copy()->subDays(3),
            ],
            [
                'slug' => 'redaksi-osis-luncurkan-alur-pengiriman-liputan-siswa-terverifikasi',
                'category_id' => $categories['kegiatan-osis-ekskul']->id,
                'author_id' => $osisEditor->id,
                'reviewer_id' => $pembina->id,
                'title' => 'Mengakhiri Info Tercecer di Grup Chat, OSIS & Humas BM3 Terapkan Meja Redaksi Satu Pintu',
                'excerpt' => 'Pengurus ekstrakurikuler kini dapat mengirim naskah berita dan usulan jadwal acara melalui alur kurasi berjenjang sebelum tayang ke warga sekolah.',
                'body' => '<p>Selama ini pengumuman lomba, perubahan ruang kegiatan, hingga dokumentasi prestasi ekstrakurikuler kerap tertumpuk oleh ratusan percakapan harian di grup pesan instan kelas. Akibatnya, banyak siswa maupun wali murid melewatkan tenggat pendaftaran penting.</p>
<h2>Alur Tulis, Tinjau, dan Terbit</h2>
<p>Melalui sistem meja redaksi Warta BM3, setiap pengurus OSIS dan koordinator ekstrakurikuler memiliki akses sebagai redaktur untuk menyusun draf berita lengkap dengan ringkasan, kategori rubrik, serta sasaran pembaca. Naskah yang diajukan otomatis masuk ke antrean kurasi pembina untuk diperiksa kelengkapan fakta dan bahasanya.</p>
<p>Apabila terdapat data waktu atau lokasi yang belum rinci, pembina dapat mengembalikan draf dengan catatan revisi terstruktur yang langsung terlihat di dasbor penulis tanpa perlu bertukar berkas terpisah.</p>',
                'cover_image' => '/images/covers/osis-newsroom.jpg',
                'cover_caption' => 'Rapat penyuntingan naskah redaksi jurnalisme siswa bersama tim dokumentasi (Foto ilustrasi simulasi redaksi).',
                'status' => Post::STATUS_PUBLISHED,
                'target_audience' => 'all',
                'is_featured' => false,
                'is_pinned' => false,
                'is_urgent' => false,
                'views_count' => 168,
                'submitted_at' => $now->copy()->subDays(4)->subHours(3),
                'published_at' => $now->copy()->subDays(4),
            ],
            [
                'slug' => 'panduan-orang-tua-pengambilan-rapor-semester-ganjil-dan-konsultasi-wali-kelas',
                'category_id' => $categories['pengumuman-akademik']->id,
                'author_id' => $pembina->id,
                'reviewer_id' => $pembina->id,
                'title' => 'Panduan Kehadiran Orang Tua/Wali pada Pembagian Rapor Semester Ganjil & Sesi Konsultasi Akademik',
                'excerpt' => 'Jadwal kedatangan dibagi dalam dua sesi per tingkat kelas untuk menjaga kenyamanan konsultasi perkembangan belajar siswa bersama wali kelas.',
                'body' => '<p>Menjelang berakhirnya kegiatan pembelajaran semester ganjil tahun ajaran berjalan, SMK Bina Mandiri Multimedia mengundang Bapak/Ibu Orang Tua atau Wali Siswa untuk hadir dalam agenda pengambilan laporan hasil belajar sekaligus diskusi perkembangan kompetensi putra-putrinya.</p>
<h2>Pembagian Sesi Kedatangan</h2>
<ul>
<li><strong>Sesi Pagi (08.00 – 10.00 WIB):</strong> Orang tua/wali siswa Kelas X seluruh program keahlian dan Kelas XI PPLG &amp; DKV.</li>
<li><strong>Sesi Siang (10.30 – 12.30 WIB):</strong> Orang tua/wali siswa Kelas XI TJKT &amp; BCF serta seluruh Kelas XII.</li>
</ul>
<p>Bapak/Ibu dapat menyimpan jadwal ini langsung ke kalender ponsel melalui halaman Agenda Sekolah agar memperoleh pengingat otomatis sehari sebelum acara.</p>',
                'cover_image' => '/images/covers/parent-rapor.jpg',
                'cover_caption' => 'Penataan ruang kelas untuk sesi konsultasi akademik orang tua dan wali kelas (Foto ilustrasi simulasi redaksi).',
                'status' => Post::STATUS_PUBLISHED,
                'target_audience' => 'parents',
                'is_featured' => false,
                'is_pinned' => true,
                'is_urgent' => false,
                'views_count' => 231,
                'submitted_at' => $now->copy()->subDays(5),
                'published_at' => $now->copy()->subDays(5),
            ],
            [
                'slug' => 'pembekalan-portofolio-git-dan-etika-kerja-jelang-pkl-kelas-12',
                'category_id' => $categories['dunia-industri-pkl']->id,
                'author_id' => $pembina->id,
                'reviewer_id' => $pembina->id,
                'title' => 'Pembekalan Praktik Kerja Lapangan: Siswa Disiapkan Merapikan Repositori Portofolio dan Komunikasi Tim',
                'excerpt' => 'Hubungan Industri BM3 membekali siswa dengan kebiasaan dokumentasi proyek, pengelolaan versi kode, serta disiplin komunikasi kerja.',
                'body' => '<p>Kesiapan teknis di ruang praktik perlu diimbangi dengan kerapian dokumentasi ketika siswa terjun ke lingkungan kerja profesional. Dalam sesi pembekalan Praktik Kerja Lapangan (PKL) pekan ini, tim Hubungan Industri menekankan pentingnya portofolio yang dapat diverifikasi secara langsung.</p>
<p>Bagi siswa rumpun teknologi informasi dan kreatif, kerapian struktur repositori GitHub, kejelasan berkas dokumentasi proyek, serta ketepatan waktu pelaporan progres harian menjadi pembeda utama saat proses penempatan di mitra industri.</p>',
                'cover_image' => '/images/covers/industry-pkl.jpg',
                'cover_caption' => 'Sesi pembekalan kesiapan portofolio digital dan budaya kerja industri siswa kelas 12 (Foto ilustrasi simulasi redaksi).',
                'status' => Post::STATUS_PUBLISHED,
                'target_audience' => 'students',
                'is_featured' => false,
                'is_pinned' => false,
                'is_urgent' => false,
                'views_count' => 143,
                'submitted_at' => $now->copy()->subDays(6),
                'published_at' => $now->copy()->subDays(6),
            ],
            [
                'slug' => 'usulan-liputan-persiapan-pekan-classmeet-e-sport-dan-futsal-antarjurusan',
                'category_id' => $categories['kegiatan-osis-ekskul']->id,
                'author_id' => $osisEditor->id,
                'reviewer_id' => null,
                'title' => 'Bagan Pertandingan Pekan Classmeet Antarjurusan BM3: Futsal, Desain Poster Cepat, dan Adu Logika Koding',
                'excerpt' => 'OSIS menyiapkan tiga cabang kompetisi persahabatan pasca-ujian untuk mempererat kekompakan siswa kelas 10 hingga kelas 12.',
                'body' => '<p>Setelah merampungkan rangkaian penilaian akhir semester, pengurus OSIS SMK Bina Mandiri Multimedia telah menyusun bagan pertandingan Pekan Classmeet yang menggabungkan olahraga lapangan dan tantangan kreatif khas sekolah multimedia.</p>
<p>Selain turnamen futsal antarkelas di lapangan utama, tahun ini panitia menambahkan cabang <em>Speed Poster Challenge</em> selama 90 menit serta kuis cepat pemecahan masalah algoritma bagi perwakilan kelas.</p>',
                'cover_image' => '/images/covers/osis-newsroom.jpg',
                'cover_caption' => 'Draf naskah OSIS yang siap ditinjau oleh pembina di Meja Redaksi.',
                'status' => Post::STATUS_PENDING,
                'target_audience' => 'students',
                'is_featured' => false,
                'is_pinned' => false,
                'is_urgent' => false,
                'views_count' => 0,
                'submitted_at' => $now->copy()->subHours(3),
                'published_at' => null,
            ],
            [
                'slug' => 'draf-jadwal-penggunaan-studio-produksi-bcf-semester-genap',
                'category_id' => $categories['karya-inovasi-jurusan']->id,
                'author_id' => $dkvEditor->id,
                'reviewer_id' => $pembina->id,
                'title' => 'Tata Cara Peminjaman Studio Kamera & Ruang Podcast BM3 untuk Proyek Ekstrakurikuler',
                'excerpt' => 'Panduan alur reservasi alat dokumentasi dan ruang rekam suara bagi pengurus ekskul di luar jam praktikum.',
                'body' => '<p>Untuk menjaga ketersediaan perangkat produksi bersama, peminjaman ruang podcast dan unit kamera dokumentasi sekolah kini wajib didaftarkan minimal dua hari kerja sebelum kegiatan berlangsung.</p>',
                'cover_image' => '/images/covers/multimedia-showcase.jpg',
                'cover_caption' => 'Draf panduan penggunaan studio bersama.',
                'status' => Post::STATUS_REVISION,
                'revision_note' => 'Tolong lengkapi jam operasional peminjaman sore hari (15.30 - 17.00 WIB) dan sebutkan nama kepala laboratorium yang menandatangani formulir izin sebelum diterbitkan.',
                'target_audience' => 'students',
                'is_featured' => false,
                'is_pinned' => false,
                'is_urgent' => false,
                'views_count' => 0,
                'submitted_at' => $now->copy()->subDay(),
                'published_at' => null,
            ],
        ];

        $createdPosts = [];
        foreach ($postsData as $postItem) {
            $post = Post::query()->updateOrCreate(['slug' => $postItem['slug']], $postItem);
            $createdPosts[$postItem['slug']] = $post;
        }

        PostRevision::query()->whereIn('post_id', collect($createdPosts)->pluck('id'))->delete();

        PostRevision::query()->create([
            'post_id' => $createdPosts['kompetisi-web-development-pplg-tiga-modul-desember-2026']->id,
            'actor_id' => $osisEditor->id,
            'from_status' => Post::STATUS_DRAFT,
            'to_status' => Post::STATUS_PENDING,
            'note' => 'Mengajukan liputan utama kompetisi Web Development 3 Modul PPLG.',
            'created_at' => $now->copy()->subDays(2)->subHours(3),
        ]);

        PostRevision::query()->create([
            'post_id' => $createdPosts['kompetisi-web-development-pplg-tiga-modul-desember-2026']->id,
            'actor_id' => $pembina->id,
            'from_status' => Post::STATUS_PENDING,
            'to_status' => Post::STATUS_PUBLISHED,
            'note' => 'Data tanggal presentasi 21 Desember 2026 sudah akurat. Diterbitkan sebagai berita utama.',
            'created_at' => $now->copy()->subDays(2),
        ]);

        PostRevision::query()->create([
            'post_id' => $createdPosts['usulan-liputan-persiapan-pekan-classmeet-e-sport-dan-futsal-antarjurusan']->id,
            'actor_id' => $osisEditor->id,
            'from_status' => Post::STATUS_DRAFT,
            'to_status' => Post::STATUS_PENDING,
            'note' => 'Mohon peninjauan pembina untuk jadwal pembukaan Pekan Classmeet.',
            'created_at' => $now->copy()->subHours(3),
        ]);

        PostRevision::query()->create([
            'post_id' => $createdPosts['draf-jadwal-penggunaan-studio-produksi-bcf-semester-genap']->id,
            'actor_id' => $pembina->id,
            'from_status' => Post::STATUS_PENDING,
            'to_status' => Post::STATUS_REVISION,
            'note' => 'Tolong lengkapi jam operasional peminjaman sore hari (15.30 - 17.00 WIB) dan sebutkan nama kepala laboratorium yang menandatangani formulir izin sebelum diterbitkan.',
            'created_at' => $now->copy()->subHours(18),
        ]);

        $demoDate = $now->year === 2026 && $now->month === 12 && $now->day <= 21
            ? $now->copy()->setDate(2026, 12, 21)
            : $now->copy()->addDays(10);

        $agendasData = [
            [
                'slug' => 'presentasi-dan-demonstrasi-lomba-web-development-pplg-2026',
                'creator_id' => $pembina->id,
                'title' => 'Presentasi & Demonstrasi Hasil Karya Lomba Web Development (3 Modul)',
                'category' => 'lomba',
                'target_audience' => 'students',
                'department_scope' => 'Kelas 11 & 12 PPLG',
                'description' => 'Sesi demonstrasi aplikasi lokal, pemeriksaan kode sumber, basis data, serta tanya jawab langsung di hadapan dewan juri untuk Modul A (Portal Berita & Agenda Laravel), Modul B (Permainan Phytons), dan Modul C (YukPilih).',
                'location' => 'Lab Utama PPLG & Ruang Presentasi Multimedia',
                'organizer' => 'Panitia Kompetisi PPLG SMK Bina Mandiri Multimedia',
                'starts_at' => $demoDate->copy()->setTime(8, 0),
                'ends_at' => $demoDate->copy()->setTime(15, 0),
                'is_all_day' => false,
                'is_featured' => true,
                'status' => Agenda::STATUS_PUBLISHED,
                'registration_link' => null,
            ],
            [
                'slug' => 'gladi-bersih-presentasi-karya-dan-kesiapan-laboratorium-pplg',
                'creator_id' => $osisEditor->id,
                'title' => 'Gladi Bersih Presentasi Karya Aplikasi & Pengecekan Perangkat Lab PPLG',
                'category' => 'lomba',
                'target_audience' => 'students',
                'department_scope' => 'Delegasi Kelas 11 & 12 PPLG',
                'description' => 'Sesi latihan pemaparan karya aplikasi siswa, uji koneksi proyektor ruang presentasi, serta pengecekan kesiapan perangkat laboratorium menjelang hari penjurian.',
                'location' => 'Lab Pengembangan Perangkat Lunak 2',
                'organizer' => 'Klub Pemrograman & Jurnalistik PPLG BM3',
                'starts_at' => $now->copy()->addDays(3)->setTime(13, 30),
                'ends_at' => $now->copy()->addDays(3)->setTime(16, 0),
                'is_all_day' => false,
                'is_featured' => true,
                'status' => Agenda::STATUS_PUBLISHED,
                'registration_link' => null,
            ],
            [
                'slug' => 'pembukaan-pekan-classmeet-antarjurusan-semester-ganjil',
                'creator_id' => $osisEditor->id,
                'title' => 'Pekan Classmeet Antarjurusan: Futsal, Speed Poster & Tantangan Logika',
                'category' => 'osis',
                'target_audience' => 'students',
                'department_scope' => 'Semua Jurusan (Kelas 10, 11, 12)',
                'description' => 'Kompetisi persahabatan antarkelas pasca-penilaian semester meliputi pertandingan futsal, lomba desain poster 90 menit, dan kuis ketangkasan logika.',
                'location' => 'Lapangan Utama & Aula Kreatif BM3',
                'organizer' => 'OSIS SMK Bina Mandiri Multimedia',
                'starts_at' => $now->copy()->addDays(5)->setTime(7, 30),
                'ends_at' => $now->copy()->addDays(6)->setTime(14, 30),
                'is_all_day' => false,
                'is_featured' => false,
                'status' => Agenda::STATUS_PUBLISHED,
                'registration_link' => null,
            ],
            [
                'slug' => 'gelar-karya-kolaborasi-multimedia-dan-rekayasa-perangkat-lunak',
                'creator_id' => $dkvEditor->id,
                'title' => 'Gelar Karya Proyek Akhir Semester PPLG, DKV, TJKT & Broadcasting',
                'category' => 'acara_sekolah',
                'target_audience' => 'all',
                'department_scope' => 'Semua Jurusan',
                'description' => 'Pameran terbuka karya aplikasi siswa, instalasi desain komunikasi visual, topologi jaringan kampus, serta pemutaran film pendek karya siswa SMK Bina Mandiri Multimedia.',
                'location' => 'Aula Utama SMK Bina Mandiri Multimedia',
                'organizer' => 'Bidang Kurikulum & Kepala Program Keahlian',
                'starts_at' => $now->copy()->addDays(7)->setTime(8, 30),
                'ends_at' => $now->copy()->addDays(7)->setTime(14, 0),
                'is_all_day' => false,
                'is_featured' => true,
                'status' => Agenda::STATUS_PUBLISHED,
                'registration_link' => null,
            ],
            [
                'slug' => 'pembagian-rapor-semester-ganjil-dan-konsultasi-orang-tua',
                'creator_id' => $pembina->id,
                'title' => 'Pembagian Rapor Semester Ganjil & Konsultasi Akademik Wali Kelas',
                'category' => 'akademik',
                'target_audience' => 'parents',
                'department_scope' => 'Orang Tua / Wali Siswa Kelas 10–12',
                'description' => 'Pengambilan laporan capaian kompetensi semester ganjil yang dibagi dalam dua sesi pagi dan siang di ruang kelas masing-masing.',
                'location' => 'Ruang Kelas Masing-Masing Jurusan',
                'organizer' => 'Wakasek Kurikulum & Wali Kelas BM3',
                'starts_at' => $now->copy()->addDays(12)->setTime(8, 0),
                'ends_at' => $now->copy()->addDays(12)->setTime(12, 30),
                'is_all_day' => false,
                'is_featured' => false,
                'status' => Agenda::STATUS_PUBLISHED,
                'registration_link' => null,
            ],
            [
                'slug' => 'pembekalan-industri-dan-portofolio-digital-peserta-pkl',
                'creator_id' => $pembina->id,
                'title' => 'Pembekalan Portofolio GitHub & Etika Kerja Praktik Kerja Lapangan (PKL)',
                'category' => 'industri',
                'target_audience' => 'students',
                'department_scope' => 'Siswa Persiapan PKL Semua Jurusan',
                'description' => 'Lokakarya penataan portofolio proyek digital, penulisan dokumentasi teknis, serta simulasi komunikasi kerja bersama tim Hubungan Industri.',
                'location' => 'Aula Utama SMK Bina Mandiri Multimedia',
                'organizer' => 'Hubungan Industri (Hubin) BM3',
                'starts_at' => $now->copy()->addDays(15)->setTime(9, 0),
                'ends_at' => $now->copy()->addDays(15)->setTime(12, 0),
                'is_all_day' => false,
                'is_featured' => false,
                'status' => Agenda::STATUS_PUBLISHED,
                'registration_link' => null,
            ],
            [
                'slug' => 'rapat-koordinasi-redaksi-buletin-semester-genap',
                'creator_id' => $pembina->id,
                'title' => 'Rapat Koordinasi Guru Pembina & Redaksi Jurnalistik Siswa',
                'category' => 'akademik',
                'target_audience' => 'teachers',
                'department_scope' => 'Pembina Ekskul & Tim Humas',
                'description' => 'Penyusunan kalender liputan kegiatan semester genap dan evaluasi alur publikasi informasi satu pintu.',
                'location' => 'Ruang Rapat Humas Lantai 2',
                'organizer' => 'Wakasek Humas SMK Bina Mandiri Multimedia',
                'starts_at' => $now->copy()->subDays(2)->setTime(13, 0),
                'ends_at' => $now->copy()->subDays(2)->setTime(15, 0),
                'is_all_day' => false,
                'is_featured' => false,
                'status' => Agenda::STATUS_PUBLISHED,
                'registration_link' => null,
            ],
        ];

        $createdAgendas = [];
        foreach ($agendasData as $agendaItem) {
            $agenda = Agenda::query()->updateOrCreate(['slug' => $agendaItem['slug']], $agendaItem);
            $createdAgendas[$agendaItem['slug']] = $agenda;
        }

        AgendaRsvp::query()->updateOrCreate(
            [
                'agenda_id' => $createdAgendas['presentasi-dan-demonstrasi-lomba-web-development-pplg-2026']->id,
                'user_id' => $student->id,
            ],
            [
                'attendance_status' => 'going',
                'note' => 'Siap demonstrasi Modul A, B, dan C mewakili XI PPLG 2.',
            ]
        );

        AgendaRsvp::query()->updateOrCreate(
            [
                'agenda_id' => $createdAgendas['presentasi-dan-demonstrasi-lomba-web-development-pplg-2026']->id,
                'user_id' => $osisEditor->id,
            ],
            [
                'attendance_status' => 'going',
                'note' => 'Hadir meliput jalannya presentasi finalis.',
            ]
        );

        Comment::query()->updateOrCreate(
            [
                'post_id' => $createdPosts['kompetisi-web-development-pplg-tiga-modul-desember-2026']->id,
                'user_id' => $student->id,
            ],
            [
                'body' => 'Informasi jadwalnya sangat jelas, tim kelas kami sedang memantapkan pengujian fitur sebelum hari presentasi.',
                'is_approved' => true,
            ]
        );

        Comment::query()->updateOrCreate(
            [
                'post_id' => $createdPosts['edaran-resmi-jadwal-ujian-praktik-kejuruan-dan-pengumpulan-proyek-akhir-semester']->id,
                'user_id' => $osisEditor->id,
            ],
            [
                'body' => 'Jadwal lengkap tiap sesi juga sudah terhubung ke Kalender Agenda Sekolah beserta fitur pengingat otomatis.',
                'is_approved' => true,
            ]
        );

        Bookmark::query()->updateOrCreate([
            'user_id' => $student->id,
            'post_id' => $createdPosts['edaran-resmi-jadwal-ujian-praktik-kejuruan-dan-pengumpulan-proyek-akhir-semester']->id,
        ]);
    }
}

@extends('layouts.app')

@section('title', 'Berkas Desain, ERD, Flowchart & Panduan XAMPP — Warta BM3')

@section('content')
    <section class="portal-container pt-5 sm:pt-7 space-y-6">
        <!-- Header & Print Action -->
        <div class="uiv-card p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-slate-900 dark:text-white">
                    Berkas Pendukung &amp; Diagram Sistem (Modul A)
                </h1>
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    Memenuhi ketentuan lomba poin 6.d, 6.f, 6.i, dan 6.k — SMK Bina Mandiri Multimedia (Kelas 11 &amp; 12 PPLG).
                </p>
            </div>
            <button type="button" onclick="window.print()" class="uiv-btn-secondary text-xs sm:text-sm py-2 px-4 shrink-0">
                Cetak / Simpan PDF
            </button>
        </div>

        <!-- 1. Akun Uji & Petunjuk Lokal XAMPP -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-6 uiv-card p-5 space-y-3.5">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                    1. Akun Uji Multi-Peran (Data Uji)
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                    Kata sandi seluruh akun uji: <strong class="text-slate-900 dark:text-white">password123</strong> (tersedia tombol pilih otomatis di halaman <a href="{{ route('login') }}" class="text-blue-700 dark:text-blue-400 underline">/masuk</a>).
                </p>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border border-slate-200 dark:border-slate-700 rounded-lg">
                        <thead class="bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold">
                            <tr>
                                <th class="p-2.5 border-b border-slate-200 dark:border-slate-700">Peran</th>
                                <th class="p-2.5 border-b border-slate-200 dark:border-slate-700">Surel</th>
                                <th class="p-2.5 border-b border-slate-200 dark:border-slate-700">Hak Akses</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-600 dark:text-slate-300">
                            <tr>
                                <td class="p-2.5 font-bold text-slate-900 dark:text-white">Admin / Pembina</td>
                                <td class="p-2.5">pembina@bm3.sch.id</td>
                                <td class="p-2.5">Kurasi/revisi draf siswa, terbitkan berita, kelola agenda, rubrik &amp; peran user.</td>
                            </tr>
                            <tr>
                                <td class="p-2.5 font-bold text-slate-900 dark:text-white">Redaktur OSIS</td>
                                <td class="p-2.5">redaksi.osis@bm3.sch.id</td>
                                <td class="p-2.5">Tulis berita dengan editor teks kaya, kirim ke pembina, usulkan agenda.</td>
                            </tr>
                            <tr>
                                <td class="p-2.5 font-bold text-slate-900 dark:text-white">Jurnalistik Ekskul</td>
                                <td class="p-2.5">jurnalistik@bm3.sch.id</td>
                                <td class="p-2.5">Contoh akun redaktur dengan draf berstatus Perlu Revisi dari pembina.</td>
                            </tr>
                            <tr>
                                <td class="p-2.5 font-bold text-slate-900 dark:text-white">Siswa / Pembaca</td>
                                <td class="p-2.5">siswa.pplg@bm3.sch.id</td>
                                <td class="p-2.5">Simpan bacaan, komentar terverifikasi, &amp; konfirmasi kehadiran RSVP agenda.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="lg:col-span-6 uiv-card p-5 space-y-3.5">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                    2. Petunjuk Menjalankan Lokal dengan XAMPP
                </h2>
                <ol class="list-decimal list-inside text-xs sm:text-sm text-slate-600 dark:text-slate-300 space-y-2 leading-relaxed">
                    <li>
                        <strong>Cara 1 Klik (Windows):</strong> Klik dua kali berkas <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-semibold">JALANKAN_XAMPP.bat</code>. Service MySQL XAMPP otomatis dinyalakan, database <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-semibold">db_portal_bm3</code> disiapkan, dan aplikasi terbuka di <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-semibold">http://127.0.0.1:8000</code>.
                    </li>
                    <li>
                        <strong>Cara Impor Manual phpMyAdmin:</strong> Nyalakan Apache &amp; MySQL di XAMPP Control Panel, buka <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800">http://localhost/phpmyadmin</code>, buat database <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800">db_portal_bm3</code>, lalu impor berkas <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-semibold">database/db_portal_bm3.sql</code> (atau jalankan <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800">php artisan migrate:fresh --seed</code>).
                    </li>
                    <li>
                        <strong>Akses via Folder htdocs Apache:</strong> Jalankan <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800">PASANG_KE_HTDOCS_XAMPP.bat</code> untuk menautkan proyek ke <code class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800">http://localhost/warta-bm3/public</code>.
                    </li>
                </ol>
            </div>
        </div>

        <!-- 3. Visual Entity Relationship Diagram (ERD 8 Tabel) -->
        <div class="uiv-card p-5 sm:p-6 space-y-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                    3. Entity Relationship Diagram (ERD Basis Data — 8 Tabel Inti)
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                    Skema relasional MySQL (<code class="font-semibold">db_portal_bm3</code>) dengan integritas kunci asing (Foreign Key).
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 text-xs">
                <div class="p-3.5 rounded-lg border border-blue-200 dark:border-blue-900 bg-blue-50/50 dark:bg-blue-950/30 space-y-1.5">
                    <div class="font-bold text-blue-800 dark:text-blue-300 border-b border-blue-200 dark:border-blue-800 pb-1">1. users (PK: id)</div>
                    <ul class="space-y-0.5 text-slate-700 dark:text-slate-300">
                        <li>name, email (UK), password</li>
                        <li><strong>role</strong> (admin | editor | student)</li>
                        <li>unit, bio, timestamps</li>
                    </ul>
                    <div class="text-slate-500 dark:text-slate-400 pt-1 border-t border-blue-200/70 dark:border-blue-900">1:N ke posts, agendas, comments, bookmarks, agenda_rsvps</div>
                </div>

                <div class="p-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 space-y-1.5">
                    <div class="font-bold text-slate-900 dark:text-white border-b border-slate-200 dark:border-slate-700 pb-1">2. categories (PK: id)</div>
                    <ul class="space-y-0.5 text-slate-700 dark:text-slate-300">
                        <li>name, <strong>slug (UK)</strong></li>
                        <li>description, accent_tone</li>
                        <li>sort_order, timestamps</li>
                    </ul>
                    <div class="text-slate-500 dark:text-slate-400 pt-1 border-t border-slate-200 dark:border-slate-700">1:N mengelompokkan posts</div>
                </div>

                <div class="p-3.5 rounded-lg border border-blue-200 dark:border-blue-900 bg-blue-50/50 dark:bg-blue-950/30 space-y-1.5">
                    <div class="font-bold text-blue-800 dark:text-blue-300 border-b border-blue-200 dark:border-blue-800 pb-1">3. posts (PK: id)</div>
                    <ul class="space-y-0.5 text-slate-700 dark:text-slate-300">
                        <li><strong>FK:</strong> category_id, author_id, reviewer_id</li>
                        <li>title, slug (UK), excerpt, body</li>
                        <li>status, target_audience, revision_note</li>
                        <li>reading_time_minutes, views_count</li>
                    </ul>
                </div>

                <div class="p-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 space-y-1.5">
                    <div class="font-bold text-slate-900 dark:text-white border-b border-slate-200 dark:border-slate-700 pb-1">4. post_revisions (PK: id)</div>
                    <ul class="space-y-0.5 text-slate-700 dark:text-slate-300">
                        <li><strong>FK:</strong> post_id, actor_id</li>
                        <li>from_status, to_status</li>
                        <li>note (catatan kurasi/revisi)</li>
                        <li>created_at (audit waktu)</li>
                    </ul>
                </div>

                <div class="p-3.5 rounded-lg border border-emerald-200 dark:border-emerald-900 bg-emerald-50/50 dark:bg-emerald-950/30 space-y-1.5">
                    <div class="font-bold text-emerald-800 dark:text-emerald-300 border-b border-emerald-200 dark:border-emerald-800 pb-1">5. agendas (PK: id)</div>
                    <ul class="space-y-0.5 text-slate-700 dark:text-slate-300">
                        <li><strong>FK:</strong> creator_id (users.id)</li>
                        <li>title, slug (UK), category</li>
                        <li>location, organizer, department_scope</li>
                        <li>starts_at, ends_at, status</li>
                    </ul>
                </div>

                <div class="p-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 space-y-1.5">
                    <div class="font-bold text-slate-900 dark:text-white border-b border-slate-200 dark:border-slate-700 pb-1">6. agenda_rsvps (PK: id)</div>
                    <ul class="space-y-0.5 text-slate-700 dark:text-slate-300">
                        <li><strong>FK + UK:</strong> (agenda_id, user_id)</li>
                        <li>attendance_status (going | interested)</li>
                        <li>note, timestamps</li>
                    </ul>
                </div>

                <div class="p-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 space-y-1.5">
                    <div class="font-bold text-slate-900 dark:text-white border-b border-slate-200 dark:border-slate-700 pb-1">7. comments (PK: id)</div>
                    <ul class="space-y-0.5 text-slate-700 dark:text-slate-300">
                        <li><strong>FK:</strong> post_id, user_id</li>
                        <li>body, is_approved</li>
                        <li>timestamps</li>
                    </ul>
                </div>

                <div class="p-3.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50 space-y-1.5">
                    <div class="font-bold text-slate-900 dark:text-white border-b border-slate-200 dark:border-slate-700 pb-1">8. bookmarks (PK: id)</div>
                    <ul class="space-y-0.5 text-slate-700 dark:text-slate-300">
                        <li><strong>FK + UK:</strong> (user_id, post_id)</li>
                        <li>timestamps</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 4. Visual Flowchart Alur Redaksi & Agenda -->
        <div class="uiv-card p-5 sm:p-6 space-y-4">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                4. Diagram Alur (Flowchart) Publikasi Berita Berjenjang &amp; Agenda
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                <div class="p-4 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-1">
                    <div class="font-bold text-blue-700 dark:text-blue-400">Tahap 1 — Penulisan</div>
                    <div class="font-semibold text-slate-900 dark:text-white">Redaktur OSIS / Jurnalistik</div>
                    <p class="text-slate-600 dark:text-slate-300">Menyusun naskah berita atau usulan agenda di editor teks kaya, memilih rubrik, sasaran pembaca, serta foto sampul.</p>
                </div>

                <div class="p-4 rounded-lg bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 space-y-1">
                    <div class="font-bold text-amber-700 dark:text-amber-400">Tahap 2 — Meja Kurasi</div>
                    <div class="font-semibold text-slate-900 dark:text-white">Antrean Pembina (pending_review)</div>
                    <p class="text-slate-600 dark:text-slate-300">Naskah masuk ke antrean kurasi Admin/Pembina dan tercatat otomatis pada tabel audit <code>post_revisions</code>.</p>
                </div>

                <div class="p-4 rounded-lg bg-red-50/70 dark:bg-red-950/30 border border-red-200 dark:border-red-900 space-y-1">
                    <div class="font-bold text-red-700 dark:text-red-400">Tahap 3A — Revisi (Jika Kurang)</div>
                    <div class="font-semibold text-slate-900 dark:text-white">Catatan Pembina (needs_revision)</div>
                    <p class="text-slate-600 dark:text-slate-300">Jika data belum lengkap, pembina mengirim catatan revisi yang langsung tampil di dasbor penulis siswa untuk diperbaiki.</p>
                </div>

                <div class="p-4 rounded-lg bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 space-y-1">
                    <div class="font-bold text-emerald-700 dark:text-emerald-400">Tahap 3B — Publikasi Resmi</div>
                    <div class="font-semibold text-slate-900 dark:text-white">Tayang ke Warga (published)</div>
                    <p class="text-slate-600 dark:text-slate-300">Artikel tayang lengkap dengan estimasi waktu baca otomatis, saringan live Blade Fragment, serta ekspor agenda <code>.ics</code> / Google Calendar.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

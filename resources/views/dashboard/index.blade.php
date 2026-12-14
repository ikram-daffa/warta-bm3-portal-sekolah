@extends('layouts.app')

@section('title', 'Meja Redaksi & Kurasi — Warta BM3')

@section('content')
    <section class="portal-container pt-5 sm:pt-7 space-y-6">
        <!-- Header Card -->
        <div class="uiv-card p-4 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    @if ($user->isAdmin())
                        Meja Kurasi Pembina &amp; Pengelolaan Portal
                    @elseif ($user->isTeacher())
                        Ruang Publikasi Guru &amp; Staf Sekolah
                    @else
                        Dasbor Redaktur OSIS &amp; Jurnalistik
                    @endif
                </h1>
                <p class="text-xs font-semibold text-blue-700 dark:text-blue-400">
                    {{ $user->roleLabel() }}{{ $user->unit ? ' — '.$user->unit : '' }}
                </p>
                <p class="text-sm text-slate-600 dark:text-slate-400 max-w-2xl">
                    @if ($user->isAdmin())
                        Tinjau kiriman naskah pengurus OSIS/ekstrakurikuler, kelola agenda sekolah, rubrik berita, serta buat akun Guru dan pejabat sekolah.
                    @elseif ($user->isTeacher())
                        Terbitkan edaran akademik atau liputan kegiatan jurusan serta kelola jadwal agenda sekolah.
                    @else
                        Susun draf liputan kegiatan sekolah, ajukan ke meja pembina, dan pantau catatan revisi.
                    @endif
                </p>
            </div>

            <div class="grid grid-cols-2 sm:flex gap-2">
                <a href="{{ route('editorial.posts.create') }}" class="uiv-btn-primary text-xs sm:text-sm py-2 px-3.5">
                    Tulis Berita
                </a>
                <a href="{{ route('editorial.agendas.create') }}" class="uiv-btn-secondary text-xs sm:text-sm py-2 px-3.5">
                    {{ $user->canPublishDirectly() ? 'Tambah Agenda' : 'Usulkan Agenda' }}
                </a>
            </div>
        </div>

        <!-- Summary Counters -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
            <div class="uiv-card p-4">
                <div class="text-xs text-slate-500 dark:text-slate-400">Artikel Terbit</div>
                <div class="tabular-nums-clean text-2xl font-bold text-slate-900 dark:text-white mt-0.5">{{ $summaryCounts['published'] }}</div>
            </div>
            <div class="uiv-card p-4">
                <div class="text-xs text-slate-500 dark:text-slate-400">Menunggu Kurasi</div>
                <div class="tabular-nums-clean text-2xl font-bold text-amber-700 dark:text-amber-400 mt-0.5">{{ $summaryCounts['pending'] }}</div>
            </div>
            <div class="uiv-card p-4">
                <div class="text-xs text-slate-500 dark:text-slate-400">Perlu Revisi</div>
                <div class="tabular-nums-clean text-2xl font-bold text-red-700 dark:text-red-400 mt-0.5">{{ $summaryCounts['revision'] }}</div>
            </div>
            <div class="uiv-card p-4">
                <div class="text-xs text-slate-500 dark:text-slate-400">Agenda Aktif</div>
                <div class="tabular-nums-clean text-2xl font-bold text-emerald-700 dark:text-emerald-400 mt-0.5">{{ $summaryCounts['upcoming_agendas'] }}</div>
            </div>
        </div>

        <!-- Admin Curation Queue -->
        @if ($user->isAdmin() && $pendingQueue->isNotEmpty())
            <section class="p-4 sm:p-6 rounded-xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-300 dark:border-amber-800 space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                        Antrean Kurasi Naskah Siswa ({{ $pendingQueue->count() }})
                    </h2>
                    <p class="text-xs text-slate-600 dark:text-slate-300">
                        Periksa naskah sebelum menyetujui terbit ke publik atau kirimkan catatan revisi.
                    </p>
                </div>

                <div class="space-y-4">
                    @foreach ($pendingQueue as $pendingPost)
                        <div class="uiv-card p-4 sm:p-5 grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                            <div class="lg:col-span-6 space-y-2">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="font-bold text-amber-700 dark:text-amber-400">Menunggu Kurasi</span>
                                    <span class="text-slate-500 dark:text-slate-400">{{ $pendingPost->category->name }}</span>
                                    <span class="text-slate-500 dark:text-slate-400">({{ $pendingPost->submitted_at?->diffForHumans() }})</span>
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">
                                    <a href="{{ route('posts.show', $pendingPost) }}" class="hover:text-blue-700">{{ $pendingPost->title }}</a>
                                </h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400">{{ $pendingPost->excerpt }}</p>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    Penulis: <strong class="text-slate-800 dark:text-slate-200">{{ $pendingPost->author->name }}</strong> ({{ $pendingPost->author->unit }})
                                </div>
                                <div class="pt-1 flex gap-2">
                                    <a href="{{ route('posts.show', $pendingPost) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">Pratinjau</a>
                                    <a href="{{ route('editorial.posts.edit', $pendingPost) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">Sunting</a>
                                </div>
                            </div>

                            <div class="lg:col-span-6 p-3.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                                <form method="POST" action="{{ route('editorial.posts.review', $pendingPost) }}" class="space-y-3">
                                    @csrf
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs font-medium text-slate-700 dark:text-slate-300">
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="is_featured" value="1" class="rounded text-blue-700">
                                            <span>Berita Utama</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="is_pinned" value="1" class="rounded text-blue-700">
                                            <span>Sematkan Edaran</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="is_urgent" value="1" class="rounded text-blue-700">
                                            <span>Siaran Penting</span>
                                        </label>
                                    </div>

                                    <div>
                                        <label for="note-{{ $pendingPost->id }}" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                            Catatan Kurasi / Revisi (wajib diisi jika meminta revisi)
                                        </label>
                                        <textarea id="note-{{ $pendingPost->id }}" name="note" rows="2" placeholder="Catatan persetujuan atau poin perbaikan..." class="fb-input text-xs"></textarea>
                                    </div>

                                    <div class="grid grid-cols-2 sm:flex gap-2">
                                        <button type="submit" name="decision" value="publish" class="uiv-btn-primary text-xs py-1.5 px-3.5">
                                            Setujui &amp; Terbitkan
                                        </button>
                                        <button type="submit" name="decision" value="request_revision" class="uiv-btn-secondary text-xs py-1.5 px-3.5">
                                            Minta Revisi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Articles List: Mobile Cards (<768px) + Desktop Table (md:+) -->
        <section class="uiv-card">
            <div class="p-4 sm:p-5 border-b border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ $user->isAdmin() ? 'Daftar Seluruh Naskah Berita' : 'Daftar Naskah Saya' }}
                </h2>

                <div class="scroll-strip sm:flex-wrap">
                    @foreach (['' => 'Semua', 'pending_review' => 'Menunggu Kurasi', 'needs_revision' => 'Perlu Revisi', 'draft' => 'Draf', 'published' => 'Terbit'] as $stKey => $stLabel)
                        <a
                            href="{{ route('dashboard.index', $stKey !== '' ? ['status' => $stKey] : []) }}"
                            class="uiv-pill text-xs py-1 px-2.5 {{ $statusFilter === $stKey ? 'is-active' : '' }}"
                        >
                            {{ $stLabel }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Mobile Responsive Cards -->
            <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($posts as $item)
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-bold text-blue-700 dark:text-blue-400">{{ $item->category->name }}</span>
                            <span class="px-2 py-0.5 rounded font-bold {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : ($item->status === 'needs_revision' ? 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300' : ($item->status === 'pending_review' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300')) }}">
                                {{ $item->statusLabel() }}
                            </span>
                        </div>
                        <a href="{{ route('posts.show', $item) }}" class="font-bold text-slate-900 dark:text-white block leading-snug">
                            {{ $item->title }}
                        </a>
                        <div class="text-xs text-slate-500 dark:text-slate-400">
                            {{ $item->author->name }} — {{ $item->updated_at->translatedFormat('d M Y') }} ({{ $item->views_count }} kunjungan)
                        </div>
                        @if ($item->status === \App\Models\Post::STATUS_REVISION && $item->revision_note)
                            <div class="p-2.5 rounded-lg bg-red-50 dark:bg-red-950/60 border border-red-200 dark:border-red-900 text-xs text-red-700 dark:text-red-300">
                                <strong>Catatan Revisi:</strong> {{ $item->revision_note }}
                            </div>
                        @endif
                        <div class="flex flex-wrap gap-2 pt-1">
                            <a href="{{ route('posts.show', $item) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">Lihat</a>
                            @can('update', $item)
                                <a href="{{ route('editorial.posts.edit', $item) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">Sunting</a>
                            @endcan
                            @can('delete', $item)
                                <form method="POST" action="{{ route('editorial.posts.destroy', $item) }}" onsubmit="return confirm('Hapus naskah artikel ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="uiv-btn-secondary text-xs py-1 px-2.5 text-red-600 dark:text-red-400">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @empty
                    <p class="p-6 text-center text-sm text-slate-500">Belum ada naskah pada status ini.</p>
                @endforelse
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600 dark:text-slate-300">
                    <thead class="text-xs font-bold text-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-slate-300 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th scope="col" class="px-5 py-3">Judul &amp; Catatan</th>
                            <th scope="col" class="px-5 py-3">Rubrik</th>
                            <th scope="col" class="px-5 py-3">Penulis</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($posts as $item)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 align-top">
                                <td class="px-5 py-3.5 max-w-md space-y-1">
                                    <a href="{{ route('posts.show', $item) }}" class="font-bold text-slate-900 dark:text-white hover:text-blue-700 block leading-snug">
                                        {{ $item->title }}
                                    </a>
                                    <div class="flex flex-wrap gap-2 text-xs text-slate-500 dark:text-slate-400">
                                        <span>{{ $item->audienceLabel() }}</span>
                                        <span>({{ $item->reading_time_minutes }} mnt baca, {{ $item->views_count }} kunjungan)</span>
                                        @if ($item->is_featured)
                                            <span class="font-bold text-blue-700 dark:text-blue-400">[Berita Utama]</span>
                                        @endif
                                        @if ($item->is_pinned)
                                            <span class="font-bold text-emerald-700 dark:text-emerald-400">[Disematkan]</span>
                                        @endif
                                    </div>
                                    @if ($item->status === \App\Models\Post::STATUS_REVISION && $item->revision_note)
                                        <div class="mt-2 p-2.5 rounded-lg bg-red-50 dark:bg-red-950/60 border border-red-200 dark:border-red-900 text-xs text-red-700 dark:text-red-300">
                                            <strong>Catatan Revisi Pembina:</strong> {{ $item->revision_note }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-xs font-medium">{{ $item->category->name }}</td>
                                <td class="px-5 py-3.5 text-xs">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $item->author->name }}</div>
                                    <div class="text-slate-500 dark:text-slate-400 tabular-nums-clean">{{ $item->updated_at->translatedFormat('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded text-xs font-bold {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : ($item->status === 'needs_revision' ? 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300' : ($item->status === 'pending_review' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300')) }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('posts.show', $item) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">Lihat</a>
                                        @can('update', $item)
                                            <a href="{{ route('editorial.posts.edit', $item) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">Sunting</a>
                                        @endcan
                                        @can('delete', $item)
                                            <form method="POST" action="{{ route('editorial.posts.destroy', $item) }}" onsubmit="return confirm('Hapus naskah artikel ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="uiv-btn-secondary text-xs py-1 px-2.5 text-red-600 dark:text-red-400">Hapus</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada naskah pada status ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($posts->hasPages())
                <div class="p-4 border-t border-slate-200 dark:border-slate-800">{{ $posts->links() }}</div>
            @endif
        </section>

        <!-- Bottom Grid: Agendas + Audit Log, Categories & User Roles -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <div class="lg:col-span-7 space-y-5">
                <!-- Agendas Management -->
                <section class="uiv-card p-4 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pengelolaan Agenda Sekolah</h2>
                        <a href="{{ route('editorial.agendas.create') }}" class="text-xs font-bold text-blue-700 dark:text-blue-400 hover:underline">Tambah jadwal</a>
                    </div>

                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($agendas as $ag)
                            <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="space-y-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="font-bold {{ $ag->status === 'published' ? 'text-emerald-700 dark:text-emerald-400' : 'text-amber-700 dark:text-amber-400' }}">
                                            {{ $ag->status === 'published' ? 'Tayang' : 'Menunggu Persetujuan' }}
                                        </span>
                                        <span class="tabular-nums-clean text-slate-500 dark:text-slate-400">{{ $ag->starts_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                    </div>
                                    <a href="{{ route('agendas.show', $ag) }}" class="font-bold text-slate-900 dark:text-white hover:text-blue-700 block">
                                        {{ $ag->title }}
                                    </a>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">{{ $ag->location }} ({{ $ag->rsvps_count }} konfirmasi hadir)</div>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                    @if ($user->isAdmin() && $ag->status === \App\Models\Agenda::STATUS_PENDING)
                                        <form method="POST" action="{{ route('editorial.agendas.approve', $ag) }}">
                                            @csrf
                                            <button type="submit" class="uiv-btn-primary text-xs py-1 px-3">Setujui</button>
                                        </form>
                                    @endif
                                    @can('update', $ag)
                                        <a href="{{ route('editorial.agendas.edit', $ag) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">Sunting</a>
                                    @endcan
                                    @can('delete', $ag)
                                        <form method="POST" action="{{ route('editorial.agendas.destroy', $ag) }}" onsubmit="return confirm('Hapus agenda kegiatan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="uiv-btn-secondary text-xs py-1 px-2.5 text-red-600">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 py-4">Belum ada jadwal agenda.</p>
                        @endforelse
                    </div>
                </section>

                <!-- Admin Account Provisioning & User Role Management -->
                @if ($user->isAdmin())
                    <section id="kelola-akun" class="uiv-card p-4 sm:p-6 space-y-5">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Manajemen Akun Guru, Jabatan &amp; Pengguna ({{ $managedUsers->count() }})</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Siswa mendaftar mandiri lewat halaman Daftar Siswa, sedangkan akun khusus Guru, Staf, Pembina, atau Redaktur OSIS ditambahkan langsung oleh Admin di sini.
                            </p>
                        </div>

                        <!-- Create Teacher / Staff / Official Account Form -->
                        <form method="POST" action="{{ route('editorial.users.store') }}" class="p-4 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-3">
                            @csrf
                            <div class="text-xs font-bold text-slate-800 dark:text-slate-200">
                                Tambah Akun Guru / Jabatan Sekolah Baru
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="space-y-1">
                                    <label for="new-user-name" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Nama Lengkap &amp; Gelar</label>
                                    <input id="new-user-name" type="text" name="name" required placeholder="Contoh: Dra. Siti Rahmawati, M.Pd." class="fb-input text-xs py-2">
                                </div>
                                <div class="space-y-1">
                                    <label for="new-user-email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Surel Resmi</label>
                                    <input id="new-user-email" type="email" name="email" required placeholder="siti.rahma@bm3.sch.id" class="fb-input text-xs py-2">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="space-y-1">
                                    <label for="new-user-role" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Peran Akses</label>
                                    <select id="new-user-role" name="role" required class="fb-input text-xs py-2">
                                        <option value="teacher" selected>Guru &amp; Staf Sekolah</option>
                                        <option value="editor">Redaktur OSIS &amp; Jurnalistik</option>
                                        <option value="admin">Admin / Pembina Redaksi</option>
                                        <option value="student">Siswa / Murid</option>
                                    </select>
                                </div>
                                <div class="space-y-1">
                                    <label for="new-user-unit" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Jabatan / Unit / Kelas</label>
                                    <input id="new-user-unit" type="text" name="unit" required placeholder="Contoh: Wakasek Kurikulum / Guru PPLG" class="fb-input text-xs py-2">
                                </div>
                                <div class="space-y-1">
                                    <label for="new-user-password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Kata Sandi Awal</label>
                                    <input id="new-user-password" type="password" name="password" required minlength="8" placeholder="Min. 8 karakter" class="fb-input text-xs py-2">
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="uiv-btn-primary text-xs py-2 px-4">
                                    Tambah Akun
                                </button>
                            </div>
                        </form>

                        <!-- Existing Accounts List -->
                        <div class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach ($managedUsers as $mUser)
                                <div class="py-3 first:pt-0 last:pb-0 flex flex-col gap-2.5 text-xs">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <div class="font-bold text-sm text-slate-900 dark:text-white">{{ $mUser->name }}</div>
                                            <div class="text-slate-500 dark:text-slate-400 truncate">{{ $mUser->email }}</div>
                                        </div>
                                        @if ($mUser->id !== $user->id)
                                            <form method="POST" action="{{ route('editorial.users.destroy', $mUser) }}" onsubmit="return confirm('Hapus akun {{ addslashes($mUser->name) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 dark:text-red-400 font-semibold hover:underline cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="px-2 py-0.5 rounded-md bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200 font-semibold">Akun Aktif</span>
                                        @endif
                                    </div>

                                    <form method="POST" action="{{ route('editorial.users.role', $mUser) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                                        @csrf
                                        @method('PUT')
                                        <div class="sm:col-span-6">
                                            <label for="unit-{{ $mUser->id }}" class="sr-only">Jabatan atau Kelas {{ $mUser->name }}</label>
                                            <input
                                                id="unit-{{ $mUser->id }}"
                                                type="text"
                                                name="unit"
                                                value="{{ $mUser->unit }}"
                                                placeholder="Jabatan / Unit / Kelas"
                                                class="fb-input py-1.5 text-xs"
                                            >
                                        </div>
                                        <div class="sm:col-span-4">
                                            <label for="role-{{ $mUser->id }}" class="sr-only">Peran {{ $mUser->name }}</label>
                                            <select id="role-{{ $mUser->id }}" name="role" class="fb-input py-1.5 text-xs" @disabled($mUser->id === $user->id)>
                                                <option value="student" @selected($mUser->role === 'student')>Siswa / Murid</option>
                                                <option value="editor" @selected($mUser->role === 'editor')>Redaktur OSIS</option>
                                                <option value="teacher" @selected($mUser->role === 'teacher')>Guru &amp; Staf</option>
                                                <option value="admin" @selected($mUser->role === 'admin')>Admin / Pembina</option>
                                            </select>
                                            @if ($mUser->id === $user->id)
                                                <input type="hidden" name="role" value="admin">
                                            @endif
                                        </div>
                                        <div class="sm:col-span-2">
                                            <button type="submit" class="uiv-btn-secondary w-full text-xs py-1.5 px-2.5">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <div class="lg:col-span-5 space-y-5">
                <!-- Audit Trail -->
                <section class="uiv-card p-4 sm:p-5 space-y-3.5">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                        Riwayat Audit Redaksi
                    </h2>
                    <ol class="relative border-s border-slate-200 dark:border-slate-700 ms-2 space-y-3.5 text-xs">
                        @forelse ($recentRevisions as $rev)
                            <li class="ms-4">
                                <div class="absolute w-2 h-2 bg-blue-700 rounded-full mt-1.5 -start-1 border border-white dark:border-gray-900"></div>
                                <div class="flex items-center justify-between gap-2">
                                    <strong class="text-slate-900 dark:text-white">{{ $rev->actor->name }}</strong>
                                    <span class="tabular-nums-clean text-slate-500 dark:text-slate-400">{{ $rev->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-slate-600 dark:text-slate-300 mt-0.5">
                                    Status <em>"{{ \Illuminate\Support\Str::limit($rev->post->title ?? 'Artikel', 44) }}"</em> menjadi <strong class="text-blue-700 dark:text-blue-400">{{ $rev->to_status }}</strong>
                                </p>
                                @if ($rev->note)
                                    <p class="text-slate-500 dark:text-slate-400 italic mt-0.5">"{{ $rev->note }}"</p>
                                @endif
                            </li>
                        @empty
                            <li class="ms-4 text-slate-500">Belum ada riwayat aktivitas.</li>
                        @endforelse
                    </ol>
                </section>

                @if ($user->isAdmin())
                    <section class="uiv-card p-4 sm:p-5 space-y-3.5">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                            Kelola Rubrik Berita
                        </h2>

                        <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                            @foreach ($categories as $cat)
                                <div class="py-2 space-y-1.5">
                                    <form method="POST" action="{{ route('editorial.categories.update', $cat) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <label for="cat-name-{{ $cat->id }}" class="sr-only">Nama rubrik</label>
                                        <input id="cat-name-{{ $cat->id }}" type="text" name="name" value="{{ $cat->name }}" required class="fb-input py-1 px-2 text-xs">
                                        <span class="text-slate-500 dark:text-slate-400 tabular-nums-clean shrink-0">({{ $cat->posts_count }})</span>
                                        <button type="submit" class="uiv-btn-secondary text-xs py-1 px-2 shrink-0">Ubah</button>
                                    </form>
                                    @if ($cat->posts_count === 0)
                                        <form method="POST" action="{{ route('editorial.categories.destroy', $cat) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 font-semibold hover:underline cursor-pointer">Hapus rubrik kosong</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <form method="POST" action="{{ route('editorial.categories.store') }}" class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                            @csrf
                            <input type="text" name="name" required placeholder="Tambah rubrik baru (mis. Info Beasiswa)" class="fb-input text-xs py-1.5">
                            <input type="hidden" name="accent_tone" value="vermilion">
                            <button type="submit" class="uiv-btn-primary w-full text-xs py-2">Tambah Rubrik</button>
                        </form>
                    </section>
                @endif
            </div>
        </div>
    </section>
@endsection

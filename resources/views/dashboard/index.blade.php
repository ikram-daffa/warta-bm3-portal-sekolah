@extends('layouts.app')

@section('title', 'Meja Redaksi & Kurasi — Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-8 space-y-8">
        <!-- Editorial Desk Header -->
        <div class="pb-6 border-b-2 border-rule-strong flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="editorial-tag {{ $user->isAdmin() ? 'editorial-tag-vermilion' : 'editorial-tag-amber' }}">
                        {{ $user->roleLabel() }}
                    </span>
                    @if ($user->unit)
                        <span class="text-xs text-ink-muted">{{ $user->unit }}</span>
                    @endif
                </div>
                <h1 class="font-editorial text-3xl font-bold text-ink">
                    {{ $user->isAdmin() ? 'Meja Kurasi Pembina & Pengelolaan Portal' : 'Ruang Kerja Redaktur Jurnalisme Siswa' }}
                </h1>
                <p class="text-sm text-ink-secondary max-w-2xl">
                    @if ($user->isAdmin())
                        Tinjau kiriman naskah pengurus OSIS dan ekstrakurikuler, berikan catatan revisi terstruktur, kelola sematan edaran resmi, serta atur kalender agenda sekolah.
                    @else
                        Susun draf liputan kegiatan sekolah, ajukan naskah ke meja pembina, pantau catatan revisi, serta usulkan jadwal agenda kegiatan.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('editorial.posts.create') }}" class="btn-press-primary">
                    Tulis Naskah Berita
                </a>
                <a href="{{ route('editorial.agendas.create') }}" class="btn-press-outline">
                    {{ $user->isAdmin() ? 'Tambah Agenda Resmi' : 'Usulkan Agenda' }}
                </a>
            </div>
        </div>

        <!-- Operational Summary Ledger (Restrained editorial counters, not marketing hero metrics) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 border border-rule rounded-[4px] bg-surface divide-y lg:divide-y-0 sm:divide-x divide-rule">
            <div class="p-4 space-y-1">
                <div class="text-xs text-ink-muted">Artikel Terbit</div>
                <div class="tabular-nums-mono text-2xl font-bold text-ink">{{ $summaryCounts['published'] }}</div>
            </div>
            <div class="p-4 space-y-1">
                <div class="text-xs text-ink-muted">Menunggu Kurasi Pembina</div>
                <div class="tabular-nums-mono text-2xl font-bold text-amber">{{ $summaryCounts['pending'] }}</div>
            </div>
            <div class="p-4 space-y-1">
                <div class="text-xs text-ink-muted">Perlu Revisi Penulis</div>
                <div class="tabular-nums-mono text-2xl font-bold text-accent">{{ $summaryCounts['revision'] }}</div>
            </div>
            <div class="p-4 space-y-1">
                <div class="text-xs text-ink-muted">Agenda Sekolah Aktif</div>
                <div class="tabular-nums-mono text-2xl font-bold text-forest">{{ $summaryCounts['upcoming_agendas'] }}</div>
            </div>
        </div>

        <!-- ADMIN ONLY: Pending Review Queue Action Desk -->
        @if ($user->isAdmin() && $pendingQueue->isNotEmpty())
            <section class="p-5 sm:p-6 rounded-[4px] border-2 border-amber bg-surface space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-rule">
                    <div>
                        <h2 class="font-editorial text-xl font-bold text-ink">
                            Antrean Kurasi Naskah Siswa ({{ $pendingQueue->count() }})
                        </h2>
                        <p class="text-xs text-ink-secondary">
                            Periksa isi naskah sebelum menyetujui tayang ke publik atau kirimkan catatan perbaikan kepada penulis.
                        </p>
                    </div>
                </div>

                <div class="divide-y divide-rule">
                    @foreach ($pendingQueue as $pendingPost)
                        <div class="py-4 first:pt-1 last:pb-0 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                            <div class="lg:col-span-6 space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="editorial-tag editorial-tag-amber">Menunggu Kurasi</span>
                                    <span class="editorial-tag">{{ $pendingPost->category->name }}</span>
                                    <span class="text-xs text-ink-muted">
                                        Diajukan {{ $pendingPost->submitted_at?->diffForHumans() }}
                                    </span>
                                </div>
                                <h3 class="font-editorial text-lg font-bold text-ink">
                                    <a href="{{ route('posts.show', $pendingPost) }}" class="hover:text-accent hover:underline underline-offset-4">
                                        {{ $pendingPost->title }}
                                    </a>
                                </h3>
                                <p class="text-sm text-ink-secondary">{{ $pendingPost->excerpt }}</p>
                                <div class="text-xs text-ink-muted">
                                    Penulis: <strong class="text-ink">{{ $pendingPost->author->name }}</strong> ({{ $pendingPost->author->unit }})
                                </div>
                                <div class="pt-1 flex gap-2">
                                    <a href="{{ route('posts.show', $pendingPost) }}" class="btn-press-outline text-xs py-1 px-2.5">
                                        Pratinjau Penuh
                                    </a>
                                    <a href="{{ route('editorial.posts.edit', $pendingPost) }}" class="btn-press-outline text-xs py-1 px-2.5">
                                        Sunting Teks
                                    </a>
                                </div>
                            </div>

                            <div class="lg:col-span-6 p-4 rounded-[4px] border border-rule bg-surface-muted/40">
                                <form method="POST" action="{{ route('editorial.posts.review', $pendingPost) }}" class="space-y-3">
                                    @csrf
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                        <label class="inline-flex items-center gap-2 text-ink cursor-pointer">
                                            <input type="checkbox" name="is_featured" value="1" class="accent-accent">
                                            <span>Jadikan Berita Utama</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 text-ink cursor-pointer">
                                            <input type="checkbox" name="is_pinned" value="1" class="accent-accent">
                                            <span>Sematkan di Edaran</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 text-ink cursor-pointer">
                                            <input type="checkbox" name="is_urgent" value="1" class="accent-accent">
                                            <span>Tandai Siaran Penting</span>
                                        </label>
                                    </div>

                                    <div>
                                        <label for="note-{{ $pendingPost->id }}" class="block text-xs font-semibold text-ink mb-1">
                                            Catatan Kurasi / Instruksi Revisi (wajib diisi jika meminta revisi)
                                        </label>
                                        <textarea
                                            id="note-{{ $pendingPost->id }}"
                                            name="note"
                                            rows="2"
                                            placeholder="Contoh: Data sudah lengkap, siap tayang / Mohon tambahkan jam pelaksanaan..."
                                            class="editorial-input text-xs"
                                        ></textarea>
                                    </div>

                                    <div class="flex flex-wrap gap-2">
                                        <button type="submit" name="decision" value="publish" class="btn-press-primary text-xs py-1.5 px-3.5">
                                            Setujui &amp; Terbitkan
                                        </button>
                                        <button type="submit" name="decision" value="request_revision" class="btn-press-outline text-xs py-1.5 px-3.5">
                                            Kembalikan untuk Revisi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Articles Management Table -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-editorial text-2xl font-bold text-ink">
                    {{ $user->isAdmin() ? 'Daftar Seluruh Naskah Berita' : 'Daftar Naskah Saya' }}
                </h2>

                <div class="flex flex-wrap gap-1.5">
                    @foreach (['' => 'Semua', 'pending_review' => 'Menunggu Kurasi', 'needs_revision' => 'Perlu Revisi', 'draft' => 'Draf', 'published' => 'Terbit'] as $stKey => $stLabel)
                        <a
                            href="{{ route('dashboard.index', $stKey !== '' ? ['status' => $stKey] : []) }}"
                            class="filter-pill text-xs py-1 px-2.5 {{ $statusFilter === $stKey ? 'is-active' : '' }}"
                        >
                            {{ $stLabel }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto rounded-[4px] border border-rule bg-surface">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-rule bg-surface-muted/60 text-xs font-semibold text-ink-secondary">
                            <th class="py-3 px-4">Judul &amp; Catatan Redaksi</th>
                            <th class="py-3 px-4">Rubrik</th>
                            <th class="py-3 px-4">Penulis</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        @forelse ($posts as $item)
                            <tr class="hover:bg-surface-muted/30 align-top">
                                <td class="py-3.5 px-4 max-w-md space-y-1">
                                    <a href="{{ route('posts.show', $item) }}" class="font-editorial font-bold text-ink hover:text-accent block leading-snug">
                                        {{ $item->title }}
                                    </a>
                                    <div class="flex flex-wrap gap-1.5 text-xs text-ink-muted">
                                        <span>{{ $item->audienceLabel() }}</span>
                                        <span>({{ $item->reading_time_minutes }} menit baca, {{ $item->views_count }} kunjungan)</span>
                                        @if ($item->is_featured)
                                            <span class="text-accent font-semibold">[Berita Utama]</span>
                                        @endif
                                        @if ($item->is_pinned)
                                            <span class="text-forest font-semibold">[Disematkan]</span>
                                        @endif
                                    </div>
                                    @if ($item->status === \App\Models\Post::STATUS_REVISION && $item->revision_note)
                                        <div class="mt-2 p-2.5 rounded-[3px] border border-accent bg-accent-soft text-xs text-accent">
                                            <strong>Catatan Revisi Pembina:</strong> {{ $item->revision_note }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-xs text-ink-secondary">
                                    {{ $item->category->name }}
                                </td>
                                <td class="py-3.5 px-4 text-xs text-ink-secondary">
                                    <div class="font-semibold text-ink">{{ $item->author->name }}</div>
                                    <div class="text-ink-muted tabular-nums-mono">{{ $item->updated_at->translatedFormat('d M Y, H:i') }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="editorial-tag {{ $item->status === 'published' ? 'editorial-tag-forest' : ($item->status === 'needs_revision' ? 'editorial-tag-vermilion' : ($item->status === 'pending_review' ? 'editorial-tag-amber' : '')) }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('posts.show', $item) }}" class="btn-press-outline text-xs py-1 px-2.5">
                                            Lihat
                                        </a>
                                        @can('update', $item)
                                            <a href="{{ route('editorial.posts.edit', $item) }}" class="btn-press-outline text-xs py-1 px-2.5">
                                                Sunting
                                            </a>
                                        @endcan
                                        @can('delete', $item)
                                            <form method="POST" action="{{ route('editorial.posts.destroy', $item) }}" onsubmit="return confirm('Hapus naskah artikel ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-press-outline text-xs py-1 px-2.5 text-accent">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 px-4 text-center text-sm text-ink-muted">
                                    Belum ada naskah pada status ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($posts->hasPages())
                <div>{{ $posts->links() }}</div>
            @endif
        </section>

        <!-- Bottom Two-Column Operational Grid: Agendas + Audit Log / Rubrik Manager -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start pt-4">
            <!-- School Agendas Management (7 cols) -->
            <section class="lg:col-span-7 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="font-editorial text-xl font-bold text-ink">Pengelolaan Agenda Sekolah</h2>
                    <a href="{{ route('editorial.agendas.create') }}" class="text-xs font-semibold text-accent hover:underline underline-offset-4">
                        Tambah jadwal baru
                    </a>
                </div>

                <div class="rounded-[4px] border border-rule bg-surface divide-y divide-rule">
                    @forelse ($agendas as $ag)
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="editorial-tag {{ $ag->status === 'published' ? 'editorial-tag-forest' : 'editorial-tag-amber' }}">
                                        {{ $ag->status === 'published' ? 'Tayang' : 'Menunggu Persetujuan' }}
                                    </span>
                                    <span class="text-xs tabular-nums-mono text-ink-muted">
                                        {{ $ag->starts_at->translatedFormat('d M Y, H:i') }} WIB
                                    </span>
                                </div>
                                <a href="{{ route('agendas.show', $ag) }}" class="font-editorial font-bold text-ink hover:text-accent block">
                                    {{ $ag->title }}
                                </a>
                                <div class="text-xs text-ink-muted">
                                    {{ $ag->location }} — {{ $ag->rsvps_count }} konfirmasi hadir
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                @if ($user->isAdmin() && $ag->status === \App\Models\Agenda::STATUS_PENDING)
                                    <form method="POST" action="{{ route('editorial.agendas.approve', $ag) }}">
                                        @csrf
                                        <button type="submit" class="btn-press-primary text-xs py-1 px-2.5">Setujui</button>
                                    </form>
                                @endif
                                @can('update', $ag)
                                    <a href="{{ route('editorial.agendas.edit', $ag) }}" class="btn-press-outline text-xs py-1 px-2.5">Sunting</a>
                                @endcan
                                @can('delete', $ag)
                                    <form method="POST" action="{{ route('editorial.agendas.destroy', $ag) }}" onsubmit="return confirm('Hapus agenda kegiatan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-press-outline text-xs py-1 px-2.5 text-accent">Hapus</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <p class="p-6 text-sm text-ink-muted">Belum ada jadwal agenda yang dikelola.</p>
                    @endforelse
                </div>
            </section>

            <!-- Audit Log & Admin Category Manager (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Editorial Audit Trail -->
                <section class="p-5 rounded-[4px] border border-rule bg-surface space-y-3">
                    <h2 class="font-editorial text-lg font-bold text-ink pb-2 border-b border-rule">
                        Jejak Audit Aktivitas Redaksi
                    </h2>
                    <div class="divide-y divide-rule text-xs">
                        @forelse ($recentRevisions as $rev)
                            <div class="py-2.5 first:pt-0 last:pb-0 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <strong class="text-ink">{{ $rev->actor->name }}</strong>
                                    <span class="tabular-nums-mono text-ink-muted">{{ $rev->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="text-ink-secondary">
                                    Status naskah <em>"{{ \Illuminate\Support\Str::limit($rev->post->title ?? 'Artikel', 48) }}"</em>
                                    diubah ke <strong class="text-ink">{{ $rev->to_status }}</strong>.
                                </div>
                                @if ($rev->note)
                                    <div class="text-ink-muted italic">"{{ $rev->note }}"</div>
                                @endif
                            </div>
                        @empty
                            <p class="text-ink-muted py-2">Belum ada riwayat aktivitas.</p>
                        @endforelse
                    </div>
                </section>

                <!-- Admin Rubrik Manager -->
                @if ($user->isAdmin())
                    <section class="p-5 rounded-[4px] border border-rule bg-surface space-y-4">
                        <h2 class="font-editorial text-lg font-bold text-ink pb-2 border-b border-rule">
                            Kelola Rubrik Berita
                        </h2>

                        <div class="divide-y divide-rule text-xs">
                            @foreach ($categories as $cat)
                                <div class="py-2 flex items-center justify-between gap-2">
                                    <div>
                                        <span class="font-semibold text-ink">{{ $cat->name }}</span>
                                        <span class="text-ink-muted tabular-nums-mono">({{ $cat->posts_count }} artikel)</span>
                                    </div>
                                    @if ($cat->posts_count === 0)
                                        <form method="POST" action="{{ route('editorial.categories.destroy', $cat) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-accent hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <form method="POST" action="{{ route('editorial.categories.store') }}" class="pt-3 border-t border-rule space-y-2.5">
                            @csrf
                            <div class="text-xs font-semibold text-ink">Tambah Rubrik Baru</div>
                            <input type="text" name="name" required placeholder="Nama rubrik (mis. Info Beasiswa)" class="editorial-input text-xs py-1.5">
                            <div class="flex gap-2">
                                <select name="accent_tone" class="editorial-input text-xs py-1.5">
                                    <option value="vermilion">Aksen Merah Bata</option>
                                    <option value="forest">Aksen Hijau Akademik</option>
                                    <option value="amber">Aksen Kuning Keemasan</option>
                                    <option value="ink">Aksen Tinta Klasik</option>
                                </select>
                                <button type="submit" class="btn-press-ink text-xs py-1.5 px-3 shrink-0">Tambah</button>
                            </div>
                        </form>
                    </section>
                @endif
            </div>
        </div>
    </section>
@endsection

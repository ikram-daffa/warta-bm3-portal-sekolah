@extends('layouts.app')

@section('title', 'Meja Redaksi & Kurasi — Warta BM3')

@section('content')
    <section class="portal-container pt-8 space-y-8">
        <!-- Flowbite Dashboard Hero Banner -->
        <div class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold {{ $user->isAdmin() ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200' }}">
                        {{ $user->roleLabel() }}
                    </span>
                    @if ($user->unit)
                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ $user->unit }}</span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                    {{ $user->isAdmin() ? 'Meja Kurasi Pembina & Pengelolaan Portal' : 'Dasbor Redaktur Jurnalisme Siswa' }}
                </h1>
                <p class="text-sm text-slate-600 dark:text-slate-400 max-w-2xl">
                    @if ($user->isAdmin())
                        Kurasi kiriman naskah pengurus OSIS dan ekstrakurikuler, berikan catatan revisi, sematkan edaran penting, serta kelola agenda sekolah.
                    @else
                        Tulis draf liputan kegiatan sekolah, ajukan ke pembina, pantau catatan revisi, serta usulkan jadwal agenda kegiatan.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('editorial.posts.create') }}" class="uiv-btn-primary">
                    <span>Tulis Naskah Berita</span>
                </a>
                <a href="{{ route('editorial.agendas.create') }}" class="uiv-btn-secondary">
                    {{ $user->isAdmin() ? 'Tambah Agenda Resmi' : 'Usulkan Agenda' }}
                </a>
            </div>
        </div>

        <!-- Flowbite KPI Stat Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="uiv-card p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
                <div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">Artikel Terbit</div>
                    <div class="tabular-nums-mono text-2xl font-bold text-slate-900 dark:text-white">{{ $summaryCounts['published'] }}</div>
                </div>
            </div>

            <div class="uiv-card p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-950/70 dark:text-amber-300 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </span>
                <div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">Menunggu Kurasi</div>
                    <div class="tabular-nums-mono text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $summaryCounts['pending'] }}</div>
                </div>
            </div>

            <div class="uiv-card p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-red-100 text-red-700 dark:bg-red-950/70 dark:text-red-300 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </span>
                <div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">Perlu Revisi</div>
                    <div class="tabular-nums-mono text-2xl font-bold text-red-600 dark:text-red-400">{{ $summaryCounts['revision'] }}</div>
                </div>
            </div>

            <div class="uiv-card p-5 flex items-center gap-4">
                <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                </span>
                <div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">Agenda Aktif</div>
                    <div class="tabular-nums-mono text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $summaryCounts['upcoming_agendas'] }}</div>
                </div>
            </div>
        </div>

        <!-- ADMIN ONLY: Pending Curation Queue -->
        @if ($user->isAdmin() && $pendingQueue->isNotEmpty())
            <section class="p-6 rounded-2xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-300 dark:border-amber-800 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                        Antrean Kurasi Naskah Siswa ({{ $pendingQueue->count() }})
                    </h2>
                    <p class="text-xs text-slate-600 dark:text-slate-300">
                        Periksa naskah sebelum menyetujui tayang ke publik atau kirimkan catatan revisi kepada penulis.
                    </p>
                </div>

                <div class="space-y-4">
                    @foreach ($pendingQueue as $pendingPost)
                        <div class="p-5 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                            <div class="lg:col-span-6 space-y-2.5">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="px-2.5 py-0.5 rounded-full font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200">Menunggu Kurasi</span>
                                    <span class="px-2.5 py-0.5 rounded-full font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $pendingPost->category->name }}</span>
                                    <span class="text-slate-500 dark:text-slate-400">{{ $pendingPost->submitted_at?->diffForHumans() }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                                    <a href="{{ route('posts.show', $pendingPost) }}" class="hover:text-blue-600">{{ $pendingPost->title }}</a>
                                </h3>
                                <p class="text-sm text-slate-600 dark:text-slate-400">{{ $pendingPost->excerpt }}</p>
                                <div class="text-xs text-slate-500">
                                    Penulis: <strong class="text-slate-800 dark:text-slate-200">{{ $pendingPost->author->name }}</strong> ({{ $pendingPost->author->unit }})
                                </div>
                                <div class="pt-1 flex gap-2">
                                    <a href="{{ route('posts.show', $pendingPost) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Pratinjau</a>
                                    <a href="{{ route('editorial.posts.edit', $pendingPost) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Sunting</a>
                                </div>
                            </div>

                            <div class="lg:col-span-6 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700">
                                <form method="POST" action="{{ route('editorial.posts.review', $pendingPost) }}" class="space-y-3">
                                    @csrf
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs font-medium text-slate-700 dark:text-slate-300">
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="is_featured" value="1" class="rounded text-blue-600">
                                            <span>Berita Utama</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="is_pinned" value="1" class="rounded text-blue-600">
                                            <span>Sematkan Edaran</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 cursor-pointer">
                                            <input type="checkbox" name="is_urgent" value="1" class="rounded text-blue-600">
                                            <span>Siaran Penting</span>
                                        </label>
                                    </div>

                                    <div>
                                        <label for="note-{{ $pendingPost->id }}" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                                            Catatan Kurasi / Instruksi Revisi (wajib diisi jika minta revisi)
                                        </label>
                                        <textarea id="note-{{ $pendingPost->id }}" name="note" rows="2" placeholder="Tulis catatan persetujuan atau poin revisi..." class="fb-input text-xs"></textarea>
                                    </div>

                                    <div class="flex flex-wrap gap-2">
                                        <button type="submit" name="decision" value="publish" class="uiv-btn-primary text-xs py-2 px-4">
                                            Setujui &amp; Terbitkan
                                        </button>
                                        <button type="submit" name="decision" value="request_revision" class="uiv-btn-secondary text-xs py-2 px-4">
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

        <!-- Flowbite Data Table for Posts -->
        <section class="rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ $user->isAdmin() ? 'Daftar Seluruh Naskah Berita' : 'Daftar Naskah Saya' }}
                </h2>

                <div class="flex flex-wrap gap-1.5">
                    @foreach (['' => 'Semua', 'pending_review' => 'Menunggu Kurasi', 'needs_revision' => 'Perlu Revisi', 'draft' => 'Draf', 'published' => 'Terbit'] as $stKey => $stLabel)
                        <a
                            href="{{ route('dashboard.index', $stKey !== '' ? ['status' => $stKey] : []) }}"
                            class="uiv-pill text-xs py-1 px-3 {{ $statusFilter === $stKey ? 'is-active' : '' }}"
                        >
                            {{ $stLabel }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600 dark:text-slate-300">
                    <thead class="text-xs font-bold text-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-slate-300 border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">Judul &amp; Catatan Redaksi</th>
                            <th scope="col" class="px-5 py-3.5">Rubrik</th>
                            <th scope="col" class="px-5 py-3.5">Penulis</th>
                            <th scope="col" class="px-5 py-3.5">Status</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($posts as $item)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 align-top">
                                <td class="px-5 py-4 max-w-md space-y-1">
                                    <a href="{{ route('posts.show', $item) }}" class="font-bold text-slate-900 dark:text-white hover:text-blue-600 block leading-snug">
                                        {{ $item->title }}
                                    </a>
                                    <div class="flex flex-wrap gap-2 text-xs text-slate-500">
                                        <span>{{ $item->audienceLabel() }}</span>
                                        <span>· {{ $item->reading_time_minutes }} mnt baca ({{ $item->views_count }} kunjungan)</span>
                                        @if ($item->is_featured)
                                            <span class="font-bold text-blue-600 dark:text-blue-400">[Berita Utama]</span>
                                        @endif
                                        @if ($item->is_pinned)
                                            <span class="font-bold text-emerald-600 dark:text-emerald-400">[Disematkan]</span>
                                        @endif
                                    </div>
                                    @if ($item->status === \App\Models\Post::STATUS_REVISION && $item->revision_note)
                                        <div class="mt-2 p-3 rounded-xl bg-red-50 dark:bg-red-950/60 border border-red-200 dark:border-red-900 text-xs text-red-700 dark:text-red-300">
                                            <strong>Catatan Revisi Pembina:</strong> {{ $item->revision_note }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs font-medium">{{ $item->category->name }}</td>
                                <td class="px-5 py-4 text-xs">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $item->author->name }}</div>
                                    <div class="text-slate-500 dark:text-slate-400 tabular-nums-mono">{{ $item->updated_at->translatedFormat('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : ($item->status === 'needs_revision' ? 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300' : ($item->status === 'pending_review' ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300')) }}">
                                        {{ $item->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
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
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada naskah pada status ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($posts->hasPages())
                <div class="p-4 border-t border-slate-200 dark:border-slate-800">{{ $posts->links() }}</div>
            @endif
        </section>

        <!-- Bottom Grid: Agendas + Audit Log & Category Manager -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pengelolaan Agenda Sekolah</h2>
                    <a href="{{ route('editorial.agendas.create') }}" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline">Tambah jadwal</a>
                </div>

                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($agendas as $ag)
                        <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="space-y-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="px-2.5 py-0.5 rounded-full font-bold {{ $ag->status === 'published' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' }}">
                                        {{ $ag->status === 'published' ? 'Tayang' : 'Menunggu Persetujuan' }}
                                    </span>
                                    <span class="tabular-nums-mono text-slate-500">{{ $ag->starts_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                <a href="{{ route('agendas.show', $ag) }}" class="font-bold text-slate-900 dark:text-white hover:text-blue-600 block">
                                    {{ $ag->title }}
                                </a>
                                <div class="text-xs text-slate-500">{{ $ag->location }} · {{ $ag->rsvps_count }} konfirmasi hadir</div>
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

            <div class="lg:col-span-5 space-y-6">
                <!-- Flowbite Vertical Timeline for Editorial Audit Trail -->
                <section class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                        Linimasa Audit Redaksi
                    </h2>
                    <ol class="relative border-s border-slate-200 dark:border-slate-700 ms-2 space-y-4 text-xs">
                        @forelse ($recentRevisions as $rev)
                            <li class="ms-4">
                                <div class="absolute w-2.5 h-2.5 bg-blue-600 rounded-full mt-1 -start-1.5 border border-white dark:border-gray-900"></div>
                                <div class="flex items-center justify-between gap-2">
                                    <strong class="text-slate-900 dark:text-white">{{ $rev->actor->name }}</strong>
                                    <span class="tabular-nums-mono text-slate-500 dark:text-slate-400">{{ $rev->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-slate-600 dark:text-slate-300 mt-0.5">
                                    Mengubah <em>"{{ \Illuminate\Support\Str::limit($rev->post->title ?? 'Artikel', 44) }}"</em> ke <strong class="text-blue-600 dark:text-blue-400">{{ $rev->to_status }}</strong>
                                </p>
                                @if ($rev->note)
                                    <p class="text-slate-500 italic mt-0.5">"{{ $rev->note }}"</p>
                                @endif
                            </li>
                        @empty
                            <li class="ms-4 text-slate-500">Belum ada riwayat aktivitas.</li>
                        @endforelse
                    </ol>
                </section>

                @if ($user->isAdmin())
                    <section class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                            Kelola Rubrik Berita
                        </h2>

                        <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                            @foreach ($categories as $cat)
                                <div class="py-2 flex items-center justify-between gap-2">
                                    <div>
                                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $cat->name }}</span>
                                        <span class="text-slate-500 dark:text-slate-400 tabular-nums-mono">({{ $cat->posts_count }})</span>
                                    </div>
                                    @if ($cat->posts_count === 0)
                                        <form method="POST" action="{{ route('editorial.categories.destroy', $cat) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 font-semibold hover:underline cursor-pointer">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <form method="POST" action="{{ route('editorial.categories.store') }}" class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2.5">
                            @csrf
                            <input type="text" name="name" required placeholder="Nama rubrik baru (mis. Info Beasiswa)" class="fb-input text-xs py-2">
                            <input type="hidden" name="accent_tone" value="vermilion">
                            <button type="submit" class="uiv-btn-primary w-full justify-center text-xs py-2">Tambah Rubrik</button>
                        </form>
                    </section>
                @endif
            </div>
        </div>
    </section>
@endsection

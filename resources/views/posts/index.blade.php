@extends('layouts.app')

@section('title', 'Arsip Berita & Edaran — Warta BM3')

@section('content')
    <section class="portal-container pt-5 sm:pt-7 space-y-6">
        <div class="uiv-card p-4 sm:p-6 space-y-4">
            <div class="max-w-3xl space-y-1">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-slate-900 dark:text-white">
                    Arsip Berita, Liputan Prestasi &amp; Edaran Resmi
                </h1>
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    Telusuri publikasi kurikulum, liputan kompetisi siswa, dan kegiatan ekstrakurikuler SMK Bina Mandiri Multimedia.
                </p>
            </div>

            <form
                method="GET"
                action="{{ route('posts.index') }}"
                data-live-filter
                data-live-target="archive-results-box"
                class="pt-4 border-t border-slate-100 dark:border-slate-800 space-y-3"
            >
                <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                <input type="hidden" name="audiens" value="{{ $selectedAudience }}">

                <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5">
                    <div class="md:col-span-8 relative">
                        <label for="archive-q" class="sr-only">Kata kunci pencarian</label>
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-slate-400">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input
                            id="archive-q"
                            type="search"
                            name="q"
                            value="{{ $searchQuery }}"
                            placeholder="Ketik judul berita, jurusan (PPLG, DKV, TJKT, BCF), atau topik..."
                            class="fb-input ps-9"
                        >
                    </div>
                    <div class="md:col-span-4 flex gap-2">
                        <label for="archive-sort" class="sr-only">Urutkan berita</label>
                        <select id="archive-sort" name="urut" class="fb-input">
                            <option value="terbaru" @selected($sortBy === 'terbaru')>Terbaru Terbit</option>
                            <option value="populer" @selected($sortBy === 'populer')>Paling Banyak Dibaca</option>
                        </select>
                        <noscript>
                            <button type="submit" class="uiv-btn-primary">Cari</button>
                        </noscript>
                    </div>
                </div>

                <div class="scroll-strip -mx-4 px-4 md:mx-0 md:px-0 md:flex-wrap pb-0.5">
                    <button
                        type="button"
                        data-filter-set
                        data-filter-field="kategori"
                        data-filter-value=""
                        aria-pressed="{{ $selectedCategory === '' ? 'true' : 'false' }}"
                        class="uiv-pill {{ $selectedCategory === '' ? 'is-active' : '' }}"
                    >
                        Semua Rubrik
                    </button>
                    @foreach ($categories as $category)
                        <button
                            type="button"
                            data-filter-set
                            data-filter-field="kategori"
                            data-filter-value="{{ $category->slug }}"
                            aria-pressed="{{ $selectedCategory === $category->slug ? 'true' : 'false' }}"
                            class="uiv-pill {{ $selectedCategory === $category->slug ? 'is-active' : '' }}"
                        >
                            <span>{{ $category->name }}</span>
                            <span class="tabular-nums-clean text-xs opacity-75">({{ $category->published_posts_count }})</span>
                        </button>
                    @endforeach
                </div>

                <div class="scroll-strip -mx-4 px-4 md:mx-0 md:px-0 md:flex-wrap">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 shrink-0 mr-1">Sasaran:</span>
                    @foreach (['all' => 'Semua Warga', 'students' => 'Siswa', 'teachers' => 'Guru & Staf', 'parents' => 'Wali Murid'] as $audKey => $audName)
                        <button
                            type="button"
                            data-filter-set
                            data-filter-field="audiens"
                            data-filter-value="{{ $audKey }}"
                            aria-pressed="{{ $selectedAudience === $audKey ? 'true' : 'false' }}"
                            class="uiv-pill text-xs py-1 px-2.5 {{ $selectedAudience === $audKey ? 'is-active' : '' }}"
                        >
                            {{ $audName }}
                        </button>
                    @endforeach
                </div>
            </form>
        </div>

        <div id="archive-results-box" class="transition-opacity duration-150">
            @fragment('archive-results')
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                    <span>Ditemukan <strong class="text-slate-900 dark:text-white tabular-nums-clean">{{ $posts->total() }}</strong> artikel terpublikasi</span>
                    @if ($selectedCategory !== '' || $selectedAudience !== 'all' || $searchQuery !== '')
                        <a href="{{ route('posts.index') }}" data-live-reset class="font-bold text-blue-700 dark:text-blue-400 hover:underline">
                            Atur ulang filter
                        </a>
                    @endif
                </div>

                @if ($posts->isEmpty())
                    <div class="p-10 uiv-card text-center space-y-2.5">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">Tidak ditemukan artikel pada kriteria ini</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Silakan ubah kata kunci pencarian atau pilih rubrik lainnya.</p>
                        <a href="{{ route('posts.index') }}" data-live-reset class="uiv-btn-secondary text-xs">Reset Pencarian</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($posts as $post)
                            <article class="uiv-card flex flex-col justify-between">
                                <div>
                                    <a href="{{ route('posts.show', $post) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-slate-800 border-b border-slate-100 dark:border-slate-800">
                                        <img
                                            src="{{ $post->coverUrl() }}"
                                            alt="{{ $post->title }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover"
                                        >
                                    </a>
                                    <div class="p-4 space-y-2">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-bold text-blue-700 dark:text-blue-400">{{ $post->category->name }}</span>
                                            <span class="tabular-nums-clean text-slate-500 dark:text-slate-400">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <h2 class="text-base sm:text-lg font-bold leading-snug text-slate-900 dark:text-white">
                                            <a href="{{ route('posts.show', $post) }}" class="hover:text-blue-700 dark:hover:text-blue-400">{{ $post->title }}</a>
                                        </h2>
                                        <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-2">
                                            {{ $post->excerpt }}
                                        </p>
                                    </div>
                                </div>

                                <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                    <span class="truncate">{{ $post->author->name }}</span>
                                    <span class="tabular-nums-clean shrink-0">{{ $post->reading_time_minutes }} mnt ({{ $post->views_count }} baca)</span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($posts->hasPages())
                        <div class="pt-6">
                            {{ $posts->links() }}
                        </div>
                    @endif
                @endif
            @endfragment
        </div>
    </section>
@endsection

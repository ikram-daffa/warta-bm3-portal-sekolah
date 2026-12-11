@extends('layouts.app')

@section('title', 'Arsip Berita & Edaran — Warta BM3')

@section('content')
    <section class="portal-container pt-8">
        <!-- Flowbite Filter & Search Header Card -->
        <div class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-6">
            <div class="max-w-3xl space-y-2">
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                    Arsip Berita, Liputan Prestasi &amp; Edaran Resmi
                </h1>
                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400">
                    Telusuri seluruh publikasi kurikulum, liputan kompetisi siswa, dan kegiatan ekstrakurikuler SMK Bina Mandiri Multimedia.
                </p>
            </div>

            <form
                method="GET"
                action="{{ route('posts.index') }}"
                data-live-filter
                data-live-target="archive-results-box"
                class="pt-5 border-t border-slate-100 dark:border-slate-800 space-y-4"
            >
                <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                <input type="hidden" name="audiens" value="{{ $selectedAudience }}">

                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-8 relative">
                        <label for="archive-q" class="sr-only">Kata kunci pencarian</label>
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5 text-slate-400">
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
                            class="fb-input ps-10"
                        >
                    </div>
                    <div class="md:col-span-4 flex gap-2">
                        <label for="archive-sort" class="sr-only">Urutkan berita</label>
                        <select id="archive-sort" name="urut" class="fb-input">
                            <option value="terbaru" @selected($sortBy === 'terbaru')>Urutkan: Terbaru Terbit</option>
                            <option value="populer" @selected($sortBy === 'populer')>Urutkan: Paling Populer</option>
                        </select>
                        <noscript>
                            <button type="submit" class="uiv-btn-primary">Cari</button>
                        </noscript>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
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
                            <span class="tabular-nums-mono text-xs opacity-80">({{ $category->published_posts_count }})</span>
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 mr-1">Sasaran:</span>
                    @foreach (['all' => 'Semua Warga', 'students' => 'Siswa', 'teachers' => 'Guru & Staf', 'parents' => 'Wali Murid'] as $audKey => $audName)
                        <button
                            type="button"
                            data-filter-set
                            data-filter-field="audiens"
                            data-filter-value="{{ $audKey }}"
                            aria-pressed="{{ $selectedAudience === $audKey ? 'true' : 'false' }}"
                            class="uiv-pill text-xs py-1 px-3 {{ $selectedAudience === $audKey ? 'is-active' : '' }}"
                        >
                            {{ $audName }}
                        </button>
                    @endforeach
                </div>
            </form>
        </div>

        <!-- Results Grid -->
        <div id="archive-results-box" class="pt-7 transition-opacity duration-150">
            @fragment('archive-results')
                <div class="mb-5 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                    <span>Ditemukan <strong class="text-slate-900 dark:text-white tabular-nums-mono">{{ $posts->total() }}</strong> artikel terpublikasi</span>
                    @if ($selectedCategory !== '' || $selectedAudience !== 'all' || $searchQuery !== '')
                        <a href="{{ route('posts.index') }}" data-live-reset class="font-bold text-blue-600 dark:text-blue-400 hover:underline">
                            Reset semua filter
                        </a>
                    @endif
                </div>

                @if ($posts->isEmpty())
                    <div class="p-12 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 text-center space-y-3">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Tidak ditemukan artikel pada kriteria ini</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Silakan ubah kata kunci pencarian atau pilih kategori lainnya.</p>
                        <a href="{{ route('posts.index') }}" data-live-reset class="uiv-btn-secondary text-xs">Reset Pencarian</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($posts as $post)
                            <article class="uiv-card flex flex-col justify-between group">
                                <div>
                                    <a href="{{ route('posts.show', $post) }}" class="relative block aspect-video overflow-hidden bg-slate-100 dark:bg-slate-800">
                                        <img
                                            src="{{ $post->coverUrl() }}"
                                            alt="{{ $post->title }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        >
                                        <span class="absolute top-3 start-3 px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-900/80 text-white backdrop-blur-xs">
                                            {{ $post->category->name }}
                                        </span>
                                        <span class="absolute bottom-3 end-3 px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-900/80 text-slate-100 backdrop-blur-xs">
                                            {{ $post->reading_time_minutes }} mnt baca
                                        </span>
                                    </a>
                                    <div class="p-5 space-y-2.5">
                                        <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                            <span class="font-semibold text-blue-600 dark:text-blue-400">{{ $post->audienceLabel() }}</span>
                                            <span class="tabular-nums-mono">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <h2 class="text-lg font-bold leading-snug text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors line-clamp-2">
                                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                        </h2>
                                        <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-2">
                                            {{ $post->excerpt }}
                                        </p>
                                    </div>
                                </div>

                                <div class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/40 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                    <span class="font-semibold text-slate-700 dark:text-slate-300 truncate">{{ $post->author->name }}</span>
                                    <span class="tabular-nums-mono shrink-0">{{ $post->views_count }} dibaca</span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($posts->hasPages())
                        <div class="pt-8">
                            {{ $posts->links() }}
                        </div>
                    @endif
                @endif
            @endfragment
        </div>
    </section>
@endsection

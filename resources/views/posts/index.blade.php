@extends('layouts.app')

@section('title', 'Berita & Edaran — Warta BM3')

@section('content')
    <section class="portal-container pt-6 sm:pt-9 space-y-7">
        <div class="space-y-5">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="max-w-2xl space-y-1.5">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-white">
                        Berita &amp; Edaran Sekolah
                    </h1>
                    <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
                        Publikasi akademik, liputan prestasi siswa, dan kegiatan jurusan SMK Bina Mandiri Multimedia.
                    </p>
                </div>
            </div>

            <form
                method="GET"
                action="{{ route('posts.index') }}"
                data-live-filter
                data-live-target="archive-results-box"
                class="space-y-4"
            >
                <input type="hidden" name="kategori" value="{{ $selectedCategory }}">

                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-9 relative">
                        <label for="archive-q" class="sr-only">Kata kunci pencarian</label>
                        <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-zinc-400">
                            <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input
                            id="archive-q"
                            type="search"
                            name="q"
                            value="{{ $searchQuery }}"
                            placeholder="Cari judul berita, jurusan (PPLG, DKV, TJKT, BCF), atau topik..."
                            class="fb-input ps-9 bg-zinc-50 dark:bg-zinc-900"
                        >
                    </div>
                    <div class="md:col-span-3 flex gap-2">
                        <label for="archive-sort" class="sr-only">Urutkan berita</label>
                        <select id="archive-sort" name="urut" class="fb-input bg-zinc-50 dark:bg-zinc-900">
                            <option value="terbaru" @selected($sortBy === 'terbaru')>Terbaru Terbit</option>
                            <option value="populer" @selected($sortBy === 'populer')>Terpopuler</option>
                        </select>
                        <noscript>
                            <button type="submit" class="uiv-btn-primary">Cari</button>
                        </noscript>
                    </div>
                </div>

                <!-- Underline Category Tabs -->
                <div class="scroll-strip -mx-4 px-4 md:mx-0 md:px-0 border-b border-zinc-200 dark:border-zinc-800">
                    <button
                        type="button"
                        data-filter-set
                        data-filter-field="kategori"
                        data-filter-value=""
                        aria-pressed="{{ $selectedCategory === '' ? 'true' : 'false' }}"
                        class="editorial-tab {{ $selectedCategory === '' ? 'is-active' : '' }}"
                    >
                        Semua
                    </button>
                    @foreach ($categories as $category)
                        <button
                            type="button"
                            data-filter-set
                            data-filter-field="kategori"
                            data-filter-value="{{ $category->slug }}"
                            aria-pressed="{{ $selectedCategory === $category->slug ? 'true' : 'false' }}"
                            class="editorial-tab {{ $selectedCategory === $category->slug ? 'is-active' : '' }}"
                        >
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </form>
        </div>

        <div id="archive-results-box" class="transition-opacity duration-150">
            @fragment('archive-results')
                <div class="mb-6 flex flex-wrap items-center justify-between gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                    <span>Menampilkan <strong class="text-zinc-950 dark:text-white tabular-nums-clean">{{ $posts->total() }}</strong> artikel</span>
                    @if ($selectedCategory !== '' || $searchQuery !== '')
                        <a href="{{ route('posts.index') }}" data-live-reset class="font-semibold text-zinc-900 dark:text-white hover:underline">
                            Atur ulang filter
                        </a>
                    @endif
                </div>

                @if ($posts->isEmpty())
                    <div class="py-12 text-center space-y-3">
                        <h2 class="text-lg font-bold text-zinc-950 dark:text-white">Belum ada artikel pada pencarian ini</h2>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Coba kata kunci lain atau pilih rubrik lainnya.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-7 gap-y-10">
                        @foreach ($posts as $post)
                            <article class="group flex flex-col">
                                <a href="{{ route('posts.show', $post) }}" class="block editorial-photo aspect-[16/10] mb-3.5">
                                    <img
                                        src="{{ $post->coverUrl() }}"
                                        alt="{{ $post->title }}"
                                        loading="lazy"
                                    >
                                </a>

                                <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                                    <span class="font-semibold {{ $post->is_urgent ? 'text-amber-700 dark:text-amber-400' : 'text-teal-700 dark:text-teal-400' }}">
                                        {{ $post->is_urgent ? 'Edaran Resmi' : $post->category->name }}
                                    </span>
                                    <span class="tabular-nums-clean text-zinc-500 dark:text-zinc-400 shrink-0">
                                        {{ $post->published_at?->translatedFormat('d M Y') }}
                                    </span>
                                </div>

                                <h2 class="text-base sm:text-[1.08rem] font-bold text-zinc-950 dark:text-white leading-snug tracking-[-0.015em]">
                                    <a href="{{ route('posts.show', $post) }}" class="hover:text-teal-700 dark:hover:text-teal-300 transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed line-clamp-2 mt-1.5">
                                    {{ $post->excerpt }}
                                </p>

                                <div class="mt-3 flex items-center justify-between text-xs text-zinc-500 dark:text-zinc-400">
                                    <span class="truncate">{{ $post->author->name }}</span>
                                    <span class="tabular-nums-clean shrink-0">{{ $post->reading_time_minutes }} menit baca</span>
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

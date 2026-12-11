@extends('layouts.app')

@section('title', 'Arsip Berita & Buletin — Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-8 pb-6 border-b-2 border-rule-strong">
        <div class="max-w-3xl space-y-2">
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-ink">
                Indeks Arsip Berita &amp; Edaran Sekolah
            </h1>
            <p class="text-base text-ink-secondary">
                Telusuri seluruh publikasi resmi kurikulum, liputan prestasi siswa, hingga dokumentasi kegiatan ekstrakurikuler SMK Bina Mandiri Multimedia.
            </p>
        </div>

        <form
            method="GET"
            action="{{ route('posts.index') }}"
            data-live-filter
            data-live-target="archive-results-box"
            class="mt-6 pt-5 border-t border-rule space-y-4"
        >
            <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
            <input type="hidden" name="audiens" value="{{ $selectedAudience }}">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-8">
                    <label for="archive-q" class="sr-only">Kata kunci pencarian</label>
                    <input
                        id="archive-q"
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Ketik judul artikel, nama jurusan (PPLG, DKV, TJKT, BCF), atau topik..."
                        class="editorial-input"
                    >
                </div>
                <div class="md:col-span-4 flex gap-2">
                    <label for="archive-sort" class="sr-only">Urutan berita</label>
                    <select id="archive-sort" name="urut" class="editorial-input">
                        <option value="terbaru" @selected($sortBy === 'terbaru')>Urutkan: Terbaru Terbit</option>
                        <option value="populer" @selected($sortBy === 'populer')>Urutkan: Paling Banyak Dibaca</option>
                    </select>
                    <noscript>
                        <button type="submit" class="btn-press-ink">Cari</button>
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
                    class="filter-pill {{ $selectedCategory === '' ? 'is-active' : '' }}"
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
                        class="filter-pill {{ $selectedCategory === $category->slug ? 'is-active' : '' }}"
                    >
                        <span>{{ $category->name }}</span>
                        <span class="tabular-nums-mono text-xs opacity-75">({{ $category->published_posts_count }})</span>
                    </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-ink-muted mr-1">Lensa pembaca:</span>
                @foreach (['all' => 'Semua Warga', 'students' => 'Siswa', 'teachers' => 'Guru & Staf', 'parents' => 'Orang Tua / Wali'] as $audKey => $audName)
                    <button
                        type="button"
                        data-filter-set
                        data-filter-field="audiens"
                        data-filter-value="{{ $audKey }}"
                        aria-pressed="{{ $selectedAudience === $audKey ? 'true' : 'false' }}"
                        class="filter-pill text-xs py-1 px-2.5 {{ $selectedAudience === $audKey ? 'is-active' : '' }}"
                    >
                        {{ $audName }}
                    </button>
                @endforeach
            </div>
        </form>
    </section>

    <section class="broadsheet-shell pt-8">
        <div id="archive-results-box" class="transition-opacity duration-150">
            @fragment('archive-results')
                <div class="mb-5 flex flex-wrap items-center justify-between gap-2 text-xs text-ink-muted">
                    <span>Ditemukan <strong class="text-ink tabular-nums-mono">{{ $posts->total() }}</strong> artikel terpublikasi</span>
                    @if ($selectedCategory !== '' || $selectedAudience !== 'all' || $searchQuery !== '')
                        <a href="{{ route('posts.index') }}" data-live-reset class="font-semibold text-accent hover:underline underline-offset-4">
                            Bersihkan saringan
                        </a>
                    @endif
                </div>

                @if ($posts->isEmpty())
                    <div class="p-10 rounded-[4px] border border-rule bg-surface text-center space-y-3">
                        <h2 class="font-editorial text-xl font-bold text-ink">Tidak ditemukan artikel pada kriteria ini</h2>
                        <p class="text-sm text-ink-secondary">Silakan ubah kata kunci pencarian atau pilih rubrik lainnya.</p>
                        <a href="{{ route('posts.index') }}" data-live-reset class="btn-press-outline">Reset Pencarian</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($posts as $post)
                            <article class="flex flex-col justify-between rounded-[4px] border border-rule bg-surface overflow-hidden">
                                <div>
                                    <a href="{{ route('posts.show', $post) }}" class="block border-b border-rule">
                                        <img
                                            src="{{ $post->coverUrl() }}"
                                            alt="{{ $post->title }}"
                                            loading="lazy"
                                            class="w-full aspect-[16/10] object-cover"
                                        >
                                    </a>
                                    <div class="p-5 space-y-2.5">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="editorial-tag editorial-tag-vermilion">{{ $post->category->name }}</span>
                                            <span class="editorial-tag">{{ $post->audienceLabel() }}</span>
                                        </div>
                                        <h2 class="font-editorial text-lg font-bold leading-snug text-ink">
                                            <a href="{{ route('posts.show', $post) }}" class="hover:text-accent">
                                                {{ $post->title }}
                                            </a>
                                        </h2>
                                        <p class="text-sm text-ink-secondary line-clamp-3">
                                            {{ $post->excerpt }}
                                        </p>
                                    </div>
                                </div>

                                <div class="px-5 py-3.5 border-t border-rule bg-surface-muted/40 flex items-center justify-between text-xs text-ink-muted">
                                    <span class="tabular-nums-mono">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                    <span>{{ $post->reading_time_minutes }} menit baca ({{ $post->views_count }} baca)</span>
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

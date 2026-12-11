@extends('layouts.app')

@section('title', 'Daftar Bacaan Tersimpan — Warta BM3')

@section('content')
    <section class="portal-container pt-8 space-y-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Daftar Bacaan Tersimpan</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">Kumpulan edaran dan artikel berita yang kamu simpan untuk dibaca kembali.</p>
            </div>
            <a href="{{ route('posts.index') }}" class="uiv-btn-secondary text-xs">Jelajahi Semua Berita</a>
        </div>

        @if ($posts->isEmpty())
            <div class="p-12 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 text-center space-y-3">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Belum ada artikel tersimpan</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md mx-auto">
                    Klik tombol "Simpan" saat membaca berita atau pengumuman penting agar tersimpan di halaman ini.
                </p>
                <a href="{{ route('home') }}" class="uiv-btn-primary text-xs">Kembali ke Beranda</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($posts as $post)
                    <article class="uiv-card flex flex-col justify-between">
                        <div class="p-5 space-y-2.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="px-2.5 py-0.5 rounded-full font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200">{{ $post->category->name }}</span>
                                <span class="tabular-nums-mono text-slate-500 dark:text-slate-400">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                            </div>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white leading-snug">
                                <a href="{{ route('posts.show', $post) }}" class="hover:text-blue-600">{{ $post->title }}</a>
                            </h2>
                            <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-2">{{ $post->excerpt }}</p>
                        </div>
                        <div class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                            <a href="{{ route('posts.show', $post) }}" class="uiv-btn-primary text-xs py-1.5 px-3">Baca Artikel</a>
                            <form method="POST" action="{{ route('bookmarks.toggle', $post) }}">
                                @csrf
                                <button type="submit" class="uiv-btn-secondary text-xs py-1.5 px-3 text-red-600 dark:text-red-400">Hapus</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div>{{ $posts->links() }}</div>
            @endif
        @endif
    </section>
@endsection

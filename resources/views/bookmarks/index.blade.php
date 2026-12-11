@extends('layouts.app')

@section('title', 'Daftar Bacaan Tersimpan — Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-8">
        <div class="pb-5 border-b-2 border-rule-strong flex flex-wrap items-baseline justify-between gap-3">
            <div>
                <h1 class="font-editorial text-3xl font-bold text-ink">Daftar Bacaan Tersimpan</h1>
                <p class="text-sm text-ink-secondary mt-1">Kumpulan edaran akademik dan artikel berita yang kamu tandai untuk dibaca kembali.</p>
            </div>
            <a href="{{ route('posts.index') }}" class="btn-press-outline text-xs">Jelajahi Semua Berita</a>
        </div>

        <div class="pt-6">
            @if ($posts->isEmpty())
                <div class="p-10 rounded-[4px] border border-rule bg-surface text-center space-y-3">
                    <h2 class="font-editorial text-xl font-bold text-ink">Belum ada artikel yang disimpan</h2>
                    <p class="text-sm text-ink-secondary max-w-md mx-auto">
                        Tekan tombol "Simpan Bacaan" saat membaca berita atau pengumuman penting agar mudah ditemukan kembali di halaman ini.
                    </p>
                    <a href="{{ route('home') }}" class="btn-press-primary text-xs">Kembali ke Edisi Hari Ini</a>
                </div>
            @else
                <div class="divide-y divide-rule border-b border-rule">
                    @foreach ($posts as $post)
                        <article class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1.5 max-w-2xl">
                                <div class="flex items-center gap-2">
                                    <span class="editorial-tag editorial-tag-vermilion">{{ $post->category->name }}</span>
                                    <span class="text-xs tabular-nums-mono text-ink-muted">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                </div>
                                <h2 class="font-editorial text-xl font-bold text-ink">
                                    <a href="{{ route('posts.show', $post) }}" class="hover:text-accent">{{ $post->title }}</a>
                                </h2>
                                <p class="text-sm text-ink-secondary">{{ $post->excerpt }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('posts.show', $post) }}" class="btn-press-outline text-xs py-1.5 px-3">Baca</a>
                                <form method="POST" action="{{ route('bookmarks.toggle', $post) }}">
                                    @csrf
                                    <button type="submit" class="btn-press-outline text-xs py-1.5 px-3 text-accent">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="pt-6">{{ $posts->links() }}</div>
                @endif
            @endif
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', $post->title.' — Warta BM3')
@section('meta_description', $post->excerpt)

@section('top_rail')
    <div class="reading-progress-rail" aria-hidden="true">
        <div class="reading-progress-bar" data-reading-progress></div>
    </div>
@endsection

@section('content')
    <article class="portal-container pt-6 sm:pt-9">
        @if (! $post->isPublished())
            <div class="mb-6 p-4 rounded-xl border border-amber-300 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/60 text-amber-900 dark:text-amber-200 flex flex-wrap items-center justify-between gap-3">
                <div class="space-y-0.5">
                    <div class="text-sm font-bold">Pratinjau Redaksi — {{ $post->statusLabel() }}</div>
                    @if ($post->revision_note)
                        <p class="text-xs sm:text-sm">Catatan Pembina: {{ $post->revision_note }}</p>
                    @endif
                </div>
                <a href="{{ route('editorial.posts.edit', $post) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">
                    Sunting Naskah
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Open-Canvas Article Column -->
            <div class="lg:col-span-8 space-y-6">
                <header class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <a href="{{ route('posts.index', ['kategori' => $post->category->slug]) }}" class="font-semibold text-teal-700 dark:text-teal-400 hover:underline">
                            {{ $post->category->name }}
                        </a>
                        <span class="text-zinc-400" aria-hidden="true">/</span>
                        <span class="text-zinc-500 dark:text-zinc-400 tabular-nums-clean">
                            {{ ($post->published_at ?? $post->created_at)->translatedFormat('d F Y') }}
                        </span>
                        <span class="text-zinc-400" aria-hidden="true">/</span>
                        <span class="text-zinc-500 dark:text-zinc-400 tabular-nums-clean">
                            {{ $post->reading_time_minutes }} menit baca
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-[1.16] tracking-[-0.025em] text-zinc-950 dark:text-white">
                        {{ $post->title }}
                    </h1>

                    <p class="text-base sm:text-lg text-zinc-600 dark:text-zinc-400 leading-relaxed">
                        {{ $post->excerpt }}
                    </p>

                    <div class="pt-3 pb-4 border-y border-zinc-200 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-xs text-zinc-500 dark:text-zinc-400">
                            Oleh <strong class="text-zinc-950 dark:text-white">{{ $post->author->name }}</strong>
                            @if ($post->author->unit)
                                — {{ $post->author->unit }}
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <div class="inline-flex items-center rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 p-0.5">
                                <button type="button" data-font-scale="down" class="px-2 py-1 text-xs font-bold text-zinc-700 dark:text-zinc-200 hover:bg-white dark:hover:bg-zinc-800 rounded cursor-pointer" title="Perkecil huruf">A-</button>
                                <button type="button" data-font-scale="reset" class="px-2 py-1 text-xs text-zinc-500 dark:text-zinc-400 hover:bg-white dark:hover:bg-zinc-800 rounded cursor-pointer">Normal</button>
                                <button type="button" data-font-scale="up" class="px-2 py-1 text-xs font-bold text-zinc-700 dark:text-zinc-200 hover:bg-white dark:hover:bg-zinc-800 rounded cursor-pointer" title="Perbesar huruf">A+</button>
                            </div>

                            @auth
                                <form method="POST" action="{{ route('bookmarks.toggle', $post) }}">
                                    @csrf
                                    <button type="submit" class="{{ $isBookmarked ? 'uiv-btn-primary' : 'uiv-btn-secondary' }} text-xs py-1.5 px-3">
                                        {{ $isBookmarked ? 'Tersimpan' : 'Simpan' }}
                                    </button>
                                </form>
                            @endauth

                            <button type="button" data-copy-url="{{ route('posts.show', $post) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">
                                <span data-copy-label>Salin Tautan</span>
                            </button>
                        </div>
                    </div>
                </header>

                <div class="overflow-hidden rounded-xl bg-zinc-100 dark:bg-zinc-900">
                    <img
                        src="{{ $post->coverUrl() }}"
                        alt="{{ $post->title }}"
                        class="w-full max-h-[440px] object-cover"
                    >
                </div>

                <div data-reading-article class="pt-1">
                    <div class="article-prose">
                        {!! \App\Models\Post::sanitizeEditorialHtml($post->body) !!}
                    </div>
                </div>

                <div class="py-4 border-y border-zinc-200 dark:border-zinc-800 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="text-zinc-600 dark:text-zinc-400">
                        <strong class="text-zinc-950 dark:text-white">Redaksi Warta BM3</strong>
                        @if ($post->reviewer)
                            — Dikurasi oleh {{ $post->reviewer->name }}
                        @endif
                    </div>
                    @php
                        $waText = "*[Warta BM3 — {$post->category->name}]*\n{$post->title}\n\n{$post->excerpt}\n\nBaca selengkapnya: ".route('posts.show', $post);
                    @endphp
                    <a
                        href="https://wa.me/?text={{ urlencode($waText) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="uiv-btn-secondary text-xs py-1.5 px-3"
                    >
                        Bagikan ke WhatsApp
                    </a>
                </div>

                <!-- Comments Section -->
                <section id="diskusi" class="pt-4 space-y-5">
                    <h2 class="text-lg font-bold text-zinc-950 dark:text-white">
                        Tanggapan ({{ $post->approvedComments->count() }})
                    </h2>

                    @auth
                        @if ($post->isPublished())
                            <form method="POST" action="{{ route('comments.store', $post) }}" class="space-y-3">
                                @csrf
                                <label for="comment-body" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                                    Tulis tanggapan sebagai {{ auth()->user()->name }}
                                </label>
                                <textarea
                                    id="comment-body"
                                    name="body"
                                    rows="3"
                                    required
                                    minlength="5"
                                    maxlength="800"
                                    placeholder="Tulis tanggapan yang relevan..."
                                    class="fb-input bg-zinc-50 dark:bg-zinc-900"
                                >{{ old('body') }}</textarea>
                                <div class="flex justify-end">
                                    <button type="submit" class="uiv-btn-primary text-xs py-2 px-4">Kirim Tanggapan</button>
                                </div>
                            </form>
                        @endif
                    @else
                        <div class="uiv-surface p-4 flex flex-wrap items-center justify-between gap-3 text-sm text-zinc-600 dark:text-zinc-400">
                            <span>Masuk akun untuk ikut memberikan tanggapan.</span>
                            <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Masuk Akun</a>
                        </div>
                    @endauth

                    <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($post->approvedComments as $comment)
                            <div class="py-4 first:pt-0 last:pb-0 space-y-1.5">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <div>
                                        <strong class="text-zinc-950 dark:text-white">{{ $comment->user->name }}</strong>
                                        <span class="text-zinc-500 dark:text-zinc-400">({{ $comment->user->unit ?? $comment->user->roleLabel() }})</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-zinc-500 dark:text-zinc-400 tabular-nums-clean">{{ $comment->created_at->diffForHumans() }}</span>
                                        @auth
                                            @if (auth()->user()->isAdmin() || auth()->id() === $comment->user_id)
                                                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 dark:text-red-400 font-semibold hover:underline cursor-pointer">Hapus</button>
                                                </form>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                                <p class="text-sm text-zinc-700 dark:text-zinc-300 leading-relaxed">{{ $comment->body }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">Belum ada tanggapan pada berita ini.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <!-- Open Editorial Sidebar -->
            <aside class="lg:col-span-4 lg:pl-6 lg:border-l lg:border-zinc-200 dark:lg:border-zinc-800 space-y-5">
                <h2 class="text-base font-bold text-zinc-950 dark:text-white">
                    Bacaan Lainnya
                </h2>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @foreach ($relatedPosts as $related)
                        <a href="{{ route('posts.show', $related) }}" class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3.5 group">
                            <div class="w-20 h-14 editorial-photo shrink-0">
                                <img
                                    src="{{ $related->coverUrl() }}"
                                    alt="{{ $related->title }}"
                                    loading="lazy"
                                >
                            </div>
                            <div class="min-w-0 space-y-1">
                                <span class="text-xs font-semibold text-teal-700 dark:text-teal-400 block">{{ $related->category->name }}</span>
                                <h3 class="text-sm font-bold text-zinc-950 dark:text-white group-hover:text-teal-700 dark:group-hover:text-teal-300 line-clamp-2 leading-snug transition-colors">
                                    {{ $related->title }}
                                </h3>
                                <span class="text-xs text-zinc-500 dark:text-zinc-400 tabular-nums-clean block">{{ $related->reading_time_minutes }} menit baca</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    </article>
@endsection

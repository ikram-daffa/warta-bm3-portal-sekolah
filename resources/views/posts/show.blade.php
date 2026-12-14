@extends('layouts.app')

@section('title', $post->title.' — Warta BM3')
@section('meta_description', $post->excerpt)

@section('top_rail')
    <div class="reading-progress-rail" aria-hidden="true">
        <div class="reading-progress-bar" data-reading-progress></div>
    </div>
@endsection

@section('content')
    <article class="portal-container pt-5 sm:pt-7">
        @if (! $post->isPublished())
            <div class="mb-5 p-4 rounded-xl border border-amber-300 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/60 text-amber-900 dark:text-amber-200 space-y-2">
                <div class="text-sm font-bold">
                    Pratinjau Redaksi — Status: {{ $post->statusLabel() }}
                </div>
                @if ($post->revision_note)
                    <p class="text-sm"><strong>Catatan Pembina:</strong> {{ $post->revision_note }}</p>
                @endif
                <div>
                    <a href="{{ route('editorial.posts.edit', $post) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">
                        Sunting Naskah Ini
                    </a>
                </div>
            </div>
        @endif

        <nav class="flex mb-4 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
            <ol class="inline-flex items-center gap-1.5 min-w-0">
                <li class="shrink-0"><a href="{{ route('home') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Beranda</a></li>
                <li class="shrink-0">/</li>
                <li class="shrink-0"><a href="{{ route('posts.index', ['kategori' => $post->category->slug]) }}" class="hover:text-blue-700 dark:hover:text-blue-400">{{ $post->category->name }}</a></li>
                <li class="shrink-0">/</li>
                <li class="text-slate-700 dark:text-slate-300 truncate">{{ $post->title }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 space-y-5">
                <div class="uiv-card">
                    <figure class="border-b border-slate-100 dark:border-slate-800">
                        <img
                            src="{{ $post->coverUrl() }}"
                            alt="{{ $post->title }}"
                            class="w-full max-h-[400px] object-cover"
                        >
                        @if ($post->cover_caption)
                            <figcaption class="px-4 sm:px-6 py-2 text-xs text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-900/60">
                                {{ $post->cover_caption }}
                            </figcaption>
                        @endif
                    </figure>

                    <div class="p-4 sm:p-7 lg:p-8 space-y-5">
                        <header class="space-y-3.5 pb-5 border-b border-slate-200 dark:border-slate-800">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
                                <span class="font-bold text-blue-700 dark:text-blue-400">{{ $post->category->name }}</span>
                                <span class="text-slate-500 dark:text-slate-400">{{ $post->audienceLabel() }}</span>
                                @if ($post->is_urgent)
                                    <span class="font-bold text-red-700 dark:text-red-400">Edaran Penting</span>
                                @endif
                            </div>

                            <h1 class="text-2xl sm:text-3xl font-bold leading-snug text-slate-900 dark:text-white">
                                {{ $post->title }}
                            </h1>

                            <p class="text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                                {{ $post->excerpt }}
                            </p>

                            <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="text-xs text-slate-500 dark:text-slate-400 space-y-0.5">
                                    <div>Oleh <strong class="text-slate-900 dark:text-white">{{ $post->author->name }}</strong> ({{ $post->author->unit ?? 'Redaksi BM3' }})</div>
                                    <div class="tabular-nums-clean">
                                        {{ ($post->published_at ?? $post->created_at)->translatedFormat('d F Y, H:i') }} WIB — Estimasi baca {{ $post->reading_time_minutes }} menit ({{ $post->wordCount() }} kata, {{ $post->views_count }} kunjungan)
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5">
                                    <div class="inline-flex items-center rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-0.5">
                                        <button type="button" data-font-scale="down" class="px-2 py-1 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 rounded cursor-pointer" title="Perkecil huruf">A-</button>
                                        <button type="button" data-font-scale="reset" class="px-2 py-1 text-xs text-slate-500 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-700 rounded cursor-pointer">Normal</button>
                                        <button type="button" data-font-scale="up" class="px-2 py-1 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 rounded cursor-pointer" title="Perbesar huruf">A+</button>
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

                        <div data-reading-article>
                            <div class="article-prose">
                                {!! \App\Models\Post::sanitizeEditorialHtml($post->body) !!}
                            </div>
                        </div>

                        <div class="p-3.5 rounded-lg bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="text-slate-600 dark:text-slate-300">
                                <strong class="text-slate-900 dark:text-white">Verifikasi Redaksi BM3</strong>
                                @if ($post->reviewer)
                                    — Ditinjau oleh {{ $post->reviewer->name }} ({{ $post->reviewer->unit }})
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
                    </div>
                </div>

                <!-- Comments Section -->
                <section id="diskusi" class="uiv-card p-4 sm:p-6 space-y-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                        Komentar Warga Sekolah ({{ $post->approvedComments->count() }})
                    </h2>

                    @auth
                        @if ($post->isPublished())
                            <form method="POST" action="{{ route('comments.store', $post) }}" class="space-y-3">
                                @csrf
                                <label for="comment-body" class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                                    Tulis tanggapan sebagai {{ auth()->user()->name }}
                                </label>
                                <textarea
                                    id="comment-body"
                                    name="body"
                                    rows="3"
                                    required
                                    minlength="5"
                                    maxlength="800"
                                    placeholder="Sampaikan tanggapan yang sopan dan relevan..."
                                    class="fb-input"
                                >{{ old('body') }}</textarea>
                                <div class="flex justify-end">
                                    <button type="submit" class="uiv-btn-primary text-xs py-2 px-4">Kirim Komentar</button>
                                </div>
                            </form>
                        @endif
                    @else
                        <div class="p-3.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600 dark:text-slate-300">
                            <span>Masuk akun warga sekolah untuk mengirim komentar.</span>
                            <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Masuk Akun</a>
                        </div>
                    @endauth

                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($post->approvedComments as $comment)
                            <div class="py-3.5 first:pt-0 last:pb-0 space-y-1.5">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <div>
                                        <strong class="text-slate-900 dark:text-white">{{ $comment->user->name }}</strong>
                                        <span class="text-slate-500 dark:text-slate-400">({{ $comment->user->unit ?? $comment->user->roleLabel() }})</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-slate-500 dark:text-slate-400 tabular-nums-clean">{{ $comment->created_at->diffForHumans() }}</span>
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
                                <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $comment->body }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada komentar pada berita ini.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <aside class="lg:col-span-4 space-y-5">
                <div class="uiv-card p-4 sm:p-5 space-y-3.5">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2.5 border-b border-slate-100 dark:border-slate-800">
                        Berita Terkait
                    </h2>
                    <div class="space-y-3.5">
                        @foreach ($relatedPosts as $related)
                            <a href="{{ route('posts.show', $related) }}" class="flex items-start gap-3 group">
                                <img
                                    src="{{ $related->coverUrl() }}"
                                    alt="{{ $related->title }}"
                                    loading="lazy"
                                    class="w-20 h-14 rounded-lg object-cover shrink-0 border border-slate-200 dark:border-slate-700"
                                >
                                <div class="min-w-0 space-y-0.5">
                                    <span class="text-xs font-bold text-blue-700 dark:text-blue-400 block">{{ $related->category->name }}</span>
                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-blue-700 dark:group-hover:text-blue-400 line-clamp-2 leading-snug">
                                        {{ $related->title }}
                                    </h3>
                                    <span class="text-xs text-slate-500 dark:text-slate-400 tabular-nums-clean block">{{ $related->reading_time_minutes }} menit baca</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </article>
@endsection

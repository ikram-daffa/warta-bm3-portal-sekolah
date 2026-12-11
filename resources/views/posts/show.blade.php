@extends('layouts.app')

@section('title', $post->title.' — Warta BM3')
@section('meta_description', $post->excerpt)

@section('top_rail')
    <div class="reading-progress-rail" aria-hidden="true">
        <div class="reading-progress-bar" data-reading-progress></div>
    </div>
@endsection

@section('content')
    <article class="portal-container pt-7">
        @if (! $post->isPublished())
            <div class="mb-6 p-4 rounded-2xl border border-amber-300 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/60 text-amber-900 dark:text-amber-200 space-y-2">
                <div class="text-sm font-bold">
                    Mode Pratinjau Redaksi — Status: {{ $post->statusLabel() }}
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

        <!-- Flowbite Breadcrumb -->
        <nav class="flex mb-5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Beranda</a></li>
                <li><span>/</span></li>
                <li><a href="{{ route('posts.index', ['kategori' => $post->category->slug]) }}" class="hover:text-blue-600 dark:hover:text-blue-400">{{ $post->category->name }}</a></li>
                <li><span>/</span></li>
                <li class="text-slate-700 dark:text-slate-200 truncate max-w-48 sm:max-w-xs">{{ $post->title }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Main Flowbite Article Reader Card (8 cols) -->
            <div class="lg:col-span-8 space-y-6">
                <div class="rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
                    <!-- Hero Cover Photo -->
                    <figure class="border-b border-slate-100 dark:border-slate-800">
                        <img
                            src="{{ $post->coverUrl() }}"
                            alt="{{ $post->title }}"
                            class="w-full max-h-[420px] object-cover"
                        >
                        @if ($post->cover_caption)
                            <figcaption class="px-6 py-2.5 text-xs text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-900/60">
                                {{ $post->cover_caption }}
                            </figcaption>
                        @endif
                    </figure>

                    <div class="p-6 sm:p-8 lg:p-10 space-y-6">
                        <!-- Header Metadata & Title -->
                        <header class="space-y-4 pb-6 border-b border-slate-200 dark:border-slate-800">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200">
                                    {{ $post->category->name }}
                                </span>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                    {{ $post->audienceLabel() }}
                                </span>
                                @if ($post->is_urgent)
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 dark:bg-red-900/60 dark:text-red-200">
                                        Edaran Penting
                                    </span>
                                @endif
                            </div>

                            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-tight text-slate-900 dark:text-white">
                                {{ $post->title }}
                            </h1>

                            <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                                {{ $post->excerpt }}
                            </p>

                            <!-- Author Chip + Reading Controls Toolbar -->
                            <div class="pt-3 flex flex-wrap items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-600 text-white font-bold text-sm">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($post->author->name, 0, 1)) }}
                                    </span>
                                    <div class="text-xs">
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $post->author->name }}</div>
                                        <div class="text-slate-500 dark:text-slate-400">
                                            {{ ($post->published_at ?? $post->created_at)->translatedFormat('d F Y, H:i') }} WIB · {{ $post->reading_time_minutes }} menit baca ({{ $post->wordCount() }} kata)
                                        </div>
                                    </div>
                                </div>

                                <!-- Uiverse Reading Size & Share Controls -->
                                <div class="flex flex-wrap items-center gap-2">
                                    <div class="inline-flex items-center rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-0.5">
                                        <button type="button" data-font-scale="down" class="px-2.5 py-1 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 rounded-lg cursor-pointer" title="Perkecil teks">A-</button>
                                        <button type="button" data-font-scale="reset" class="px-2.5 py-1 text-xs text-slate-500 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-700 rounded-lg cursor-pointer">Normal</button>
                                        <button type="button" data-font-scale="up" class="px-2.5 py-1 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-white dark:hover:bg-slate-700 rounded-lg cursor-pointer" title="Perbesar teks">A+</button>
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
                                        <span data-copy-label>Salin Link</span>
                                    </button>
                                </div>
                            </div>
                        </header>

                        <!-- Article Prose Body -->
                        <div data-reading-article>
                            <div class="article-prose">
                                {!! \App\Models\Post::sanitizeEditorialHtml($post->body) !!}
                            </div>
                        </div>

                        <!-- Verification Badge & WhatsApp Share Bar -->
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="text-slate-600 dark:text-slate-300">
                                <strong class="text-slate-900 dark:text-white">Terverifikasi Meja Redaksi BM3</strong>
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

                <!-- Flowbite Discussion / Comments Card -->
                <section id="diskusi" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-6">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                        Diskusi Warga Sekolah ({{ $post->approvedComments->count() }})
                    </h2>

                    @auth
                        @if ($post->isPublished())
                            <form method="POST" action="{{ route('comments.store', $post) }}" class="space-y-3">
                                @csrf
                                <label for="comment-body" class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    Tulis tanggapan sebagai {{ auth()->user()->name }}
                                </label>
                                <textarea
                                    id="comment-body"
                                    name="body"
                                    rows="3"
                                    required
                                    minlength="5"
                                    maxlength="800"
                                    placeholder="Tulis komentar yang sopan dan relevan..."
                                    class="fb-input"
                                >{{ old('body') }}</textarea>
                                <div class="flex justify-end">
                                    <button type="submit" class="uiv-btn-primary text-xs py-2 px-4">Kirim Komentar</button>
                                </div>
                            </form>
                        @endif
                    @else
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600 dark:text-slate-300">
                            <span>Masuk akun warga sekolah untuk ikut memberi komentar.</span>
                            <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-1.5 px-3.5">Masuk Akun</a>
                        </div>
                    @endauth

                    <div class="space-y-4">
                        @forelse ($post->approvedComments as $comment)
                            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-700/80 space-y-2">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-200 font-bold">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($comment->user->name, 0, 1)) }}
                                        </span>
                                        <strong class="text-slate-900 dark:text-white">{{ $comment->user->name }}</strong>
                                        <span class="text-slate-500 dark:text-slate-400">({{ $comment->user->unit ?? $comment->user->roleLabel() }})</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-slate-500 dark:text-slate-400 tabular-nums-mono">{{ $comment->created_at->diffForHumans() }}</span>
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
                            <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada tanggapan pada berita ini.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <!-- Right Sidebar: Related Articles (4 cols) -->
            <aside class="lg:col-span-4 space-y-5">
                <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white pb-3 border-b border-slate-100 dark:border-slate-800">
                        Berita Terkait Lainnya
                    </h2>
                    <div class="space-y-4">
                        @foreach ($relatedPosts as $related)
                            <a href="{{ route('posts.show', $related) }}" class="flex items-start gap-3 group">
                                <img
                                    src="{{ $related->coverUrl() }}"
                                    alt="{{ $related->title }}"
                                    loading="lazy"
                                    class="w-20 h-16 rounded-xl object-cover shrink-0 border border-slate-200 dark:border-slate-700"
                                >
                                <div class="min-w-0 space-y-1">
                                    <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 block">{{ $related->category->name }}</span>
                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 line-clamp-2 leading-snug">
                                        {{ $related->title }}
                                    </h3>
                                    <span class="text-xs text-slate-500 dark:text-slate-400 tabular-nums-mono block">{{ $related->reading_time_minutes }} mnt baca</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </article>
@endsection

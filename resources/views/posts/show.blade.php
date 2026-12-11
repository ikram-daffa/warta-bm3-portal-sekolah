@extends('layouts.app')

@section('title', $post->title.' — Warta BM3')
@section('meta_description', $post->excerpt)

@section('top_rail')
    <div class="reading-progress-rail" aria-hidden="true">
        <div class="reading-progress-bar" data-reading-progress></div>
    </div>
@endsection

@section('content')
    <article class="broadsheet-shell pt-8">
        @if (! $post->isPublished())
            <div class="mb-6 p-4 rounded-[4px] border border-amber bg-amber-soft text-amber space-y-1.5">
                <div class="text-sm font-bold">
                    Mode Pratinjau Redaksi — Status saat ini: {{ $post->statusLabel() }}
                </div>
                @if ($post->revision_note)
                    <p class="text-sm">
                        <strong>Catatan Pembina:</strong> {{ $post->revision_note }}
                    </p>
                @endif
                <div class="pt-1">
                    <a href="{{ route('editorial.posts.edit', $post) }}" class="btn-press-outline text-xs py-1 px-2.5">
                        Sunting Naskah Ini
                    </a>
                </div>
            </div>
        @endif

        <!-- Article Header Frame -->
        <header class="max-w-4xl mx-auto pb-6 border-b-2 border-rule-strong space-y-4">
            <nav aria-label="Jejak rubrik" class="text-xs text-ink-muted flex flex-wrap items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-accent hover:underline underline-offset-4">Beranda</a>
                <span>/</span>
                <a href="{{ route('posts.index', ['kategori' => $post->category->slug]) }}" class="hover:text-accent hover:underline underline-offset-4">
                    {{ $post->category->name }}
                </a>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                <span class="editorial-tag editorial-tag-vermilion">{{ $post->category->name }}</span>
                <span class="editorial-tag">{{ $post->audienceLabel() }}</span>
                @if ($post->is_urgent)
                    <span class="editorial-tag editorial-tag-vermilion">Edaran Penting</span>
                @endif
            </div>

            <h1 class="font-editorial text-3xl sm:text-4xl lg:text-[2.6rem] font-bold leading-[1.16] text-ink">
                {{ $post->title }}
            </h1>

            <p class="text-lg text-ink-secondary leading-relaxed">
                {{ $post->excerpt }}
            </p>

            <!-- Byline + Reading Mode Controls Bar -->
            <div class="pt-3 flex flex-wrap items-center justify-between gap-4 border-t border-rule">
                <div class="space-y-0.5 text-xs text-ink-secondary">
                    <div>
                        Ditulis oleh <strong class="text-ink">{{ $post->author->name }}</strong>
                        ({{ $post->author->unit ?? 'Redaksi BM3' }})
                    </div>
                    <div class="text-ink-muted flex flex-wrap items-center gap-x-4 gap-y-1">
                        <span class="tabular-nums-mono">
                            {{ ($post->published_at ?? $post->created_at)->translatedFormat('l, d F Y, H:i') }} WIB
                        </span>
                        <span>Estimasi baca: <strong class="text-ink">{{ $post->reading_time_minutes }} menit</strong> ({{ $post->wordCount() }} kata)</span>
                        <span class="tabular-nums-mono">{{ $post->views_count }} kali dibaca</span>
                    </div>
                </div>

                <!-- Comfort Reading Controls (Font Size, Bookmark, Copy, WhatsApp Official Share) -->
                <div class="flex flex-wrap items-center gap-2" aria-label="Kontrol kenyamanan baca">
                    <div class="inline-flex items-center rounded-[3px] border border-rule bg-surface p-0.5">
                        <button type="button" data-font-scale="down" class="px-2 py-1 text-xs font-semibold text-ink hover:bg-surface-muted rounded-[2px] cursor-pointer" title="Perkecil ukuran huruf">
                            A-
                        </button>
                        <button type="button" data-font-scale="reset" class="px-2 py-1 text-xs text-ink-muted hover:bg-surface-muted rounded-[2px] cursor-pointer" title="Ukuran huruf standar">
                            Normal
                        </button>
                        <button type="button" data-font-scale="up" class="px-2 py-1 text-xs font-semibold text-ink hover:bg-surface-muted rounded-[2px] cursor-pointer" title="Perbesar ukuran huruf">
                            A+
                        </button>
                    </div>

                    @auth
                        <form method="POST" action="{{ route('bookmarks.toggle', $post) }}">
                            @csrf
                            <button type="submit" class="{{ $isBookmarked ? 'btn-press-ink' : 'btn-press-outline' }} text-xs py-1.5 px-3">
                                {{ $isBookmarked ? 'Tersimpan' : 'Simpan Bacaan' }}
                            </button>
                        </form>
                    @endauth

                    <button
                        type="button"
                        data-copy-url="{{ route('posts.show', $post) }}"
                        class="btn-press-outline text-xs py-1.5 px-3"
                    >
                        <span data-copy-label>Salin Tautan</span>
                    </button>

                    @php
                        $waText = "*[Warta BM3 — {$post->category->name}]*\n{$post->title}\n\n{$post->excerpt}\n\nBaca selengkapnya: ".route('posts.show', $post);
                    @endphp
                    <a
                        href="https://wa.me/?text={{ urlencode($waText) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-press-outline text-xs py-1.5 px-3"
                    >
                        Teruskan ke WhatsApp
                    </a>
                </div>
            </div>
        </header>

        <!-- Cover Illustration Plate -->
        <figure class="max-w-4xl mx-auto my-7">
            <div class="overflow-hidden rounded-[4px] border border-rule bg-surface">
                <img
                    src="{{ $post->coverUrl() }}"
                    alt="{{ $post->title }}"
                    class="w-full max-h-[460px] object-cover"
                >
            </div>
            @if ($post->cover_caption)
                <figcaption class="text-xs text-ink-muted mt-2.5">
                    {{ $post->cover_caption }}
                </figcaption>
            @endif
        </figure>

        <!-- Calm Reading Column (68ch) -->
        <div class="max-w-4xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 pt-2">
            <div class="lg:col-span-8 min-w-0" data-reading-article>
                <div class="article-prose">
                    {!! \App\Models\Post::sanitizeEditorialHtml($post->body) !!}
                </div>

                <!-- Verification Stamp Box -->
                <div class="mt-10 p-4 rounded-[4px] border border-rule bg-surface space-y-1 text-xs text-ink-secondary">
                    <div class="font-semibold text-ink">Keterangan Verifikasi Redaksi</div>
                    <p>
                        Naskah ini diterbitkan melalui meja redaksi satu pintu SMK Bina Mandiri Multimedia
                        @if ($post->reviewer)
                            dan telah ditinjau oleh <strong class="text-ink">{{ $post->reviewer->name }}</strong> ({{ $post->reviewer->unit }}).
                        @else
                            untuk kebutuhan informasi warga sekolah.
                        @endif
                    </p>
                </div>

                <!-- Verified Reader Comments Section -->
                <section id="diskusi" class="mt-12 pt-8 border-t-2 border-rule-strong space-y-6">
                    <div class="flex items-baseline justify-between gap-2">
                        <h2 class="font-editorial text-2xl font-bold text-ink">
                            Tanggapan Warga Sekolah ({{ $post->approvedComments->count() }})
                        </h2>
                    </div>

                    @auth
                        @if ($post->isPublished())
                            <form method="POST" action="{{ route('comments.store', $post) }}" class="space-y-3 p-4 rounded-[4px] border border-rule bg-surface">
                                @csrf
                                <label for="comment-body" class="block text-sm font-semibold text-ink">
                                    Tulis tanggapan atau pertanyaan sebagai {{ auth()->user()->name }}
                                </label>
                                <textarea
                                    id="comment-body"
                                    name="body"
                                    rows="3"
                                    required
                                    minlength="5"
                                    maxlength="800"
                                    placeholder="Sampaikan tanggapan yang sopan dan relevan terhadap isi berita..."
                                    class="editorial-input"
                                >{{ old('body') }}</textarea>
                                <div class="flex justify-end">
                                    <button type="submit" class="btn-press-primary text-xs">Kirim Tanggapan</button>
                                </div>
                            </form>
                        @endif
                    @else
                        <div class="p-4 rounded-[4px] border border-rule bg-surface flex flex-wrap items-center justify-between gap-3 text-sm text-ink-secondary">
                            <span>Masuk menggunakan akun warga sekolah untuk ikut berdiskusi pada artikel ini.</span>
                            <a href="{{ route('login') }}" class="btn-press-outline text-xs">Masuk Akun</a>
                        </div>
                    @endauth

                    <div class="divide-y divide-rule">
                        @forelse ($post->approvedComments as $comment)
                            <div class="py-4 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="text-xs">
                                        <strong class="text-ink">{{ $comment->user->name }}</strong>
                                        <span class="text-ink-muted">({{ $comment->user->unit ?? $comment->user->roleLabel() }})</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs tabular-nums-mono text-ink-muted">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </span>
                                        @auth
                                            @if (auth()->user()->isAdmin() || auth()->id() === $comment->user_id)
                                                <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs text-accent hover:underline cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                                <p class="text-sm text-ink-secondary leading-relaxed">
                                    {{ $comment->body }}
                                </p>
                            </div>
                        @empty
                            <p class="text-sm text-ink-muted py-3">Belum ada tanggapan pada berita ini.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <!-- Right Rail: Related Stories -->
            <aside class="lg:col-span-4 min-w-0 space-y-4">
                <div class="p-5 rounded-[4px] border border-rule bg-surface space-y-4">
                    <h2 class="font-editorial text-lg font-bold text-ink pb-2 border-b border-rule">
                        Bacaan Terkait Lainnya
                    </h2>
                    <div class="divide-y divide-rule">
                        @foreach ($relatedPosts as $related)
                            <div class="py-3 first:pt-0 last:pb-0 space-y-1">
                                <span class="text-xs font-semibold text-accent">{{ $related->category->name }}</span>
                                <h3 class="font-editorial text-sm font-bold leading-snug text-ink">
                                    <a href="{{ route('posts.show', $related) }}" class="hover:text-accent">
                                        {{ $related->title }}
                                    </a>
                                </h3>
                                <div class="text-xs text-ink-muted tabular-nums-mono">
                                    {{ $related->published_at?->translatedFormat('d M Y') }} ({{ $related->reading_time_minutes }} menit)
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </article>
@endsection

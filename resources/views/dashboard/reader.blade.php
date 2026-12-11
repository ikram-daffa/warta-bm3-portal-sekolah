@extends('layouts.app')

@section('title', 'Ruang Pembaca Warga Sekolah — Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-8 space-y-8">
        <div class="pb-5 border-b-2 border-rule-strong flex flex-wrap items-end justify-between gap-4">
            <div class="space-y-1">
                <span class="editorial-tag editorial-tag-forest">{{ $user->roleLabel() }}</span>
                <h1 class="font-editorial text-3xl font-bold text-ink">Halo, {{ $user->name }}</h1>
                <p class="text-sm text-ink-secondary">{{ $user->unit ?? 'Warga SMK Bina Mandiri Multimedia' }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('posts.index') }}" class="btn-press-outline text-xs">Jelajahi Berita</a>
                <a href="{{ route('agendas.index') }}" class="btn-press-primary text-xs">Buka Kalender Agenda</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Saved Reading List -->
            <section class="lg:col-span-7 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="font-editorial text-xl font-bold text-ink">Bacaan Tersimpan Saya</h2>
                    <a href="{{ route('bookmarks.index') }}" class="text-xs font-semibold text-accent hover:underline underline-offset-4">Lihat semua</a>
                </div>
                <div class="rounded-[4px] border border-rule bg-surface divide-y divide-rule">
                    @forelse ($bookmarkedPosts as $post)
                        <div class="p-4 space-y-1">
                            <span class="text-xs font-semibold text-accent">{{ $post->category->name }}</span>
                            <a href="{{ route('posts.show', $post) }}" class="block font-editorial font-bold text-ink hover:text-accent">
                                {{ $post->title }}
                            </a>
                            <div class="text-xs text-ink-muted tabular-nums-mono">
                                {{ $post->published_at?->translatedFormat('d M Y') }} — {{ $post->reading_time_minutes }} menit baca
                            </div>
                        </div>
                    @empty
                        <p class="p-6 text-sm text-ink-muted">Belum ada artikel yang kamu simpan.</p>
                    @endforelse
                </div>
            </section>

            <!-- Confirmed Agendas & Comments -->
            <div class="lg:col-span-5 space-y-6">
                <section class="p-5 rounded-[4px] border border-rule bg-surface space-y-3">
                    <h2 class="font-editorial text-lg font-bold text-ink pb-2 border-b border-rule">
                        Agenda yang Saya Ikuti ({{ $myRsvps->count() }})
                    </h2>
                    <div class="divide-y divide-rule text-xs">
                        @forelse ($myRsvps as $rsvp)
                            @if ($rsvp->agenda)
                                <div class="py-2.5 first:pt-0 last:pb-0 space-y-1">
                                    <a href="{{ route('agendas.show', $rsvp->agenda) }}" class="font-semibold text-sm text-ink hover:text-accent block">
                                        {{ $rsvp->agenda->title }}
                                    </a>
                                    <div class="tabular-nums-mono text-ink-muted">
                                        {{ $rsvp->agenda->starts_at->translatedFormat('d M Y, H:i') }} WIB — {{ $rsvp->agenda->location }}
                                    </div>
                                </div>
                            @endif
                        @empty
                            <p class="text-ink-muted py-2">Belum ada konfirmasi kehadiran agenda.</p>
                        @endforelse
                    </div>
                </section>

                <section class="p-5 rounded-[4px] border border-rule bg-surface space-y-3">
                    <h2 class="font-editorial text-lg font-bold text-ink pb-2 border-b border-rule">
                        Tanggapan Terakhir Saya
                    </h2>
                    <div class="divide-y divide-rule text-xs">
                        @forelse ($myComments as $comment)
                            @if ($comment->post)
                                <div class="py-2.5 first:pt-0 last:pb-0 space-y-1">
                                    <a href="{{ route('posts.show', $comment->post) }}#diskusi" class="font-semibold text-ink hover:text-accent block">
                                        {{ $comment->post->title }}
                                    </a>
                                    <p class="text-ink-secondary">"{{ $comment->body }}"</p>
                                </div>
                            @endif
                        @empty
                            <p class="text-ink-muted py-2">Belum ada tanggapan pada berita.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection

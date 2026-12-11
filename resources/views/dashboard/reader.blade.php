@extends('layouts.app')

@section('title', 'Ruang Pembaca Warga Sekolah — Warta BM3')

@section('content')
    <section class="portal-container pt-8 space-y-6">
        <div class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300">{{ $user->roleLabel() }}</span>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">Halo, {{ $user->name }}</h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->unit ?? 'Warga SMK Bina Mandiri Multimedia' }}</p>
            </div>
            <div class="flex gap-2.5">
                <a href="{{ route('posts.index') }}" class="uiv-btn-secondary text-xs">Jelajahi Berita</a>
                <a href="{{ route('agendas.index') }}" class="uiv-btn-primary text-xs">Kalender Agenda</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <section class="lg:col-span-7 p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Bacaan Tersimpan Saya</h2>
                    <a href="{{ route('bookmarks.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat semua</a>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($bookmarkedPosts as $post)
                        <div class="py-3.5 first:pt-0 last:pb-0 space-y-1">
                            <span class="text-xs font-bold text-blue-600 dark:text-blue-400">{{ $post->category->name }}</span>
                            <a href="{{ route('posts.show', $post) }}" class="block font-bold text-slate-900 dark:text-white hover:text-blue-600">
                                {{ $post->title }}
                            </a>
                            <div class="text-xs text-slate-500 dark:text-slate-400 tabular-nums-mono">
                                {{ $post->published_at?->translatedFormat('d M Y') }} · {{ $post->reading_time_minutes }} mnt baca
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4">Belum ada artikel yang disimpan.</p>
                    @endforelse
                </div>
            </section>

            <div class="lg:col-span-5 space-y-6">
                <section class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-3">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                        Agenda yang Saya Ikuti ({{ $myRsvps->count() }})
                    </h2>
                    <div class="space-y-3 text-xs">
                        @forelse ($myRsvps as $rsvp)
                            @if ($rsvp->agenda)
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 space-y-1">
                                    <a href="{{ route('agendas.show', $rsvp->agenda) }}" class="font-bold text-sm text-slate-900 dark:text-white hover:text-blue-600 block">
                                        {{ $rsvp->agenda->title }}
                                    </a>
                                    <div class="tabular-nums-mono text-slate-500">
                                        {{ $rsvp->agenda->starts_at->translatedFormat('d M Y, H:i') }} WIB — {{ $rsvp->agenda->location }}
                                    </div>
                                </div>
                            @endif
                        @empty
                            <p class="text-slate-500">Belum ada konfirmasi kehadiran agenda.</p>
                        @endforelse
                    </div>
                </section>

                <section class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-3">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                        Komentar Terakhir Saya
                    </h2>
                    <div class="space-y-3 text-xs">
                        @forelse ($myComments as $comment)
                            @if ($comment->post)
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 space-y-1">
                                    <a href="{{ route('posts.show', $comment->post) }}#diskusi" class="font-bold text-slate-900 dark:text-white hover:text-blue-600 block">
                                        {{ $comment->post->title }}
                                    </a>
                                    <p class="text-slate-600 dark:text-slate-400">"{{ $comment->body }}"</p>
                                </div>
                            @endif
                        @empty
                            <p class="text-slate-500">Belum ada komentar pada berita.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection

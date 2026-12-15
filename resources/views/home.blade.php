@extends('layouts.app')

@section('title', 'Warta BM3 — Portal Berita & Agenda SMK Bina Mandiri Multimedia')

@section('content')
    <!-- FIRST VIEWPORT: Modern Open-Canvas Editorial Split (No Boxed CRUD Card Clutter) -->
    <section class="portal-container pt-6 sm:pt-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Columns 1-7: Lead Story Directly on Open Canvas -->
            <div class="lg:col-span-7 lg:pr-8 lg:border-r lg:border-zinc-200 dark:lg:border-zinc-800">
                @if ($leadPost)
                    <article id="lead-story" class="group space-y-4">
                        <a href="{{ route('posts.show', $leadPost) }}" class="block editorial-photo aspect-[16/9]">
                            <img
                                src="{{ $leadPost->coverUrl() }}"
                                alt="{{ $leadPost->title }}"
                            >
                        </a>

                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-teal-700 dark:text-teal-400">
                                    {{ $leadPost->category->name }}
                                </span>
                                <span class="text-zinc-500 dark:text-zinc-400 tabular-nums-clean">
                                    {{ $leadPost->published_at?->translatedFormat('d F Y') }} ({{ $leadPost->reading_time_minutes }} menit baca)
                                </span>
                            </div>

                            <h1 class="text-2xl sm:text-3xl lg:text-[2.05rem] font-bold leading-[1.18] tracking-[-0.025em] text-zinc-950 dark:text-white">
                                <a href="{{ route('posts.show', $leadPost) }}" class="hover:text-teal-700 dark:hover:text-teal-300 transition-colors">
                                    {{ $leadPost->title }}
                                </a>
                            </h1>

                            <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 leading-relaxed line-clamp-3 sm:line-clamp-2">
                                {{ $leadPost->excerpt }}
                            </p>

                            <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                                <span class="text-xs text-zinc-500 dark:text-zinc-400">
                                    Oleh <strong class="text-zinc-900 dark:text-zinc-200">{{ $leadPost->author->name }}</strong>
                                </span>

                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('posts.show', $leadPost) }}" class="uiv-btn-primary text-sm py-2 px-4">
                                        Baca Liputan
                                    </a>
                                    <a href="{{ route('agendas.index') }}" class="uiv-btn-secondary text-sm py-2 px-3.5">
                                        Lihat Agenda
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endif
            </div>

            <!-- Columns 8-12: Architectural School Agenda Rail -->
            <aside aria-label="Agenda sekolah terdekat" class="lg:col-span-5">
                <div class="uiv-surface p-5 sm:p-6 space-y-5">
                    @if ($nextAgenda)
                        <div class="space-y-3.5" data-countdown-target="{{ $nextAgenda->starts_at->toIso8601String() }}">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-teal-700 dark:text-teal-400">Agenda Terdekat</span>
                                <span class="tabular-nums-clean text-zinc-500 dark:text-zinc-400">
                                    {{ $nextAgenda->starts_at->translatedFormat('d M Y, H:i') }} WIB
                                </span>
                            </div>

                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-zinc-950 dark:text-white leading-snug">
                                    <a href="{{ route('agendas.show', $nextAgenda) }}" class="hover:text-teal-700 dark:hover:text-teal-300 transition-colors">
                                        {{ $nextAgenda->title }}
                                    </a>
                                </h2>
                                <p data-cd-status class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                    {{ $nextAgenda->location }} — {{ $nextAgenda->department_scope }}
                                </p>
                            </div>

                            <div class="grid grid-cols-4 gap-2">
                                <div class="uiv-digit-tile">
                                    <span data-cd-days class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                    <span class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Hari</span>
                                </div>
                                <div class="uiv-digit-tile">
                                    <span data-cd-hours class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                    <span class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Jam</span>
                                </div>
                                <div class="uiv-digit-tile">
                                    <span data-cd-mins class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                    <span class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Menit</span>
                                </div>
                                <div class="uiv-digit-tile">
                                    <span data-cd-secs class="tabular-nums-clean text-lg sm:text-xl font-bold text-teal-700 dark:text-teal-400 leading-none">00</span>
                                    <span class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Detik</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 sm:flex gap-2">
                                <a href="{{ $nextAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-primary text-xs py-2 px-3 sm:grow">
                                    Simpan Google Calendar
                                </a>
                                <a href="{{ route('agendas.ics', $nextAgenda) }}" class="uiv-btn-secondary text-xs py-2 px-3 bg-white dark:bg-zinc-950">
                                    Unduh .ics
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Upcoming Dates List -->
                    <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-zinc-950 dark:text-white">Jadwal Berikutnya</h3>
                            <a href="{{ route('agendas.index') }}" class="text-xs font-semibold text-zinc-600 dark:text-zinc-400 hover:text-zinc-950 dark:hover:text-white hover:underline">
                                Kalender penuh
                            </a>
                        </div>

                        <div class="divide-y divide-zinc-200/70 dark:divide-zinc-800">
                            @foreach ($upcomingAgendas->skip(1)->take(3) as $agendaItem)
                                <div class="py-2.5 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <a href="{{ route('agendas.show', $agendaItem) }}" class="block text-sm font-semibold text-zinc-900 dark:text-zinc-100 hover:text-teal-700 dark:hover:text-teal-300 leading-snug transition-colors">
                                            {{ $agendaItem->title }}
                                        </a>
                                        <p class="text-xs text-zinc-500 dark:text-zinc-400 truncate mt-0.5">
                                            {{ $agendaItem->location }}
                                        </p>
                                    </div>
                                    <time class="tabular-nums-clean text-xs font-semibold text-zinc-700 dark:text-zinc-300 bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 px-2 py-0.5 rounded-md shrink-0">
                                        {{ $agendaItem->starts_at->translatedFormat('d M') }}
                                    </time>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- OPEN MAGAZINE STREAM: Underline Category Tabs + Borderless Editorial Articles (Zero Boxitis, Zero Duplicate Posts) -->
    <section class="portal-container mt-12 pt-9 border-t border-zinc-200 dark:border-zinc-800" aria-labelledby="newsroom-stream-heading">
        <form
            method="GET"
            action="{{ route('home') }}"
            data-live-filter
            data-live-target="home-news-stream"
            class="space-y-4"
        >
            <input type="hidden" name="kategori" value="{{ $selectedCategory }}">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <h2 id="newsroom-stream-heading" class="text-xl sm:text-2xl font-bold tracking-[-0.02em] text-zinc-950 dark:text-white">
                    Berita &amp; Edaran Terbaru
                </h2>

                <div class="w-full md:w-72 relative">
                    <label for="home-search-input" class="sr-only">Cari berita atau pengumuman</label>
                    <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-zinc-400">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input
                        id="home-search-input"
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Cari berita, jurusan, atau PKL..."
                        class="fb-input ps-9 py-2 text-sm bg-zinc-50 dark:bg-zinc-900"
                    >
                    <noscript>
                        <button type="submit" class="uiv-btn-primary mt-2">Cari</button>
                    </noscript>
                </div>
            </div>

            <!-- Clean Underline Category Tabs (Swipeable on Mobile, No Audience Row) -->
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

        <!-- Dynamic Blade Fragment Results -->
        <div id="home-news-stream" class="pt-7 transition-opacity duration-150">
            @fragment('news-stream')
                @if ($posts->isEmpty())
                    <div class="py-12 text-center space-y-3">
                        <h3 class="text-base font-bold text-zinc-950 dark:text-white">Tidak ditemukan artikel yang cocok</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">
                            Coba kata kunci lain atau tampilkan kembali seluruh rubrik berita.
                        </p>
                        <div>
                            <a href="{{ route('home') }}" data-live-reset class="uiv-btn-secondary text-xs py-2 px-3.5">
                                Tampilkan Semua Berita
                            </a>
                        </div>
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

                                <h3 class="text-base sm:text-[1.08rem] font-bold text-zinc-950 dark:text-white leading-snug tracking-[-0.015em]">
                                    <a href="{{ route('posts.show', $post) }}" class="hover:text-teal-700 dark:hover:text-teal-300 transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h3>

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

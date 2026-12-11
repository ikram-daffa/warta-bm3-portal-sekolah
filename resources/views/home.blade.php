@extends('layouts.app')

@section('title', 'Warta BM3 — Portal Berita & Agenda SMK Bina Mandiri Multimedia')

@section('content')
    @php
        $urgentBulletin = $pinnedBulletins->firstWhere('is_urgent', true) ?? $pinnedBulletins->first();
    @endphp

    <!-- FLOWBITE DISMISSIBLE OFFICIAL BULLETIN BANNER -->
    @if ($urgentBulletin)
        <div id="urgent-bulletin-banner" tabindex="-1" class="bg-blue-600 dark:bg-blue-900 text-white border-b border-blue-700 dark:border-blue-800">
            <div class="portal-container py-2.5 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0 text-xs sm:text-sm">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-white text-blue-700 shrink-0">
                        {{ $urgentBulletin->is_urgent ? 'Edaran Penting' : 'Pengumuman' }}
                    </span>
                    <a href="{{ route('posts.show', $urgentBulletin) }}" class="font-medium truncate hover:underline underline-offset-4">
                        {{ $urgentBulletin->title }}
                    </a>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('posts.show', $urgentBulletin) }}" class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-700 hover:bg-blue-800 text-white">
                        Baca Edaran
                    </a>
                    <button
                        type="button"
                        data-dismiss-target="#urgent-bulletin-banner"
                        aria-label="Tutup pengumuman"
                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-blue-100 hover:bg-blue-700 hover:text-white cursor-pointer"
                    >
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- FIRST VIEWPORT: FLOWBITE BENTO HERO OVERLAY + UIVERSE DIGITAL AGENDA RADAR -->
    <section class="portal-container pt-6 pb-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Columns 1-7: Immersive Flowbite Hero Overlay Story Card -->
            <div class="lg:col-span-7 flex">
                @if ($leadPost)
                    <article id="lead-story" class="relative w-full min-h-[400px] sm:min-h-[450px] rounded-2xl overflow-hidden shadow-lg border border-slate-200/60 dark:border-slate-800 group flex flex-col justify-between p-6 sm:p-8 bg-slate-900">
                        <!-- Full-bleed Photo with Smooth Hover Zoom -->
                        <img
                            src="{{ $leadPost->coverUrl() }}"
                            alt="{{ $leadPost->title }}"
                            class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105"
                        >
                        <!-- Natural Dark Photographic Scrim for High Contrast Legibility -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/70 to-slate-950/20" aria-hidden="true"></div>

                        <!-- Top Floating Badges -->
                        <div class="relative z-10 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-600 text-white shadow-sm">
                                    {{ $leadPost->category->name }}
                                </span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-900/75 text-slate-100 border border-white/20 backdrop-blur-xs">
                                    {{ $leadPost->audienceLabel() }}
                                </span>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-slate-900/75 text-slate-200 border border-white/15 backdrop-blur-xs">
                                <svg class="w-3.5 h-3.5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                <span>{{ $leadPost->reading_time_minutes }} menit baca</span>
                            </span>
                        </div>

                        <!-- Bottom Headline, Deck, Author & Uiverse Sliding-Icon CTA -->
                        <div class="relative z-10 space-y-4 pt-16">
                            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold leading-tight text-white">
                                <a href="{{ route('posts.show', $leadPost) }}" class="hover:text-blue-200 transition-colors">
                                    {{ $leadPost->title }}
                                </a>
                            </h1>

                            <p class="text-sm sm:text-base text-slate-200 line-clamp-2 max-w-2xl leading-relaxed">
                                {{ $leadPost->excerpt }}
                            </p>

                            <div class="pt-2 flex flex-wrap items-center justify-between gap-4 border-t border-white/15">
                                <div class="flex items-center gap-2.5 text-xs text-slate-200">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-xs">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($leadPost->author->name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <div class="font-semibold text-white">{{ $leadPost->author->name }}</div>
                                        <div class="text-slate-300 tabular-nums-mono">{{ $leadPost->published_at?->translatedFormat('d M Y') }}</div>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2.5">
                                    <a href="{{ route('posts.show', $leadPost) }}" class="uiv-btn-primary">
                                        <span>Baca Liputan Utama</span>
                                        <span class="uiv-btn-icon">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                                <path d="M5 12h14m-6-6 6 6-6 6"/>
                                            </svg>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endif
            </div>

            <!-- Columns 8-12: Flowbite Agenda Radar Card + Uiverse Digital Countdown + Vertical Timeline -->
            <aside aria-label="Radar agenda sekolah terdekat" class="lg:col-span-5 flex">
                <div class="w-full rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-sm p-5 sm:p-6 flex flex-col justify-between gap-5">
                    @if ($nextAgenda)
                        <div class="space-y-4" data-countdown-target="{{ $nextAgenda->starts_at->toIso8601String() }}">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <rect width="18" height="18" x="3" y="4" rx="2"/>
                                        <line x1="16" x2="16" y1="2" y2="6"/>
                                        <line x1="8" x2="8" y1="2" y2="6"/>
                                        <line x1="3" x2="21" y1="10" y2="10"/>
                                    </svg>
                                    <span>Agenda Terdekat</span>
                                </span>
                                <span class="text-xs font-semibold tabular-nums-mono text-slate-500 dark:text-slate-400">
                                    {{ $nextAgenda->starts_at->translatedFormat('d M Y, H:i') }} WIB
                                </span>
                            </div>

                            <div>
                                <h2 class="text-lg font-bold text-slate-900 dark:text-white leading-snug">
                                    <a href="{{ route('agendas.show', $nextAgenda) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                        {{ $nextAgenda->title }}
                                    </a>
                                </h2>
                                <p data-cd-status class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    {{ $nextAgenda->location }} ({{ $nextAgenda->department_scope }})
                                </p>
                            </div>

                            <!-- Uiverse 4-Tile Digital Countdown -->
                            <div class="grid grid-cols-4 gap-2.5">
                                <div class="uiv-digit-tile">
                                    <span data-cd-days class="tabular-nums-mono text-xl sm:text-2xl font-bold leading-none">00</span>
                                    <span class="text-xs text-slate-400 mt-1">Hari</span>
                                </div>
                                <div class="uiv-digit-tile">
                                    <span data-cd-hours class="tabular-nums-mono text-xl sm:text-2xl font-bold leading-none">00</span>
                                    <span class="text-xs text-slate-400 mt-1">Jam</span>
                                </div>
                                <div class="uiv-digit-tile">
                                    <span data-cd-mins class="tabular-nums-mono text-xl sm:text-2xl font-bold leading-none">00</span>
                                    <span class="text-xs text-slate-400 mt-1">Menit</span>
                                </div>
                                <div class="uiv-digit-tile">
                                    <span data-cd-secs class="tabular-nums-mono text-xl sm:text-2xl font-bold text-blue-400 leading-none">00</span>
                                    <span class="text-xs text-slate-400 mt-1">Detik</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <a href="{{ $nextAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-primary text-xs py-2 px-3.5 grow justify-center">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/>
                                    </svg>
                                    <span>Simpan Google Calendar</span>
                                </a>
                                <a href="{{ route('agendas.ics', $nextAgenda) }}" class="uiv-btn-secondary text-xs py-2 px-3.5">
                                    Unduh .ics
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Flowbite Vertical Timeline for Upcoming Agendas -->
                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Linimasa Kegiatan Berikutnya</h3>
                            <a href="{{ route('agendas.index') }}" class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                                Kalender penuh
                            </a>
                        </div>

                        <ol class="relative border-s border-slate-200 dark:border-slate-700 ms-2.5 space-y-3">
                            @foreach ($upcomingAgendas->skip(1)->take(3) as $agendaItem)
                                <li class="ms-4">
                                    <span class="absolute flex items-center justify-center w-5 h-5 bg-blue-100 rounded-full -start-2.5 ring-4 ring-white dark:ring-gray-900 dark:bg-blue-900">
                                        <svg class="w-2.5 h-2.5 text-blue-700 dark:text-blue-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M20 4a2 2 0 0 0-2-2h-2V1a1 1 0 0 0-2 0v1h-3V1a1 1 0 0 0-2 0v1H6V1a1 1 0 0 0-2 0v1H2a2 2 0 0 0-2 2v2h20V4ZM0 18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8H0v10Zm5-8h10a1 1 0 0 1 0 2H5a1 1 0 0 1 0-2Z"/>
                                        </svg>
                                    </span>
                                    <div class="flex items-baseline justify-between gap-2">
                                        <a href="{{ route('agendas.show', $agendaItem) }}" class="text-xs font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 line-clamp-1">
                                            {{ $agendaItem->title }}
                                        </a>
                                        <time class="tabular-nums-mono text-xs text-slate-500 dark:text-slate-400 shrink-0">
                                            {{ $agendaItem->starts_at->translatedFormat('d M') }}
                                        </time>
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                                        {{ $agendaItem->location }}
                                    </p>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- PINNED OFFICIAL BULLETINS (FLOWBITE FEATURE CALLOUT CARDS) -->
    @if ($pinnedBulletins->isNotEmpty())
        <section class="portal-container pt-4" aria-label="Edaran resmi disematkan">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($pinnedBulletins->take(2) as $bulletin)
                    <article class="uiv-card p-5 flex items-start gap-4">
                        <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl shrink-0 {{ $bulletin->is_urgent ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/70 dark:text-amber-300' : 'bg-blue-50 text-blue-600 dark:bg-blue-950/70 dark:text-blue-300' }}">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="m3 11 18-5v12L3 14v-3z"/>
                                <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>
                            </svg>
                        </div>
                        <div class="min-w-0 grow space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $bulletin->is_urgent ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-200' }}">
                                    {{ $bulletin->is_urgent ? 'Edaran Penting' : 'Disematkan' }}
                                </span>
                                <span class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $bulletin->audienceLabel() }}
                                </span>
                                <span class="text-xs tabular-nums-mono text-slate-500 dark:text-slate-400 ms-auto">
                                    {{ $bulletin->published_at?->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                                <a href="{{ route('posts.show', $bulletin) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                    {{ $bulletin->title }}
                                </a>
                            </h2>
                            <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-1">
                                {{ $bulletin->excerpt }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <!-- LIVE FILTERABLE NEWSROOM HUB (UIVERSE SEARCH + FLOWBITE 3-COLUMN BLOG CARDS) -->
    <section class="portal-container pt-10" aria-labelledby="newsroom-stream-heading">
        <form
            method="GET"
            action="{{ route('home') }}"
            data-live-filter
            data-live-target="home-news-stream"
            class="p-5 sm:p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4"
        >
            <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
            <input type="hidden" name="audiens" value="{{ $selectedAudience }}">

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h2 id="newsroom-stream-heading" class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                        Jelajahi Berita &amp; Liputan Sekolah
                    </h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                        Filter instan per kategori atau sasaran pembaca tanpa memuat ulang halaman.
                    </p>
                </div>

                <!-- Uiverse Search Input with Leading SVG & Ctrl+K KBD Shortcut -->
                <div class="w-full lg:w-[27rem] relative">
                    <label for="home-search-input" class="sr-only">Cari berita atau pengumuman</label>
                    <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3.5 text-slate-400">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input
                        id="home-search-input"
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Cari berita, lomba, PKL, edaran..."
                        class="fb-input ps-10 sm:pe-16"
                    >
                    <div class="pointer-events-none absolute inset-y-0 end-2.5 hidden sm:flex items-center">
                        <kbd class="px-2 py-0.5 text-xs font-semibold text-slate-500 bg-slate-100 border border-slate-200 rounded-md dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700">
                            Ctrl K
                        </kbd>
                    </div>
                    <noscript>
                        <button type="submit" class="uiv-btn-primary mt-2">Cari</button>
                    </noscript>
                </div>
            </div>

            <!-- Uiverse Pill Tabs for Categories & Audience -->
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        data-filter-set
                        data-filter-field="kategori"
                        data-filter-value=""
                        aria-pressed="{{ $selectedCategory === '' ? 'true' : 'false' }}"
                        class="uiv-pill {{ $selectedCategory === '' ? 'is-active' : '' }}"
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
                            class="uiv-pill {{ $selectedCategory === $category->slug ? 'is-active' : '' }}"
                        >
                            <span>{{ $category->name }}</span>
                            <span class="tabular-nums-mono text-xs opacity-80">({{ $category->published_posts_count }})</span>
                        </button>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 mr-1">Sasaran pembaca:</span>
                    @foreach (['all' => 'Semua Warga', 'students' => 'Siswa', 'teachers' => 'Guru & Staf', 'parents' => 'Wali Murid'] as $audKey => $audName)
                        <button
                            type="button"
                            data-filter-set
                            data-filter-field="audiens"
                            data-filter-value="{{ $audKey }}"
                            aria-pressed="{{ $selectedAudience === $audKey ? 'true' : 'false' }}"
                            class="uiv-pill text-xs py-1 px-3 {{ $selectedAudience === $audKey ? 'is-active' : '' }}"
                        >
                            {{ $audName }}
                        </button>
                    @endforeach
                </div>
            </div>
        </form>

        <!-- Dynamic Blade Fragment Result Grid -->
        <div id="home-news-stream" class="pt-6 transition-opacity duration-150">
            @fragment('news-stream')
                @if ($isFiltering)
                    <div class="mb-5 px-4 py-3 rounded-xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-900 flex flex-wrap items-center justify-between gap-2 text-xs text-blue-900 dark:text-blue-200">
                        <span>
                            Menampilkan <strong class="font-bold">{{ $posts->total() }}</strong> artikel
                            @if ($searchQuery !== '')
                                untuk pencarian <strong class="font-bold">"{{ $searchQuery }}"</strong>
                            @endif
                        </span>
                        <a href="{{ route('home') }}" data-live-reset class="font-bold text-blue-700 dark:text-blue-300 hover:underline">
                            Reset semua filter
                        </a>
                    </div>
                @endif

                @if ($posts->isEmpty())
                    <div class="py-14 px-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 text-center space-y-3">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-500 mx-auto">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/>
                                <path d="m21 21-4.3-4.3"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Belum ada artikel yang cocok</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md mx-auto">
                            Coba kata kunci lain atau tampilkan kembali seluruh kategori berita sekolah.
                        </p>
                        <div>
                            <a href="{{ route('home') }}" data-live-reset class="uiv-btn-secondary text-xs">Tampilkan Semua Berita</a>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($posts as $post)
                            <article class="uiv-card flex flex-col justify-between group">
                                <div>
                                    <!-- Card Cover Image with Floating Badges -->
                                    <a href="{{ route('posts.show', $post) }}" class="relative block aspect-video overflow-hidden bg-slate-100 dark:bg-slate-800">
                                        <img
                                            src="{{ $post->coverUrl() }}"
                                            alt="{{ $post->title }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        >
                                        <div class="absolute top-3 start-3 flex flex-wrap gap-1.5">
                                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-900/80 text-white backdrop-blur-xs">
                                                {{ $post->category->name }}
                                            </span>
                                            @if ($post->is_urgent)
                                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-red-600 text-white">
                                                    Penting
                                                </span>
                                            @endif
                                        </div>
                                        <span class="absolute bottom-3 end-3 px-2.5 py-0.5 rounded-md text-xs font-medium bg-slate-900/80 text-slate-100 backdrop-blur-xs">
                                            {{ $post->reading_time_minutes }} mnt baca
                                        </span>
                                    </a>

                                    <!-- Card Body -->
                                    <div class="p-5 space-y-2.5">
                                        <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                                            <span class="font-medium text-blue-600 dark:text-blue-400">{{ $post->audienceLabel() }}</span>
                                            <span class="tabular-nums-mono">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                        </div>

                                        <h3 class="text-lg font-bold leading-snug text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors line-clamp-2">
                                            <a href="{{ route('posts.show', $post) }}">
                                                {{ $post->title }}
                                            </a>
                                        </h3>

                                        <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                            {{ $post->excerpt }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Card Footer: Author Avatar & Comments Counter -->
                                <div class="px-5 py-3.5 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/60 dark:bg-slate-900/40 flex items-center justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-200 font-bold shrink-0">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($post->author->name, 0, 1)) }}
                                        </span>
                                        <span class="font-semibold text-slate-700 dark:text-slate-300 truncate">
                                            {{ $post->author->name }}
                                        </span>
                                    </div>

                                    <span class="inline-flex items-center gap-1 text-slate-500 dark:text-slate-400 shrink-0">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                        </svg>
                                        <span class="tabular-nums-mono">{{ $post->approved_comments_count }}</span>
                                    </span>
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

    <!-- FLOWBITE STUDENT JOURNALISM CTA BLOCK -->
    <section class="portal-container pt-12">
        <div class="p-6 sm:p-8 rounded-2xl bg-slate-900 dark:bg-blue-950/60 border border-slate-800 dark:border-blue-900 text-white grid grid-cols-1 lg:grid-cols-12 gap-6 items-center shadow-md">
            <div class="lg:col-span-8 space-y-2">
                <h2 class="text-xl sm:text-2xl font-bold text-white">
                    Kirim Liputan Ekskul atau Ajukan Jadwal Kegiatan Kelas
                </h2>
                <p class="text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Pengurus OSIS dan ekstrakurikuler dapat menyusun draf artikel melalui editor kaya, lalu Pembina meninjau dan menyetujui publikasi secara transparan dari Meja Kurasi.
                </p>
            </div>
            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-3">
                @auth
                    @if (auth()->user()->canAccessEditorialDesk())
                        <a href="{{ route('editorial.posts.create') }}" class="uiv-btn-primary">
                            <span>Tulis Naskah Baru</span>
                        </a>
                    @endif
                    <a href="{{ route('dashboard.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/20 transition-colors">
                        Buka Dasbor
                    </a>
                @else
                    <a href="{{ route('login') }}" class="uiv-btn-primary">
                        <span>Masuk Meja Redaksi</span>
                        <span class="uiv-btn-icon">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </span>
                    </a>
                    <a href="{{ route('agendas.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/20 transition-colors">
                        Lihat Agenda
                    </a>
                @endauth
            </div>
        </div>
    </section>
@endsection

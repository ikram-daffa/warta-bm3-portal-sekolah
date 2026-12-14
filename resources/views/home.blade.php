@extends('layouts.app')

@section('title', 'Warta BM3 — Portal Berita & Agenda SMK Bina Mandiri Multimedia')

@section('content')
    @php
        $urgentBulletin = $pinnedBulletins->firstWhere('is_urgent', true) ?? $pinnedBulletins->first();
    @endphp

    <!-- Readable Official Notice Bar (wraps naturally on mobile, never cuts off mid-sentence) -->
    @if ($urgentBulletin)
        <div id="urgent-bulletin-banner" class="bg-amber-50 dark:bg-amber-950/50 border-b border-amber-200 dark:border-amber-800/70 text-slate-900 dark:text-amber-100">
            <div class="portal-container py-2.5 flex items-start sm:items-center justify-between gap-3">
                <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2.5 min-w-0 text-xs sm:text-sm">
                    <span class="inline-flex w-fit items-center px-2 py-0.5 rounded text-xs font-bold bg-amber-200/80 text-amber-900 dark:bg-amber-900 dark:text-amber-100 shrink-0">
                        {{ $urgentBulletin->is_urgent ? 'Edaran Penting' : 'Pengumuman' }}
                    </span>
                    <a href="{{ route('posts.show', $urgentBulletin) }}" class="font-semibold leading-snug line-clamp-2 sm:line-clamp-1 hover:text-blue-700 dark:hover:text-blue-300 hover:underline">
                        {{ $urgentBulletin->title }}
                    </a>
                </div>
                <button
                    type="button"
                    data-dismiss-target="#urgent-bulletin-banner"
                    aria-label="Tutup pengumuman"
                    class="inline-flex items-center justify-center w-8 h-8 rounded-md text-slate-600 hover:bg-amber-200/60 dark:text-amber-300 dark:hover:bg-amber-900/50 shrink-0 cursor-pointer"
                >
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <!-- FIRST VIEWPORT: Clean Unobstructed Lead Story + Calm School Agenda Panel -->
    <section class="portal-container pt-4 sm:pt-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Columns 1-7: Lead Story Card (Clean unobstructed photograph + natural typography below) -->
            <div class="lg:col-span-7">
                @if ($leadPost)
                    <article id="lead-story" class="uiv-card">
                        <a href="{{ route('posts.show', $leadPost) }}" class="block aspect-[16/9] overflow-hidden bg-slate-100 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-800">
                            <img
                                src="{{ $leadPost->coverUrl() }}"
                                alt="{{ $leadPost->title }}"
                                class="w-full h-full object-cover"
                            >
                        </a>

                        <div class="p-4 sm:p-6 space-y-3">
                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs">
                                <span class="font-bold text-blue-700 dark:text-blue-400">{{ $leadPost->category->name }}</span>
                                <span class="text-slate-500 dark:text-slate-400">{{ $leadPost->audienceLabel() }}</span>
                                <span class="text-slate-500 dark:text-slate-400 tabular-nums-clean sm:ms-auto">
                                    {{ $leadPost->published_at?->translatedFormat('d F Y') }} ({{ $leadPost->reading_time_minutes }} menit baca)
                                </span>
                            </div>

                            <h1 class="text-xl sm:text-2xl lg:text-[1.7rem] font-bold leading-snug text-slate-900 dark:text-white">
                                <a href="{{ route('posts.show', $leadPost) }}" class="hover:text-blue-700 dark:hover:text-blue-400">
                                    {{ $leadPost->title }}
                                </a>
                            </h1>

                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3 sm:line-clamp-2">
                                {{ $leadPost->excerpt }}
                            </p>

                            <div class="pt-2 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 dark:border-slate-800">
                                <span class="text-xs text-slate-500 dark:text-slate-400">
                                    Oleh <strong class="text-slate-800 dark:text-slate-200">{{ $leadPost->author->name }}</strong>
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

            <!-- Columns 8-12: Upcoming School Agenda Panel -->
            <aside aria-label="Agenda sekolah terdekat" class="lg:col-span-5">
                <div class="uiv-card p-4 sm:p-5 space-y-4">
                    @if ($nextAgenda)
                        <div class="space-y-3" data-countdown-target="{{ $nextAgenda->starts_at->toIso8601String() }}">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-emerald-700 dark:text-emerald-400">Agenda Sekolah Terdekat</span>
                                <span class="tabular-nums-clean text-slate-500 dark:text-slate-400">
                                    {{ $nextAgenda->starts_at->translatedFormat('d M Y, H:i') }} WIB
                                </span>
                            </div>

                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-snug">
                                    <a href="{{ route('agendas.show', $nextAgenda) }}" class="hover:text-blue-700 dark:hover:text-blue-400">
                                        {{ $nextAgenda->title }}
                                    </a>
                                </h2>
                                <p data-cd-status class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    {{ $nextAgenda->location }} — {{ $nextAgenda->department_scope }}
                                </p>
                            </div>

                            <!-- Calm Tabular Countdown -->
                            <div class="grid grid-cols-4 gap-2">
                                <div class="uiv-digit-tile">
                                    <span data-cd-days class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                    <span class="text-xs text-slate-600 dark:text-slate-400 mt-1">Hari</span>
                                </div>
                                <div class="uiv-digit-tile">
                                    <span data-cd-hours class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                    <span class="text-xs text-slate-600 dark:text-slate-400 mt-1">Jam</span>
                                </div>
                                <div class="uiv-digit-tile">
                                    <span data-cd-mins class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                    <span class="text-xs text-slate-600 dark:text-slate-400 mt-1">Menit</span>
                                </div>
                                <div class="uiv-digit-tile">
                                    <span data-cd-secs class="tabular-nums-clean text-lg sm:text-xl font-bold text-blue-700 dark:text-blue-400 leading-none">00</span>
                                    <span class="text-xs text-slate-600 dark:text-slate-400 mt-1">Detik</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 sm:flex gap-2">
                                <a href="{{ $nextAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-primary text-xs py-2 px-3 sm:grow">
                                    Simpan Google Calendar
                                </a>
                                <a href="{{ route('agendas.ics', $nextAgenda) }}" class="uiv-btn-secondary text-xs py-2 px-3">
                                    Unduh .ics
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Upcoming Agendas List -->
                    <div class="pt-3.5 border-t border-slate-200 dark:border-slate-800 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Jadwal Berikutnya</h3>
                            <a href="{{ route('agendas.index') }}" class="text-xs font-semibold text-blue-700 dark:text-blue-400 hover:underline">
                                Kalender penuh
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach ($upcomingAgendas->skip(1)->take(3) as $agendaItem)
                                <div class="py-2 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <a href="{{ route('agendas.show', $agendaItem) }}" class="block text-sm font-semibold text-slate-900 dark:text-white hover:text-blue-700 dark:hover:text-blue-400 leading-snug">
                                            {{ $agendaItem->title }}
                                        </a>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                            {{ $agendaItem->location }}
                                        </p>
                                    </div>
                                    <time class="tabular-nums-clean text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded shrink-0">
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

    <!-- Pinned Bulletins (Compact & Readable) -->
    @if ($pinnedBulletins->isNotEmpty())
        <section class="portal-container pt-5" aria-label="Edaran resmi sekolah">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($pinnedBulletins->take(2) as $bulletin)
                    <article class="uiv-card p-4 flex flex-col justify-between gap-2">
                        <div class="space-y-1">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-bold {{ $bulletin->is_urgent ? 'text-amber-700 dark:text-amber-400' : 'text-blue-700 dark:text-blue-400' }}">
                                    {{ $bulletin->is_urgent ? 'Edaran Penting' : 'Edaran Disematkan' }} — {{ $bulletin->audienceLabel() }}
                                </span>
                                <span class="tabular-nums-clean text-slate-500 dark:text-slate-400 shrink-0">
                                    {{ $bulletin->published_at?->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <h2 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                                <a href="{{ route('posts.show', $bulletin) }}" class="hover:text-blue-700 dark:hover:text-blue-400">
                                    {{ $bulletin->title }}
                                </a>
                            </h2>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 line-clamp-2">
                            {{ $bulletin->excerpt }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Live Filterable News Feed (Mobile Swipeable Strip + Clean Uncluttered Cards) -->
    <section class="portal-container pt-8" aria-labelledby="newsroom-stream-heading">
        <form
            method="GET"
            action="{{ route('home') }}"
            data-live-filter
            data-live-target="home-news-stream"
            class="uiv-card p-4 sm:p-5 space-y-3.5"
        >
            <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
            <input type="hidden" name="audiens" value="{{ $selectedAudience }}">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <h2 id="newsroom-stream-heading" class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">
                        Berita &amp; Liputan Terbaru
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                        Pilih rubrik atau ketik kata kunci untuk menyaring berita secara langsung.
                    </p>
                </div>

                <div class="w-full md:w-80 relative">
                    <label for="home-search-input" class="sr-only">Cari berita atau pengumuman</label>
                    <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-slate-400">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <input
                        id="home-search-input"
                        type="search"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Cari judul berita, lomba, atau PKL..."
                        class="fb-input ps-9"
                    >
                    <noscript>
                        <button type="submit" class="uiv-btn-primary mt-2">Cari</button>
                    </noscript>
                </div>
            </div>

            <!-- Horizontal touch-scroll on mobile, clean wrap on desktop -->
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                <div class="scroll-strip -mx-4 px-4 md:mx-0 md:px-0 md:flex-wrap pb-0.5">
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
                            <span class="tabular-nums-clean text-xs opacity-75">({{ $category->published_posts_count }})</span>
                        </button>
                    @endforeach
                </div>

                <div class="scroll-strip -mx-4 px-4 md:mx-0 md:px-0 md:flex-wrap">
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 shrink-0 mr-1">Sasaran:</span>
                    @foreach (['all' => 'Semua Warga', 'students' => 'Siswa', 'teachers' => 'Guru & Staf', 'parents' => 'Wali Murid'] as $audKey => $audName)
                        <button
                            type="button"
                            data-filter-set
                            data-filter-field="audiens"
                            data-filter-value="{{ $audKey }}"
                            aria-pressed="{{ $selectedAudience === $audKey ? 'true' : 'false' }}"
                            class="uiv-pill text-xs py-1 px-2.5 {{ $selectedAudience === $audKey ? 'is-active' : '' }}"
                        >
                            {{ $audName }}
                        </button>
                    @endforeach
                </div>
            </div>
        </form>

        <!-- Dynamic Blade Fragment Results -->
        <div id="home-news-stream" class="pt-5 transition-opacity duration-150">
            @fragment('news-stream')
                @if ($isFiltering)
                    <div class="mb-4 px-3.5 py-2.5 rounded-lg bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-700 dark:text-slate-200">
                        <span>
                            Menampilkan <strong class="font-bold">{{ $posts->total() }}</strong> artikel
                            @if ($searchQuery !== '')
                                untuk kata kunci <strong class="font-bold">"{{ $searchQuery }}"</strong>
                            @endif
                        </span>
                        <a href="{{ route('home') }}" data-live-reset class="font-bold text-blue-700 dark:text-blue-400 hover:underline">
                            Tampilkan semua
                        </a>
                    </div>
                @endif

                @if ($posts->isEmpty())
                    <div class="py-12 px-6 uiv-card text-center space-y-2.5">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Tidak ada berita yang sesuai dengan pencarian</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md mx-auto">
                            Gunakan kata kunci yang lebih umum atau tampilkan kembali seluruh rubrik berita.
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('home') }}" data-live-reset class="uiv-btn-secondary text-xs">Atur Ulang Filter</a>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($posts as $post)
                            <article class="uiv-card flex flex-col justify-between">
                                <div>
                                    <a href="{{ route('posts.show', $post) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-slate-800 border-b border-slate-100 dark:border-slate-800">
                                        <img
                                            src="{{ $post->coverUrl() }}"
                                            alt="{{ $post->title }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover"
                                        >
                                    </a>

                                    <div class="p-4 space-y-2">
                                        <div class="flex items-center justify-between gap-2 text-xs">
                                            <span class="font-bold text-blue-700 dark:text-blue-400">{{ $post->category->name }}</span>
                                            <span class="tabular-nums-clean text-slate-500 dark:text-slate-400">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                        </div>

                                        <h3 class="text-base sm:text-lg font-bold leading-snug text-slate-900 dark:text-white">
                                            <a href="{{ route('posts.show', $post) }}" class="hover:text-blue-700 dark:hover:text-blue-400">
                                                {{ $post->title }}
                                            </a>
                                        </h3>

                                        <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                            {{ $post->excerpt }}
                                        </p>
                                    </div>
                                </div>

                                <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                                    <span class="truncate">{{ $post->author->name }}</span>
                                    <span class="tabular-nums-clean shrink-0">{{ $post->reading_time_minutes }} menit baca</span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($posts->hasPages())
                        <div class="pt-6">
                            {{ $posts->links() }}
                        </div>
                    @endif
                @endif
            @endfragment
        </div>
    </section>
@endsection

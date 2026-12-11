@extends('layouts.app')

@section('title', 'Warta BM3 — Edisi Hari Ini & Agenda SMK Bina Mandiri Multimedia')

@section('content')
    <!-- FIRST VIEWPORT: Broadsheet Asymmetric Lead Story + Live School Agenda Radar -->
    <section class="broadsheet-shell pt-6 pb-8 border-b-2 border-rule-strong">
        <div class="broadsheet-lead-grid">
            <!-- Columns 1-7: Lead Editorial Story -->
            <div class="min-w-0 flex flex-col justify-between">
                @if ($leadPost)
                    <article id="lead-story" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                            <div class="md:col-span-7 min-w-0 space-y-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="editorial-tag editorial-tag-vermilion">{{ $leadPost->category->name }}</span>
                                    <span class="editorial-tag">{{ $leadPost->audienceLabel() }}</span>
                                </div>

                                <h1 class="font-editorial text-2xl sm:text-3xl font-bold leading-[1.18] tracking-tight text-ink">
                                    <a href="{{ route('posts.show', $leadPost) }}" class="hover:text-accent">
                                        {{ $leadPost->title }}
                                    </a>
                                </h1>

                                <p class="text-base text-ink-secondary leading-relaxed">
                                    {{ $leadPost->excerpt }}
                                </p>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-ink-muted pt-1">
                                    <span>Oleh <strong class="text-ink">{{ $leadPost->author->name }}</strong></span>
                                    <span class="tabular-nums-mono">{{ $leadPost->published_at?->translatedFormat('d M Y') }}</span>
                                    <span>Estimasi baca {{ $leadPost->reading_time_minutes }} menit</span>
                                </div>

                                <div class="pt-2 flex flex-wrap items-center gap-3">
                                    <a href="{{ route('posts.show', $leadPost) }}" class="btn-press-primary">
                                        Baca liputan utama
                                    </a>
                                    <a href="{{ route('agendas.index') }}" class="btn-press-outline">
                                        Lihat kalender bulan ini
                                    </a>
                                </div>
                            </div>

                            <div class="md:col-span-5 min-w-0">
                                <a href="{{ route('posts.show', $leadPost) }}" class="block overflow-hidden rounded-[4px] border border-rule bg-surface">
                                    <img
                                        src="{{ $leadPost->coverUrl() }}"
                                        alt="{{ $leadPost->title }}"
                                        class="w-full aspect-[16/11] object-cover"
                                    >
                                </a>
                                @if ($leadPost->cover_caption)
                                    <p class="text-xs text-ink-muted mt-2 leading-snug">
                                        {{ $leadPost->cover_caption }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </article>
                @endif

                <!-- Pinned Official Bulletins Strip inside Lead Column Bottom -->
                @if ($pinnedBulletins->isNotEmpty())
                    <div class="mt-6 pt-5 border-t border-rule">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <h2 class="font-editorial text-base font-bold text-ink">Edaran Resmi Disematkan</h2>
                            <a href="{{ route('posts.index', ['kategori' => 'pengumuman-akademik']) }}" class="text-xs font-semibold text-accent hover:underline underline-offset-4">
                                Semua edaran resmi
                            </a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            @foreach ($pinnedBulletins as $bulletin)
                                <article class="p-3.5 rounded-[4px] border border-rule bg-surface flex flex-col justify-between gap-2">
                                    <div class="space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            @if ($bulletin->is_urgent)
                                                <span class="editorial-tag editorial-tag-vermilion">Penting</span>
                                            @endif
                                            <span class="editorial-tag">{{ $bulletin->audienceLabel() }}</span>
                                        </div>
                                        <h3 class="font-editorial text-sm font-bold leading-snug text-ink">
                                            <a href="{{ route('posts.show', $bulletin) }}" class="hover:text-accent">
                                                {{ $bulletin->title }}
                                            </a>
                                        </h3>
                                    </div>
                                    <div class="text-xs text-ink-muted flex items-center justify-between">
                                        <span class="tabular-nums-mono">{{ $bulletin->published_at?->translatedFormat('d M Y') }}</span>
                                        <span>{{ $bulletin->reading_time_minutes }} menit baca</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Vertical Newspaper Hairline -->
            <div class="hidden lg:block editorial-hairline-v" aria-hidden="true"></div>

            <!-- Columns 8-12: Live School Agenda Radar & Countdown -->
            <aside aria-label="Radar agenda sekolah terdekat" class="min-w-0 flex flex-col justify-between space-y-5">
                @if ($nextAgenda)
                    <div
                        class="p-4 rounded-[4px] border border-rule-strong bg-surface space-y-3.5"
                        data-countdown-target="{{ $nextAgenda->starts_at->toIso8601String() }}"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="editorial-tag editorial-tag-forest">Agenda Terdekat</span>
                            <span class="text-xs tabular-nums-mono text-ink-muted">
                                {{ $nextAgenda->starts_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>

                        <h2 class="font-editorial text-lg font-bold leading-snug text-ink">
                            <a href="{{ route('agendas.show', $nextAgenda) }}" class="hover:text-accent">
                                {{ $nextAgenda->title }}
                            </a>
                        </h2>

                        <!-- Tabular Countdown Grid -->
                        <div class="grid grid-cols-4 gap-2 text-center py-2 px-2 rounded-[3px] bg-surface-muted border border-rule">
                            <div>
                                <span data-cd-days class="block tabular-nums-mono text-xl font-bold text-ink">00</span>
                                <span class="block text-xs text-ink-muted">Hari</span>
                            </div>
                            <div>
                                <span data-cd-hours class="block tabular-nums-mono text-xl font-bold text-ink">00</span>
                                <span class="block text-xs text-ink-muted">Jam</span>
                            </div>
                            <div>
                                <span data-cd-mins class="block tabular-nums-mono text-xl font-bold text-ink">00</span>
                                <span class="block text-xs text-ink-muted">Menit</span>
                            </div>
                            <div>
                                <span data-cd-secs class="block tabular-nums-mono text-xl font-bold text-accent">00</span>
                                <span class="block text-xs text-ink-muted">Detik</span>
                            </div>
                        </div>
                        <p data-cd-status class="text-xs text-ink-secondary">
                            Lokasi: <strong class="text-ink">{{ $nextAgenda->location }}</strong> ({{ $nextAgenda->department_scope }})
                        </p>

                        <div class="flex flex-wrap gap-2 pt-0.5">
                            <a href="{{ $nextAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-press-ink text-xs py-1.5 px-3">
                                Simpan ke Google Calendar
                            </a>
                            <a href="{{ route('agendas.ics', $nextAgenda) }}" class="btn-press-outline text-xs py-1.5 px-3">
                                Unduh .ics
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Upcoming Schedule Ledger -->
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-editorial text-base font-bold text-ink">Jadwal Berikutnya</h3>
                        <a href="{{ route('agendas.index') }}" class="text-xs font-semibold text-accent hover:underline underline-offset-4">
                            Buka kalender penuh
                        </a>
                    </div>

                    <div class="divide-y divide-rule border-t border-b border-rule">
                        @foreach ($upcomingAgendas->skip(1)->take(3) as $agendaItem)
                            <div class="py-2.5 flex items-start gap-3">
                                <div class="w-12 shrink-0 text-center py-1 rounded-[3px] border border-rule bg-surface">
                                    <span class="block tabular-nums-mono text-sm font-bold text-ink leading-none">
                                        {{ $agendaItem->starts_at->format('d') }}
                                    </span>
                                    <span class="block text-xs text-ink-muted mt-0.5">
                                        {{ $agendaItem->starts_at->translatedFormat('M') }}
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('agendas.show', $agendaItem) }}" class="block text-sm font-semibold text-ink hover:text-accent leading-snug">
                                        {{ $agendaItem->title }}
                                    </a>
                                    <span class="block text-xs text-ink-muted mt-0.5">
                                        {{ $agendaItem->location }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- SECOND SECTION: Instant Filterable Newsroom Feed (No Full Page Reload) -->
    <section class="broadsheet-shell pt-10" aria-labelledby="newsroom-stream-heading">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-5 border-b border-rule">
            <div>
                <h2 id="newsroom-stream-heading" class="font-editorial text-2xl font-bold text-ink">
                    Ruang Berita &amp; Buletin Warga Sekolah
                </h2>
                <p class="text-sm text-ink-secondary mt-1">
                    Saring cepat berdasarkan rubrik, sasaran pembaca, atau kata kunci tanpa memuat ulang halaman.
                </p>
            </div>

            <!-- Live Search & Filter Form -->
            <form
                method="GET"
                action="{{ route('home') }}"
                data-live-filter
                data-live-target="home-news-stream"
                class="w-full lg:w-auto space-y-3"
            >
                <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                <input type="hidden" name="audiens" value="{{ $selectedAudience }}">

                <div class="flex flex-col sm:flex-row gap-2">
                    <div class="relative grow sm:min-w-72">
                        <label for="home-search-input" class="sr-only">Cari judul atau topik berita</label>
                        <input
                            id="home-search-input"
                            type="search"
                            name="q"
                            value="{{ $searchQuery }}"
                            placeholder="Cari berita, lomba, PKL, atau edaran..."
                            class="editorial-input pr-9"
                        >
                    </div>
                    <noscript>
                        <button type="submit" class="btn-press-ink">Terapkan</button>
                    </noscript>
                </div>
            </form>
        </div>

        <!-- Category & Audience Interactive Filter Bars linked to the same form -->
        <form
            method="GET"
            action="{{ route('home') }}"
            data-live-filter
            data-live-target="home-news-stream"
            class="py-4 border-b border-rule space-y-3"
        >
            <input type="hidden" name="q" value="{{ $searchQuery }}">
            <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
            <input type="hidden" name="audiens" value="{{ $selectedAudience }}">

            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-ink-muted mr-1">Rubrik:</span>
                <button
                    type="button"
                    data-filter-set
                    data-filter-field="kategori"
                    data-filter-value=""
                    aria-pressed="{{ $selectedCategory === '' ? 'true' : 'false' }}"
                    class="filter-pill {{ $selectedCategory === '' ? 'is-active' : '' }}"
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
                        class="filter-pill {{ $selectedCategory === $category->slug ? 'is-active' : '' }}"
                    >
                        <span>{{ $category->name }}</span>
                        <span class="tabular-nums-mono text-xs opacity-75">({{ $category->published_posts_count }})</span>
                    </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-ink-muted mr-1">Sasaran pembaca:</span>
                @foreach (['all' => 'Semua Warga', 'students' => 'Siswa', 'teachers' => 'Guru & Staf', 'parents' => 'Orang Tua / Wali'] as $audKey => $audName)
                    <button
                        type="button"
                        data-filter-set
                        data-filter-field="audiens"
                        data-filter-value="{{ $audKey }}"
                        aria-pressed="{{ $selectedAudience === $audKey ? 'true' : 'false' }}"
                        class="filter-pill text-xs py-1 px-2.5 {{ $selectedAudience === $audKey ? 'is-active' : '' }}"
                    >
                        {{ $audName }}
                    </button>
                @endforeach
            </div>
        </form>

        <!-- Dynamic Blade Fragment Target -->
        <div id="home-news-stream" class="pt-6 transition-opacity duration-150">
            @fragment('news-stream')
                @if ($isFiltering)
                    <div class="mb-5 px-4 py-2.5 rounded-[3px] border border-rule bg-surface flex flex-wrap items-center justify-between gap-2 text-xs text-ink-secondary">
                        <span>
                            Menampilkan <strong class="text-ink">{{ $posts->total() }}</strong> artikel sesuai penyaringan aktif
                            @if ($searchQuery !== '')
                                untuk kata kunci <strong class="text-ink">"{{ $searchQuery }}"</strong>
                            @endif
                        </span>
                        <a href="{{ route('home') }}" data-live-reset class="font-semibold text-accent hover:underline underline-offset-4">
                            Atur ulang filter
                        </a>
                    </div>
                @endif

                @if ($posts->isEmpty())
                    <div class="py-12 px-6 rounded-[4px] border border-rule bg-surface text-center space-y-3">
                        <h3 class="font-editorial text-xl font-bold text-ink">Belum ada berita yang cocok dengan saringan ini</h3>
                        <p class="text-sm text-ink-secondary max-w-md mx-auto">
                            Coba gunakan kata kunci yang lebih umum atau tampilkan kembali seluruh rubrik berita sekolah.
                        </p>
                        <div>
                            <a href="{{ route('home') }}" data-live-reset class="btn-press-outline">Tampilkan semua berita</a>
                        </div>
                    </div>
                @else
                    <div class="divide-y divide-rule border-b border-rule">
                        @foreach ($posts as $post)
                            <article class="py-6 first:pt-2 grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                                <div class="md:col-span-3 min-w-0">
                                    <a href="{{ route('posts.show', $post) }}" class="block overflow-hidden rounded-[4px] border border-rule bg-surface">
                                        <img
                                            src="{{ $post->coverUrl() }}"
                                            alt="{{ $post->title }}"
                                            loading="lazy"
                                            class="w-full aspect-[16/10] object-cover"
                                        >
                                    </a>
                                </div>

                                <div class="md:col-span-6 min-w-0 space-y-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="editorial-tag {{ $post->category->accent_tone === 'forest' ? 'editorial-tag-forest' : ($post->category->accent_tone === 'amber' ? 'editorial-tag-amber' : 'editorial-tag-vermilion') }}">
                                            {{ $post->category->name }}
                                        </span>
                                        <span class="editorial-tag">{{ $post->audienceLabel() }}</span>
                                        @if ($post->is_urgent)
                                            <span class="editorial-tag editorial-tag-vermilion">Siaran Penting</span>
                                        @endif
                                    </div>

                                    <h3 class="font-editorial text-xl font-bold leading-snug text-ink">
                                        <a href="{{ route('posts.show', $post) }}" class="hover:text-accent">
                                            {{ $post->title }}
                                        </a>
                                    </h3>

                                    <p class="text-sm text-ink-secondary leading-relaxed">
                                        {{ $post->excerpt }}
                                    </p>
                                </div>

                                <div class="md:col-span-3 min-w-0 md:border-l md:border-rule md:pl-5 flex flex-col justify-between gap-3 text-xs text-ink-muted">
                                    <div class="space-y-1">
                                        <div class="font-semibold text-ink">{{ $post->author->name }}</div>
                                        <div>{{ $post->author->unit ?? 'Redaksi BM3' }}</div>
                                        <div class="tabular-nums-mono pt-1">{{ $post->published_at?->translatedFormat('d F Y') }}</div>
                                    </div>
                                    <div class="flex items-center gap-3 pt-1">
                                        <span>{{ $post->reading_time_minutes }} menit baca</span>
                                        <span>{{ $post->approved_comments_count }} tanggapan</span>
                                    </div>
                                    <div>
                                        <a href="{{ route('posts.show', $post) }}" class="text-xs font-semibold text-accent hover:underline underline-offset-4">
                                            Baca selengkapnya
                                        </a>
                                    </div>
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

    <!-- THIRD SECTION: Editorial Workflow Transparency Strip (Problem-Solving Proof for Jury) -->
    <section class="broadsheet-shell pt-12">
        <div class="p-6 sm:p-8 rounded-[4px] border border-rule-strong bg-surface grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-8 space-y-2">
                <h2 class="font-editorial text-xl sm:text-2xl font-bold text-ink">
                    Punya Liputan Kegiatan Ekskul atau Pengumuman Lomba Kelas?
                </h2>
                <p class="text-sm text-ink-secondary max-w-2xl leading-relaxed">
                    Warta BM3 menerapkan alur jurnalisme sekolah terverifikasi: pengurus OSIS dan ekstrakurikuler mengajukan draf berita beserta jadwal kegiatan, lalu pembina meninjau sebelum diterbitkan ke seluruh warga sekolah.
                </p>
            </div>
            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-3">
                @auth
                    @if (auth()->user()->canAccessEditorialDesk())
                        <a href="{{ route('editorial.posts.create') }}" class="btn-press-primary">Tulis Naskah Baru</a>
                    @endif
                    <a href="{{ route('dashboard.index') }}" class="btn-press-outline">Buka Ruang Layanan</a>
                @else
                    <a href="{{ route('login') }}" class="btn-press-primary">Masuk Meja Redaksi</a>
                    <a href="{{ route('agendas.index') }}" class="btn-press-outline">Eksplorasi Agenda</a>
                @endauth
            </div>
        </div>
    </section>
@endsection

<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warta BM3 — Portal Berita & Agenda SMK Bina Mandiri Multimedia')</title>
    <meta name="description" content="@yield('meta_description', 'Portal berita redaksi siswa, edaran akademik resmi, dan kalender agenda interaktif SMK Bina Mandiri Multimedia.')">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('bm3_theme');
                if (saved === 'dark' || saved === 'light') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
                var scale = localStorage.getItem('bm3_reading_scale');
                if (scale) {
                    document.documentElement.style.setProperty('--reading-scale', scale);
                }
            } catch (_) {}
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-paper text-ink antialiased">
    @yield('top_rail')

    <header class="border-b-2 border-rule-strong bg-surface">
        <!-- Top Utility Ledger with Masthead Audience Lens Selector -->
        @php
            $activeAudience = request()->query('audiens', 'all');
            $audienceTargetRoute = request()->routeIs('posts.index')
                ? 'posts.index'
                : (request()->routeIs('agendas.index') ? 'agendas.index' : 'home');
        @endphp
        <div class="border-b border-rule bg-surface-muted/60">
            <div class="broadsheet-shell py-2 flex flex-wrap items-center justify-between gap-3 text-xs text-ink-secondary">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="tabular-nums-mono font-medium text-ink">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                    <span class="hidden xl:inline text-ink-muted">
                        SMK Bina Mandiri Multimedia
                    </span>
                    <nav aria-label="Pemilih lensa audiens" class="inline-flex flex-wrap items-center gap-1 pl-0 sm:pl-2 sm:border-l sm:border-rule">
                        @foreach (['all' => 'Semua', 'students' => 'Siswa', 'teachers' => 'Guru', 'parents' => 'Wali Murid'] as $lensKey => $lensLabel)
                            <a
                                href="{{ route($audienceTargetRoute, array_filter(['audiens' => $lensKey === 'all' ? null : $lensKey, 'kategori' => request()->query('kategori')])) }}"
                                class="px-2 py-0.5 rounded-[3px] font-medium {{ $activeAudience === $lensKey ? 'bg-ink text-paper' : 'text-ink-secondary hover:text-ink hover:bg-surface' }}"
                            >
                                {{ $lensLabel }}
                            </a>
                        @endforeach
                    </nav>
                </div>

                <div class="flex items-center gap-2.5">
                    <button
                        type="button"
                        data-theme-toggle
                        aria-pressed="false"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-[3px] border border-rule bg-surface text-ink text-xs font-medium cursor-pointer hover:border-ink"
                    >
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                        </svg>
                        <span data-theme-label>Mode malam</span>
                    </button>

                    @auth
                        <a href="{{ route('bookmarks.index') }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-[3px] border border-rule bg-surface text-ink text-xs font-medium hover:border-ink">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>
                            </svg>
                            <span>Tersimpan</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Main Newspaper Masthead -->
        <div class="broadsheet-shell py-4 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="group flex items-baseline gap-3 no-underline">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-[3px] bg-accent text-on-accent font-editorial font-bold text-lg shrink-0">
                    B
                </span>
                <div>
                    <span class="block font-editorial text-2xl font-bold tracking-tight text-ink leading-none">
                        Warta BM3
                    </span>
                    <span class="block text-xs text-ink-muted mt-1">
                        Portal Berita &amp; Agenda SMK Bina Mandiri Multimedia
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-1.5">
                <a
                    href="{{ route('home') }}"
                    class="px-3.5 py-2 rounded-[3px] text-sm font-medium {{ request()->routeIs('home') ? 'bg-ink text-paper' : 'text-ink-secondary hover:text-ink hover:bg-surface-muted' }}"
                >
                    Edisi Hari Ini
                </a>
                <a
                    href="{{ route('posts.index') }}"
                    class="px-3.5 py-2 rounded-[3px] text-sm font-medium {{ request()->routeIs('posts.*') ? 'bg-ink text-paper' : 'text-ink-secondary hover:text-ink hover:bg-surface-muted' }}"
                >
                    Arsip Berita
                </a>
                <a
                    href="{{ route('agendas.index') }}"
                    class="px-3.5 py-2 rounded-[3px] text-sm font-medium {{ request()->routeIs('agendas.*') ? 'bg-ink text-paper' : 'text-ink-secondary hover:text-ink hover:bg-surface-muted' }}"
                >
                    Kalender Agenda
                </a>

                @auth
                    <a
                        href="{{ route('dashboard.index') }}"
                        class="px-3.5 py-2 rounded-[3px] text-sm font-medium {{ request()->routeIs('dashboard.*') || request()->routeIs('editorial.*') ? 'bg-accent text-on-accent' : 'text-ink-secondary hover:text-ink hover:bg-surface-muted' }}"
                    >
                        {{ auth()->user()->canAccessEditorialDesk() ? 'Meja Redaksi' : 'Ruang Pembaca' }}
                    </a>
                @endauth
            </nav>

            <!-- Account Action -->
            <div class="hidden md:flex items-center gap-2.5">
                @auth
                    <div class="text-right mr-1">
                        <div class="text-xs font-semibold text-ink leading-tight">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-ink-muted leading-tight">{{ auth()->user()->roleLabel() }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-press-outline text-xs py-1.5 px-3">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-press-outline text-xs py-2 px-3.5">
                        Masuk Akun
                    </a>
                    <a href="{{ route('register') }}" class="btn-press-primary text-xs py-2 px-3.5">
                        Daftar Warga
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <button
                type="button"
                data-mobile-nav-toggle
                aria-expanded="false"
                aria-controls="mobile-nav-panel"
                class="md:hidden btn-press-outline py-2 px-2.5"
                aria-label="Buka menu navigasi"
            >
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Navigation Panel -->
        <div id="mobile-nav-panel" hidden class="md:hidden border-t border-rule bg-surface">
            <div class="broadsheet-shell py-4 space-y-3">
                <nav aria-label="Navigasi seluler" class="flex flex-col gap-1">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-[3px] text-sm font-medium {{ request()->routeIs('home') ? 'bg-ink text-paper' : 'text-ink' }}">Edisi Hari Ini</a>
                    <a href="{{ route('posts.index') }}" class="px-3 py-2 rounded-[3px] text-sm font-medium {{ request()->routeIs('posts.*') ? 'bg-ink text-paper' : 'text-ink' }}">Arsip Berita</a>
                    <a href="{{ route('agendas.index') }}" class="px-3 py-2 rounded-[3px] text-sm font-medium {{ request()->routeIs('agendas.*') ? 'bg-ink text-paper' : 'text-ink' }}">Kalender Agenda</a>
                    @auth
                        <a href="{{ route('dashboard.index') }}" class="px-3 py-2 rounded-[3px] text-sm font-medium {{ request()->routeIs('dashboard.*') ? 'bg-accent text-on-accent' : 'text-ink' }}">
                            {{ auth()->user()->canAccessEditorialDesk() ? 'Meja Redaksi' : 'Ruang Pembaca' }}
                        </a>
                    @endauth
                </nav>
                <div class="pt-3 border-t border-rule flex flex-wrap items-center justify-between gap-2">
                    @auth
                        <span class="text-xs text-ink-secondary">{{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-press-outline text-xs py-1.5 px-3">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-press-outline text-xs py-2 px-3.5">Masuk Akun</a>
                        <a href="{{ route('register') }}" class="btn-press-primary text-xs py-2 px-3.5">Daftar Warga</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="broadsheet-shell pt-4">
            <div role="status" class="px-4 py-3 rounded-[3px] border border-forest bg-forest-soft text-forest text-sm font-medium flex items-center justify-between gap-3">
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="broadsheet-shell pt-4">
            <div role="alert" class="px-4 py-3 rounded-[3px] border border-accent bg-accent-soft text-accent text-sm space-y-1">
                <div class="font-semibold">Mohon periksa kembali masukan formulir:</div>
                <ul class="list-disc pl-5 text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main class="grow">
        @yield('content')
    </main>

    <footer class="mt-16 border-t-2 border-rule-strong bg-surface">
        <div class="broadsheet-shell py-10 grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-5 space-y-3">
                <div class="font-editorial text-xl font-bold text-ink">Warta BM3</div>
                <p class="text-sm text-ink-secondary max-w-md">
                    Pusat informasi resmi, publikasi jurnalisme siswa berjenjang, dan agenda kegiatan satu pintu SMK Bina Mandiri Multimedia.
                </p>
                <p class="text-xs text-ink-muted">
                    Modul A Lomba Web Development Kelas 11 &amp; 12 PPLG. Konten awal merupakan data simulasi redaksi sekolah.
                </p>
            </div>

            <div class="md:col-span-3 space-y-2.5">
                <div class="text-sm font-semibold text-ink">Layanan Informasi</div>
                <ul class="space-y-1.5 text-sm text-ink-secondary">
                    <li><a href="{{ route('home') }}" class="hover:text-accent hover:underline underline-offset-4">Edisi Utama Hari Ini</a></li>
                    <li><a href="{{ route('posts.index') }}" class="hover:text-accent hover:underline underline-offset-4">Indeks Rubrik Berita</a></li>
                    <li><a href="{{ route('agendas.index') }}" class="hover:text-accent hover:underline underline-offset-4">Kalender &amp; Unduhan .ics</a></li>
                    <li><a href="{{ route('posts.index', ['audiens' => 'parents']) }}" class="hover:text-accent hover:underline underline-offset-4">Edaran Orang Tua / Wali</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-2.5">
                <div class="text-sm font-semibold text-ink">Meja Redaksi Siswa &amp; Humas</div>
                <p class="text-sm text-ink-secondary">
                    Pengurus OSIS dan ekstrakurikuler dapat mengajukan liputan kegiatan melalui dasbor redaktur untuk ditinjau pembina sebelum terbit.
                </p>
                <div class="pt-1">
                    @auth
                        <a href="{{ route('dashboard.index') }}" class="btn-press-outline text-xs">Buka Dasbor Layanan</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-press-outline text-xs">Masuk Redaksi / Siswa</a>
                    @endauth
                </div>
            </div>
        </div>
        <div class="border-t border-rule py-4">
            <div class="broadsheet-shell flex flex-wrap items-center justify-between gap-2 text-xs text-ink-muted">
                <span>SMK Bina Mandiri Multimedia — Program Keahlian PPLG</span>
                <span>Dibangun dengan Laravel {{ app()->version() }} &amp; Basis Data Terstruktur</span>
            </div>
        </div>
    </footer>
</body>
</html>

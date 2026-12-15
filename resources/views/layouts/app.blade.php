<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warta BM3 — Portal Berita & Agenda SMK Bina Mandiri Multimedia')</title>
    <meta name="description" content="@yield('meta_description', 'Portal berita kegiatan siswa, edaran akademik resmi, dan kalender agenda SMK Bina Mandiri Multimedia.')">

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('bm3_theme');
                if (saved === 'dark') {
                    document.documentElement.classList.add('dark');
                    document.documentElement.setAttribute('data-theme', 'dark');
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
<body class="min-h-screen flex flex-col pb-16 md:pb-0 antialiased">
    <!-- Top Page Navigation Progress Indicator -->
    <div id="page-nav-progress" class="page-nav-progress" aria-hidden="true">
        <div class="page-nav-progress-bar"></div>
    </div>

    @yield('top_rail')

    <!-- Modern Editorial Sticky Header (Typographic Wordmark, Clean Underline Nav, Zero Audience Dropdown Clutter) -->
    <header class="site-header sticky top-0 z-50 bg-white/92 dark:bg-zinc-950/92 backdrop-blur-md border-b border-zinc-200 dark:border-zinc-800">
        <nav class="portal-container" aria-label="Navigasi utama">
            <div class="flex items-center justify-between gap-3 h-14 lg:h-15">
                <!-- Left: Clean Typographic Masthead (no generic rounded-square blue app icon) -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0">
                    <span class="text-lg sm:text-xl font-bold tracking-[-0.03em] text-zinc-950 dark:text-white shrink-0">
                        Warta BM3
                    </span>
                    <span class="hidden sm:inline-block h-3.5 w-px bg-zinc-300 dark:bg-zinc-700 shrink-0" aria-hidden="true"></span>
                    <span class="hidden sm:inline text-xs font-medium text-zinc-500 dark:text-zinc-400 truncate">
                        SMK Bina Mandiri Multimedia
                    </span>
                </a>

                <!-- Center: Modern Underline Navigation Links -->
                <ul class="hidden lg:flex items-center gap-6">
                    <li>
                        <a href="{{ route('home') }}" class="nav-link-modern {{ request()->routeIs('home') ? 'is-current' : '' }}">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('posts.index') }}" class="nav-link-modern {{ request()->routeIs('posts.*') ? 'is-current' : '' }}">
                            Berita
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('agendas.index') }}" class="nav-link-modern {{ request()->routeIs('agendas.*') ? 'is-current' : '' }}">
                            Agenda
                        </a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('dashboard.index') }}" class="nav-link-modern {{ request()->routeIs('dashboard.*') || request()->routeIs('editorial.posts.*') || request()->routeIs('editorial.agendas.*') ? 'is-current' : '' }}">
                                {{ auth()->user()->canAccessEditorialDesk() ? 'Meja Redaksi' : 'Ruang Pembaca' }}
                            </a>
                        </li>
                        @if (auth()->user()->isAdmin())
                            <li>
                                <a href="{{ route('editorial.users.index') }}" class="nav-link-modern {{ request()->routeIs('editorial.users.*') ? 'is-current' : '' }}">
                                    Manajemen Akun
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <!-- Right: Live School Clock (WIB) + Minimalist Controls -->
                @php
                    $wibNow = now()->timezone('Asia/Jakarta');
                @endphp
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <div
                        data-live-clock
                        aria-label="Waktu Indonesia Barat saat ini"
                        class="inline-flex items-center gap-1.5 h-9 px-2.5 rounded-lg bg-zinc-50 dark:bg-zinc-900 border border-zinc-200/90 dark:border-zinc-800 text-xs text-zinc-700 dark:text-zinc-300 select-none"
                    >
                        <svg class="w-3.5 h-3.5 text-teal-700 dark:text-teal-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 1.75"/>
                        </svg>
                        <span data-live-clock-date class="hidden xl:inline text-zinc-500 dark:text-zinc-400 font-medium">
                            {{ $wibNow->translatedFormat('D, d M') }}
                        </span>
                        <span class="hidden xl:inline-block h-3 w-px bg-zinc-300 dark:bg-zinc-700" aria-hidden="true"></span>
                        <time data-live-clock-time datetime="{{ $wibNow->toIso8601String() }}" class="tabular-nums-clean font-semibold text-zinc-900 dark:text-zinc-100">
                            {{ $wibNow->format('H:i:s') }} WIB
                        </time>
                    </div>

                    <button
                        type="button"
                        data-theme-toggle
                        aria-label="Ganti mode terang atau gelap"
                        title="Ganti mode terang atau gelap"
                        class="uiv-icon-btn"
                    >
                        <svg class="theme-icon-sun w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"/>
                            <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"/>
                        </svg>
                        <svg class="theme-icon-moon w-4 h-4 text-zinc-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79Z"/>
                        </svg>
                    </button>

                    @auth
                        <button
                            id="userMenuButton"
                            data-dropdown-toggle="userMenuDropdown"
                            type="button"
                            class="hidden lg:inline-flex items-center gap-2 h-9 px-3 rounded-lg border border-zinc-200 dark:border-zinc-800 hover:bg-zinc-100 dark:hover:bg-zinc-900 text-xs font-semibold text-zinc-900 dark:text-zinc-100 cursor-pointer"
                        >
                            <span class="max-w-36 truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-3 h-3 text-zinc-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div id="userMenuDropdown" class="z-50 hidden bg-white divide-y divide-zinc-100 rounded-lg shadow-lg w-56 dark:bg-zinc-900 dark:divide-zinc-800 border border-zinc-200 dark:border-zinc-800">
                            <div class="px-3.5 py-2.5 text-xs">
                                <div class="font-bold text-zinc-950 dark:text-white">{{ auth()->user()->name }}</div>
                                <div class="text-zinc-500 dark:text-zinc-400 truncate">{{ auth()->user()->email }}</div>
                                <div class="text-teal-700 dark:text-teal-400 font-semibold mt-1">{{ auth()->user()->roleLabel() }}</div>
                            </div>
                            <ul class="py-1 text-xs text-zinc-700 dark:text-zinc-200" aria-labelledby="userMenuButton">
                                <li>
                                    <a href="{{ route('dashboard.index') }}" class="block px-3.5 py-2 font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
                                        {{ auth()->user()->canAccessEditorialDesk() ? 'Meja Redaksi' : 'Ruang Pembaca' }}
                                    </a>
                                </li>
                                @if (auth()->user()->isAdmin())
                                    <li>
                                        <a href="{{ route('editorial.users.index') }}" class="block px-3.5 py-2 font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
                                            Manajemen Akun
                                        </a>
                                    </li>
                                @endif
                                @if (auth()->user()->canAccessEditorialDesk())
                                    <li>
                                        <a href="{{ route('editorial.posts.create') }}" class="block px-3.5 py-2 font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
                                            Tulis Berita Baru
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a href="{{ route('bookmarks.index') }}" class="block px-3.5 py-2 font-medium hover:bg-zinc-100 dark:hover:bg-zinc-800">
                                        Bacaan Tersimpan
                                    </a>
                                </li>
                            </ul>
                            <div class="py-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3.5 py-2 text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-zinc-100 dark:hover:bg-zinc-800 cursor-pointer">
                                        Keluar Sesi
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden lg:inline-flex uiv-btn-secondary text-xs h-9 px-3">
                            Masuk Akun
                        </a>
                        <a href="{{ route('register') }}" class="hidden lg:inline-flex uiv-btn-primary text-xs h-9 px-3.5">
                            Daftar Siswa
                        </a>
                    @endauth

                    <button
                        type="button"
                        data-mobile-menu-toggle
                        aria-controls="mobile-nav-drawer"
                        aria-expanded="false"
                        aria-label="Buka menu dan akun"
                        class="uiv-icon-btn lg:hidden relative"
                    >
                        @auth
                            <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 rounded-full bg-teal-600 dark:bg-teal-400" aria-hidden="true"></span>
                        @endauth
                        <svg class="drawer-icon-open w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                        <svg class="drawer-icon-close w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Clean Mobile Drawer (Account + Main Pages, zero Audience clutter) -->
            <div id="mobile-nav-drawer" class="mobile-drawer-shell lg:hidden" aria-hidden="true">
                <div class="mobile-drawer-inner">
                    <div class="pb-3.5 pt-2 space-y-3 border-t border-zinc-200 dark:border-zinc-800">
                        @auth
                            <div class="p-3 rounded-lg bg-zinc-50 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 space-y-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-zinc-950 dark:text-white truncate">{{ auth()->user()->name }}</div>
                                        <div class="text-xs font-semibold text-teal-700 dark:text-teal-400">{{ auth()->user()->roleLabel() }}</div>
                                        <div class="text-xs text-zinc-500 dark:text-zinc-400 truncate">{{ auth()->user()->email }}</div>
                                    </div>
                                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1.5 rounded-md text-xs font-semibold text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 dark:bg-red-950/60 dark:text-red-300 dark:border-red-900 cursor-pointer">
                                            Keluar
                                        </button>
                                    </form>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('dashboard.index') }}" class="uiv-btn-primary text-xs py-2 px-3">
                                        {{ auth()->user()->canAccessEditorialDesk() ? 'Meja Redaksi' : 'Ruang Pembaca' }}
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('editorial.users.index') }}" class="uiv-btn-secondary text-xs py-2 px-3">
                                            Manajemen Akun
                                        </a>
                                    @else
                                        <a href="{{ route('bookmarks.index') }}" class="uiv-btn-secondary text-xs py-2 px-3">
                                            Bacaan Tersimpan
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="grid grid-cols-2 gap-2">
                                <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-2">Masuk Akun</a>
                                <a href="{{ route('register') }}" class="uiv-btn-primary text-xs py-2">Daftar Siswa</a>
                            </div>
                        @endauth

                        <div class="grid grid-cols-3 gap-1.5 text-xs font-semibold">
                            <a
                                href="{{ route('home') }}"
                                class="py-2 px-2.5 rounded-lg text-center {{ request()->routeIs('home') ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300' }}"
                            >
                                Beranda
                            </a>
                            <a
                                href="{{ route('posts.index') }}"
                                class="py-2 px-2.5 rounded-lg text-center {{ request()->routeIs('posts.*') ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300' }}"
                            >
                                Berita
                            </a>
                            <a
                                href="{{ route('agendas.index') }}"
                                class="py-2 px-2.5 rounded-lg text-center {{ request()->routeIs('agendas.*') ? 'bg-zinc-900 text-white dark:bg-white dark:text-zinc-900' : 'bg-zinc-100 dark:bg-zinc-900 text-zinc-700 dark:text-zinc-300' }}"
                            >
                                Agenda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Floating Toast Notification Stack -->
    <div
        id="bm3-toast-stack"
        class="fixed z-[70] bottom-[4.35rem] inset-x-3.5 sm:inset-x-auto sm:bottom-5 sm:right-5 sm:w-[23rem] flex flex-col gap-2 pointer-events-none"
        aria-live="polite"
        aria-atomic="true"
    >
        @if (session('status'))
            <div data-bm3-toast data-toast-duration="3800" class="bm3-toast pointer-events-auto" role="status">
                <div class="flex items-center gap-3 px-3.5 py-3">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-teal-50 text-teal-700 dark:bg-teal-950 dark:text-teal-300 shrink-0" aria-hidden="true">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5"/>
                        </svg>
                    </span>
                    <div class="text-xs sm:text-sm font-semibold text-zinc-900 dark:text-zinc-100 leading-snug grow min-w-0">
                        {{ session('status') }}
                    </div>
                    <button
                        type="button"
                        data-toast-close
                        aria-label="Tutup notifikasi"
                        class="inline-flex items-center justify-center w-7 h-7 shrink-0 rounded-md text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 dark:hover:text-zinc-200 dark:hover:bg-zinc-800 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                    </button>
                </div>
                <div class="bm3-toast-timer" aria-hidden="true"></div>
            </div>
        @endif

        @if ($errors->any())
            <div data-bm3-toast data-toast-duration="6500" class="bm3-toast is-error pointer-events-auto" role="alert">
                <div class="flex items-start gap-3 px-3.5 py-3">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300 shrink-0 mt-0.5" aria-hidden="true">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4.5m0 3.5h.01"/>
                        </svg>
                    </span>
                    <div class="text-xs text-zinc-800 dark:text-zinc-100 grow min-w-0 space-y-1">
                        <div class="font-bold text-red-700 dark:text-red-300">Periksa kembali isian berikut:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-zinc-600 dark:text-zinc-300">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button
                        type="button"
                        data-toast-close
                        aria-label="Tutup notifikasi"
                        class="inline-flex items-center justify-center w-7 h-7 shrink-0 rounded-md text-zinc-400 hover:text-zinc-700 hover:bg-zinc-100 dark:hover:text-zinc-200 dark:hover:bg-zinc-800 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                    </button>
                </div>
                <div class="bm3-toast-timer" aria-hidden="true"></div>
            </div>
        @endif
    </div>

    <main id="page-stage" class="page-stage grow">
        @yield('content')
    </main>

    <!-- Clean Minimalist Editorial Footer -->
    <footer class="mt-16 border-t border-zinc-200 dark:border-zinc-800">
        <div class="portal-container py-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                <div class="md:col-span-5 space-y-2">
                    <div class="text-base font-bold tracking-tight text-zinc-950 dark:text-white">Warta BM3</div>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400 max-w-sm leading-relaxed">
                        Portal berita kegiatan siswa, edaran akademik resmi, dan kalender agenda SMK Bina Mandiri Multimedia.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <h2 class="text-sm font-bold text-zinc-950 dark:text-white">Halaman</h2>
                    <ul class="text-sm text-zinc-600 dark:text-zinc-400 space-y-1.5">
                        <li><a href="{{ route('home') }}" class="hover:text-zinc-950 dark:hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-zinc-950 dark:hover:text-white">Berita &amp; Edaran</a></li>
                        <li><a href="{{ route('agendas.index') }}" class="hover:text-zinc-950 dark:hover:text-white">Agenda Sekolah</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-2.5">
                    <h2 class="text-sm font-bold text-zinc-950 dark:text-white">Ruang Redaksi</h2>
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">
                        Pengiriman liputan OSIS, publikasi edaran guru, serta pengelolaan agenda kegiatan sekolah.
                    </p>
                    <div>
                        @auth
                            <a href="{{ route('dashboard.index') }}" class="uiv-btn-secondary text-xs py-1.5 px-3">
                                {{ auth()->user()->canAccessEditorialDesk() ? 'Buka Meja Redaksi' : 'Buka Ruang Pembaca' }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Masuk Akun</a>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-5 border-t border-zinc-200 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                <span>&copy; {{ date('Y') }} SMK Bina Mandiri Multimedia</span>
                <span>PPLG, DKV, TJKT &amp; Broadcasting Perfilman</span>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation Bar (<768px) -->
    <nav aria-label="Navigasi cepat seluler" class="mobile-bottom-nav md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 dark:bg-zinc-950/95 backdrop-blur-md border-t border-zinc-200 dark:border-zinc-800">
        <div class="grid grid-cols-4 h-14 text-xs font-semibold">
            <a
                href="{{ route('home') }}"
                class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('home') ? 'text-zinc-950 dark:text-white font-bold' : 'text-zinc-500 dark:text-zinc-400' }}"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span>Beranda</span>
            </a>

            <a
                href="{{ route('posts.index') }}"
                class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('posts.*') ? 'text-zinc-950 dark:text-white font-bold' : 'text-zinc-500 dark:text-zinc-400' }}"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/>
                </svg>
                <span>Berita</span>
            </a>

            <a
                href="{{ route('agendas.index') }}"
                class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('agendas.*') ? 'text-zinc-950 dark:text-white font-bold' : 'text-zinc-500 dark:text-zinc-400' }}"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
                </svg>
                <span>Agenda</span>
            </a>

            @auth
                <a
                    href="{{ route('dashboard.index') }}"
                    class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('dashboard.*') || request()->routeIs('editorial.*') ? 'text-zinc-950 dark:text-white font-bold' : 'text-zinc-500 dark:text-zinc-400' }}"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
                    </svg>
                    <span>{{ auth()->user()->canAccessEditorialDesk() ? 'Redaksi' : 'Akun' }}</span>
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('login') || request()->routeIs('register') ? 'text-zinc-950 dark:text-white font-bold' : 'text-zinc-500 dark:text-zinc-400' }}"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                    </svg>
                    <span>Masuk</span>
                </a>
            @endauth
        </div>
    </nav>
</body>
</html>

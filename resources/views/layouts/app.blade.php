<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Warta BM3 — Portal Berita & Agenda SMK Bina Mandiri Multimedia')</title>
    <meta name="description" content="@yield('meta_description', 'Portal berita sekolah, edaran akademik resmi, dan kalender agenda kegiatan SMK Bina Mandiri Multimedia.')">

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
<body class="min-h-screen flex flex-col pb-16 md:pb-0 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased">
    <!-- Top Page Navigation Progress Indicator -->
    <div id="page-nav-progress" class="page-nav-progress" aria-hidden="true">
        <div class="page-nav-progress-bar"></div>
    </div>

    @yield('top_rail')

    @php
        $activeAudience = request()->query('audiens', 'all');
        $audienceTargetRoute = request()->routeIs('posts.index')
            ? 'posts.index'
            : (request()->routeIs('agendas.index') ? 'agendas.index' : 'home');
        $audienceLabels = [
            'all' => 'Semua Warga',
            'students' => 'Siswa',
            'teachers' => 'Guru & Staf',
            'parents' => 'Wali Murid',
        ];
    @endphp

    <!-- Single-Row Responsive Sticky Header (never wraps onto an awkward second row on mobile) -->
    <header class="site-header sticky top-0 z-50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-b border-slate-200 dark:border-slate-800">
        <nav class="portal-container" aria-label="Navigasi utama">
            <div class="flex items-center justify-between gap-2.5 h-14 sm:h-16">
                <!-- Left: School Brand Lockup -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0">
                    <span class="inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-blue-700 text-white font-bold text-xs sm:text-sm shrink-0">
                        BM3
                    </span>
                    <div class="min-w-0">
                        <span class="block text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-tight truncate">
                            Warta BM3
                        </span>
                        <span class="block text-xs text-slate-500 dark:text-slate-400 leading-tight truncate">
                            SMK Bina Mandiri Multimedia
                        </span>
                    </div>
                </a>

                <!-- Center: Desktop Navigation Links -->
                <ul class="hidden lg:flex items-center gap-1 font-semibold text-sm">
                    <li>
                        <a
                            href="{{ route('home') }}"
                            class="block py-1.5 px-3 rounded-lg transition-colors {{ request()->routeIs('home') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                        >
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('posts.index') }}"
                            class="block py-1.5 px-3 rounded-lg transition-colors {{ request()->routeIs('posts.*') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                        >
                            Berita &amp; Edaran
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('agendas.index') }}"
                            class="block py-1.5 px-3 rounded-lg transition-colors {{ request()->routeIs('agendas.*') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                        >
                            Agenda Sekolah
                        </a>
                    </li>
                    @auth
                        <li>
                            <a
                                href="{{ route('dashboard.index') }}"
                                class="block py-1.5 px-3 rounded-lg transition-colors {{ request()->routeIs('dashboard.*') || request()->routeIs('editorial.*') ? 'bg-blue-700 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                            >
                                {{ auth()->user()->canAccessEditorialDesk() ? 'Meja Redaksi' : 'Ruang Pembaca' }}
                            </a>
                        </li>
                    @endauth
                </ul>

                <!-- Right: Compact Unified Controls -->
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <!-- Audience Lens Dropdown (Desktop) -->
                    <button
                        id="audienceDropdownButton"
                        data-dropdown-toggle="audienceDropdownMenu"
                        type="button"
                        class="hidden lg:inline-flex items-center gap-1.5 h-9 px-3 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:border-slate-400 cursor-pointer"
                    >
                        <span>{{ $audienceLabels[$activeAudience] ?? 'Semua Warga' }}</span>
                        <svg class="w-3 h-3 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                    <div id="audienceDropdownMenu" class="z-50 hidden bg-white divide-y divide-slate-100 rounded-lg shadow-md w-44 dark:bg-gray-800 dark:divide-slate-700 border border-slate-200 dark:border-slate-700">
                        <ul class="py-1 text-xs text-slate-700 dark:text-slate-200" aria-labelledby="audienceDropdownButton">
                            @foreach ($audienceLabels as $lensKey => $lensLabel)
                                <li>
                                    <a
                                        href="{{ route($audienceTargetRoute, array_filter(['audiens' => $lensKey === 'all' ? null : $lensKey, 'kategori' => request()->query('kategori')])) }}"
                                        class="flex items-center justify-between px-3 py-2 hover:bg-slate-100 dark:hover:bg-slate-700 {{ $activeAudience === $lensKey ? 'font-bold text-blue-700 dark:text-blue-400 bg-slate-50 dark:bg-slate-800' : '' }}"
                                    >
                                        <span>{{ $lensLabel }}</span>
                                        @if ($activeAudience === $lensKey)
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                                <path d="M20 6 9 17l-5-5"/>
                                            </svg>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Tactile Square Theme Icon Button (replaces clunky wide pill track) -->
                    <button
                        type="button"
                        data-theme-toggle
                        aria-label="Ganti mode terang atau gelap"
                        title="Ganti mode terang atau gelap"
                        class="uiv-icon-btn"
                    >
                        <!-- Sun (shown in dark mode) -->
                        <svg class="theme-icon-sun w-4 h-4 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"/>
                            <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"/>
                        </svg>
                        <!-- Moon (shown in light mode) -->
                        <svg class="theme-icon-moon w-4 h-4 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79Z"/>
                        </svg>
                    </button>

                    <!-- Desktop Account Dropdown / Guest Buttons -->
                    @auth
                        <button
                            id="userMenuButton"
                            data-dropdown-toggle="userMenuDropdown"
                            type="button"
                            class="hidden lg:inline-flex items-center gap-1.5 h-9 px-3 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-slate-400 text-xs font-semibold text-slate-800 dark:text-slate-100 cursor-pointer"
                        >
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0" aria-hidden="true"></span>
                            <span class="max-w-36 truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-3 h-3 text-slate-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div id="userMenuDropdown" class="z-50 hidden bg-white divide-y divide-slate-100 rounded-lg shadow-md w-56 dark:bg-gray-800 dark:divide-slate-700 border border-slate-200 dark:border-slate-700">
                            <div class="px-3.5 py-2.5 text-xs">
                                <div class="font-bold text-slate-900 dark:text-white">{{ auth()->user()->name }}</div>
                                <div class="text-slate-500 dark:text-slate-400 truncate">{{ auth()->user()->email }}</div>
                                <div class="text-blue-700 dark:text-blue-400 font-semibold mt-1">{{ auth()->user()->roleLabel() }}</div>
                            </div>
                            <ul class="py-1 text-xs text-slate-700 dark:text-slate-200" aria-labelledby="userMenuButton">
                                <li>
                                    <a href="{{ route('dashboard.index') }}" class="block px-3.5 py-2 font-medium hover:bg-slate-100 dark:hover:bg-slate-700">
                                        {{ auth()->user()->canAccessEditorialDesk() ? 'Meja Redaksi' : 'Ruang Pembaca' }}
                                    </a>
                                </li>
                                @if (auth()->user()->canAccessEditorialDesk())
                                    <li>
                                        <a href="{{ route('editorial.posts.create') }}" class="block px-3.5 py-2 font-medium hover:bg-slate-100 dark:hover:bg-slate-700">
                                            Tulis Naskah Baru
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a href="{{ route('bookmarks.index') }}" class="block px-3.5 py-2 font-medium hover:bg-slate-100 dark:hover:bg-slate-700">
                                        Bacaan Tersimpan
                                    </a>
                                </li>
                            </ul>
                            <div class="py-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3.5 py-2 text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer">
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

                    <!-- Mobile & Tablet Unified Drawer Button (matching 36x36 geometry, zero wrap) -->
                    <button
                        type="button"
                        data-mobile-menu-toggle
                        aria-controls="mobile-nav-drawer"
                        aria-expanded="false"
                        aria-label="Buka menu dan akun"
                        class="uiv-icon-btn lg:hidden relative"
                    >
                        @auth
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-gray-900" aria-hidden="true"></span>
                        @endauth
                        <svg class="drawer-icon-open w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                        <svg class="drawer-icon-close w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                            <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Animated Mobile & Tablet Drawer Sheet -->
            <div id="mobile-nav-drawer" class="mobile-drawer-shell lg:hidden" aria-hidden="true">
                <div class="mobile-drawer-inner">
                    <div class="pb-3.5 pt-1 space-y-3 border-t border-slate-200/80 dark:border-slate-800">
                        @auth
                            <!-- Clean Full-Width Mobile Account Card -->
                            <div class="p-3 rounded-lg bg-slate-100/90 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 space-y-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</div>
                                        <div class="text-xs font-semibold text-blue-700 dark:text-blue-400">{{ auth()->user()->roleLabel() }}</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ auth()->user()->email }}</div>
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
                                    <a href="{{ route('bookmarks.index') }}" class="uiv-btn-secondary text-xs py-2 px-3">
                                        Bacaan Tersimpan
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-2">Masuk Akun</a>
                                <a href="{{ route('register') }}" class="uiv-btn-primary text-xs py-2">Daftar Siswa</a>
                            </div>
                        @endauth

                        <!-- Tablet/Mobile Navigation Links -->
                        <div class="grid grid-cols-3 gap-1.5 text-xs font-semibold">
                            <a
                                href="{{ route('home') }}"
                                class="py-2 px-2.5 rounded-lg text-center {{ request()->routeIs('home') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300' }}"
                            >
                                Beranda
                            </a>
                            <a
                                href="{{ route('posts.index') }}"
                                class="py-2 px-2.5 rounded-lg text-center {{ request()->routeIs('posts.*') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300' }}"
                            >
                                Berita
                            </a>
                            <a
                                href="{{ route('agendas.index') }}"
                                class="py-2 px-2.5 rounded-lg text-center {{ request()->routeIs('agendas.*') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300' }}"
                            >
                                Agenda
                            </a>
                        </div>

                        <!-- Audience Filter Chips -->
                        <div class="space-y-1.5">
                            <span class="block text-xs font-semibold text-slate-500 dark:text-slate-400">Sasaran pembaca:</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($audienceLabels as $lensKey => $lensLabel)
                                    <a
                                        href="{{ route($audienceTargetRoute, array_filter(['audiens' => $lensKey === 'all' ? null : $lensKey, 'kategori' => request()->query('kategori')])) }}"
                                        class="uiv-pill text-xs py-1 px-2.5 {{ $activeAudience === $lensKey ? 'is-active' : '' }}"
                                    >
                                        {{ $lensLabel }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Floating Toast Notification Stack (non-intrusive overlay, never shifts page layout) -->
    <div
        id="bm3-toast-stack"
        class="fixed z-[70] bottom-[4.35rem] inset-x-3.5 sm:inset-x-auto sm:bottom-5 sm:right-5 sm:w-[23rem] flex flex-col gap-2 pointer-events-none"
        aria-live="polite"
        aria-atomic="true"
    >
        @if (session('status'))
            <div data-bm3-toast data-toast-duration="3800" class="bm3-toast pointer-events-auto" role="status">
                <div class="flex items-center gap-3 px-3.5 py-3">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900/60 dark:text-emerald-300 shrink-0" aria-hidden="true">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5"/>
                        </svg>
                    </span>
                    <div class="text-xs sm:text-sm font-semibold text-slate-900 dark:text-slate-100 leading-snug grow min-w-0">
                        {{ session('status') }}
                    </div>
                    <button
                        type="button"
                        data-toast-close
                        aria-label="Tutup notifikasi"
                        class="inline-flex items-center justify-center w-7 h-7 shrink-0 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:text-slate-400 dark:hover:text-slate-200 dark:hover:bg-slate-800 cursor-pointer"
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
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-red-100 text-red-700 dark:bg-red-900/60 dark:text-red-300 shrink-0 mt-0.5" aria-hidden="true">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4.5m0 3.5h.01"/>
                        </svg>
                    </span>
                    <div class="text-xs text-slate-800 dark:text-slate-100 grow min-w-0 space-y-1">
                        <div class="font-bold text-red-700 dark:text-red-300">Periksa kembali isian berikut:</div>
                        <ul class="list-disc list-inside space-y-0.5 text-slate-600 dark:text-slate-300">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button
                        type="button"
                        data-toast-close
                        aria-label="Tutup notifikasi"
                        class="inline-flex items-center justify-center w-7 h-7 shrink-0 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:text-slate-200 dark:hover:bg-slate-800 cursor-pointer"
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

    <!-- Authentic School Footer (no meta competition links) -->
    <footer class="mt-14 bg-white dark:bg-gray-900 border-t border-slate-200 dark:border-slate-800">
        <div class="portal-container py-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <div class="md:col-span-5 space-y-2">
                    <div class="text-base font-bold text-slate-900 dark:text-white">Warta BM3 — SMK Bina Mandiri Multimedia</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 max-w-md leading-relaxed">
                        Portal informasi satu pintu untuk berita kegiatan siswa, edaran akademik resmi, dan kalender agenda sekolah.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Navigasi</h2>
                    <ul class="text-sm text-slate-600 dark:text-slate-400 space-y-1.5">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Beranda Utama</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Arsip Berita &amp; Edaran</a></li>
                        <li><a href="{{ route('agendas.index') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Kalender Agenda Sekolah</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-2.5">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Layanan Redaksi &amp; Warga</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400">
                        Pengurus OSIS, ekstrakurikuler, dan warga sekolah dapat mengirim liputan kegiatan serta memantau jadwal acara.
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

            <div class="mt-6 pt-5 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                <span>&copy; {{ date('Y') }} SMK Bina Mandiri Multimedia — Humas &amp; Redaksi Jurnalistik Siswa</span>
                <span>Program Keahlian PPLG, DKV, TJKT &amp; BCF</span>
            </div>
        </div>
    </footer>

    <!-- Mobile Ergonomic Bottom Navigation Bar (<768px) -->
    <nav aria-label="Navigasi cepat seluler" class="mobile-bottom-nav md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-t border-slate-200 dark:border-slate-800">
        <div class="grid grid-cols-4 h-14 text-xs font-semibold">
            <a
                href="{{ route('home') }}"
                class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('home') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span>Beranda</span>
            </a>

            <a
                href="{{ route('posts.index') }}"
                class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('posts.*') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/>
                </svg>
                <span>Berita</span>
            </a>

            <a
                href="{{ route('agendas.index') }}"
                class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('agendas.*') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
                </svg>
                <span>Agenda</span>
            </a>

            @auth
                <a
                    href="{{ route('dashboard.index') }}"
                    class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('dashboard.*') || request()->routeIs('editorial.*') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
                    </svg>
                    <span>{{ auth()->user()->canAccessEditorialDesk() ? 'Redaksi' : 'Akun' }}</span>
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="mobile-tab-link flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('login') || request()->routeIs('register') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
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

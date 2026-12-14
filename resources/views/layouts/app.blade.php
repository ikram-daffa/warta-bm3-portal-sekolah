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

    <!-- Clean Sticky Header -->
    <header class="sticky top-0 z-50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-b border-slate-200 dark:border-slate-800">
        <nav class="portal-container py-2.5" aria-label="Navigasi utama">
            <div class="flex flex-wrap items-center justify-between gap-2.5">
                <!-- School Brand Identity -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-blue-700 text-white font-bold text-sm shrink-0">
                        BM3
                    </span>
                    <div>
                        <span class="block text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-tight">
                            Warta BM3
                        </span>
                        <span class="block text-xs text-slate-500 dark:text-slate-400 leading-tight">
                            SMK Bina Mandiri Multimedia
                        </span>
                    </div>
                </a>

                <!-- Right Controls -->
                <div class="flex items-center gap-2 md:order-2">
                    <!-- Audience Lens Dropdown (Desktop/Tablet) -->
                    <button
                        id="audienceDropdownButton"
                        data-dropdown-toggle="audienceDropdownMenu"
                        type="button"
                        class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:border-slate-400 cursor-pointer"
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

                    <!-- Theme Switch -->
                    <label class="uiv-theme-switch" title="Ganti mode terang atau gelap">
                        <input type="checkbox" data-theme-checkbox aria-label="Ganti mode terang atau gelap">
                        <span class="uiv-theme-track">
                            <svg class="w-3 h-3 text-amber-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <circle cx="12" cy="12" r="5"/>
                                <path stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"/>
                            </svg>
                            <svg class="w-3 h-3 text-slate-400 dark:text-blue-200" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79Z"/>
                            </svg>
                            <span class="uiv-theme-thumb"></span>
                        </span>
                    </label>

                    @auth
                        <!-- User Menu Dropdown -->
                        <button
                            id="userMenuButton"
                            data-dropdown-toggle="userMenuDropdown"
                            type="button"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-slate-400 text-xs font-semibold text-slate-800 dark:text-slate-100 cursor-pointer"
                        >
                            <span class="max-w-24 sm:max-w-32 truncate">{{ auth()->user()->name }}</span>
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
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex uiv-btn-secondary text-xs py-1.5 px-3">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex uiv-btn-primary text-xs py-1.5 px-3.5">
                            Daftar
                        </a>
                    @endauth

                    <!-- Mobile Menu Toggle -->
                    <button
                        data-collapse-toggle="navbar-bm3-collapse"
                        type="button"
                        class="inline-flex items-center p-2 w-9 h-9 justify-center text-slate-600 rounded-lg md:hidden hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 cursor-pointer"
                        aria-controls="navbar-bm3-collapse"
                        aria-expanded="false"
                    >
                        <span class="sr-only">Buka menu</span>
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                        </svg>
                    </button>
                </div>

                <!-- Main Desktop Links & Mobile Collapse Drawer -->
                <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-bm3-collapse">
                    <ul class="flex flex-col p-3 md:p-0 mt-2.5 font-semibold border border-slate-200 rounded-xl bg-slate-50 md:space-x-1 md:flex-row md:mt-0 md:border-0 md:bg-transparent dark:bg-slate-900 md:dark:bg-transparent dark:border-slate-800 text-sm">
                        <li>
                            <a
                                href="{{ route('home') }}"
                                class="block py-1.5 px-3 rounded-lg {{ request()->routeIs('home') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                            >
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('posts.index') }}"
                                class="block py-1.5 px-3 rounded-lg {{ request()->routeIs('posts.*') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                            >
                                Berita &amp; Edaran
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('agendas.index') }}"
                                class="block py-1.5 px-3 rounded-lg {{ request()->routeIs('agendas.*') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                            >
                                Agenda Sekolah
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('system.guide') }}"
                                class="block py-1.5 px-3 rounded-lg {{ request()->routeIs('system.guide') ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                            >
                                Panduan &amp; Diagram
                            </a>
                        </li>
                        @auth
                            <li>
                                <a
                                    href="{{ route('dashboard.index') }}"
                                    class="block py-1.5 px-3 rounded-lg {{ request()->routeIs('dashboard.*') || request()->routeIs('editorial.*') ? 'bg-blue-700 text-white' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                                >
                                    {{ auth()->user()->canAccessEditorialDesk() ? 'Meja Redaksi' : 'Ruang Pembaca' }}
                                </a>
                            </li>
                        @else
                            <li class="sm:hidden pt-2 mt-2 border-t border-slate-200 dark:border-slate-800 grid grid-cols-2 gap-2">
                                <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-2">Masuk</a>
                                <a href="{{ route('register') }}" class="uiv-btn-primary text-xs py-2">Daftar</a>
                            </li>
                        @endauth

                        <li class="sm:hidden pt-2.5 mt-2 border-t border-slate-200 dark:border-slate-800 space-y-1.5">
                            <span class="block px-1 text-xs text-slate-500 dark:text-slate-400">Sasaran informasi:</span>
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
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Status & Validation Alerts -->
    @if (session('status'))
        <div class="portal-container pt-3">
            <div id="flash-status-alert" class="flex items-center p-3.5 text-emerald-800 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70" role="status">
                <div class="text-sm font-semibold">{{ session('status') }}</div>
                <button type="button" data-dismiss-target="#flash-status-alert" aria-label="Tutup" class="ms-auto text-emerald-700 dark:text-emerald-300 p-1 rounded-md hover:bg-emerald-100 dark:hover:bg-emerald-900/50 cursor-pointer">
                    <svg class="w-3.5 h-3.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="portal-container pt-3">
            <div class="p-3.5 text-sm text-red-800 rounded-xl bg-red-50 dark:bg-red-950/60 dark:text-red-300 border border-red-200 dark:border-red-900" role="alert">
                <div class="font-bold mb-1">Periksa kembali isian berikut:</div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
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

    <!-- Footer -->
    <footer class="mt-14 bg-white dark:bg-gray-900 border-t border-slate-200 dark:border-slate-800">
        <div class="portal-container py-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <div class="md:col-span-5 space-y-2">
                    <div class="text-base font-bold text-slate-900 dark:text-white">Warta BM3 — SMK Bina Mandiri Multimedia</div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 max-w-md leading-relaxed">
                        Portal berita kegiatan siswa, pengumuman akademik resmi, dan jadwal agenda sekolah terpadu.
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Modul A Lomba Web Development Kelas 11 &amp; 12 PPLG. Data awal merupakan simulasi redaksi sekolah.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Halaman</h2>
                    <ul class="text-sm text-slate-600 dark:text-slate-400 space-y-1.5">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Beranda</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Arsip Berita &amp; Edaran</a></li>
                        <li><a href="{{ route('agendas.index') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Kalender Agenda (.ics)</a></li>
                        <li><a href="{{ route('system.guide') }}" class="hover:text-blue-700 dark:hover:text-blue-400">Berkas ERD, Flowchart &amp; XAMPP</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-2.5">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Redaksi OSIS &amp; Pembina</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400">
                        Pengurus OSIS dan ekstrakurikuler dapat mengirim draf liputan atau usulan agenda melalui meja redaksi.
                    </p>
                    <div>
                        @auth
                            <a href="{{ route('dashboard.index') }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Buka Meja Redaksi</a>
                        @else
                            <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Masuk Akun Redaksi / Siswa</a>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                <span>SMK Bina Mandiri Multimedia — Program Keahlian PPLG, DKV, TJKT &amp; BCF</span>
                <span>Presentasi &amp; Demonstrasi Karya: 21 Desember 2026</span>
            </div>
        </div>
    </footer>

    <!-- Mobile Ergonomic Bottom Navigation Bar (<768px) -->
    <nav aria-label="Navigasi cepat seluler" class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-t border-slate-200 dark:border-slate-800">
        <div class="grid grid-cols-4 h-14 text-xs font-semibold">
            <a
                href="{{ route('home') }}"
                class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('home') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                <span>Beranda</span>
            </a>

            <a
                href="{{ route('posts.index') }}"
                class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('posts.*') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/>
                </svg>
                <span>Berita</span>
            </a>

            <a
                href="{{ route('agendas.index') }}"
                class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('agendas.*') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
            >
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
                </svg>
                <span>Agenda</span>
            </a>

            @auth
                <a
                    href="{{ route('dashboard.index') }}"
                    class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('dashboard.*') || request()->routeIs('editorial.*') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>
                    </svg>
                    <span>Redaksi</span>
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('login') || request()->routeIs('register') ? 'text-blue-700 dark:text-blue-400' : 'text-slate-500 dark:text-slate-400' }}"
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

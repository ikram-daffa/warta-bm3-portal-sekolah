<!DOCTYPE html>
<html lang="id">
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
<body class="min-h-screen flex flex-col bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 antialiased">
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

    <!-- FLOWBITE STICKY NAVBAR + UIVERSE THEME SWITCH -->
    <header class="sticky top-0 z-50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <nav class="portal-container py-3" aria-label="Navigasi utama">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <!-- Brand Identity -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-blue-600 text-white font-bold text-base shadow-sm shadow-blue-600/30 group-hover:bg-blue-700 transition-colors">
                        BM3
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-lg font-bold tracking-tight text-slate-900 dark:text-white leading-none">
                                Warta BM3
                            </span>
                            <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-blue-50 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300 border border-blue-200/70 dark:border-blue-800">
                                Portal Resmi
                            </span>
                        </div>
                        <span class="block text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            SMK Bina Mandiri Multimedia
                        </span>
                    </div>
                </a>

                <!-- Right Controls: Audience Dropdown, Uiverse Theme Switch, User Dropdown, Mobile Hamburger -->
                <div class="flex items-center gap-2.5 md:order-2">
                    <!-- Flowbite Audience Lens Dropdown -->
                    <button
                        id="audienceDropdownButton"
                        data-dropdown-toggle="audienceDropdownMenu"
                        type="button"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl hover:border-blue-500 cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>{{ $audienceLabels[$activeAudience] ?? 'Semua Warga' }}</span>
                        <svg class="w-3 h-3 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>

                    <div id="audienceDropdownMenu" class="z-50 hidden bg-white divide-y divide-slate-100 rounded-xl shadow-lg w-48 dark:bg-gray-800 dark:divide-slate-700 border border-slate-200 dark:border-slate-700">
                        <ul class="py-1.5 text-xs text-slate-700 dark:text-slate-200" aria-labelledby="audienceDropdownButton">
                            @foreach ($audienceLabels as $lensKey => $lensLabel)
                                <li>
                                    <a
                                        href="{{ route($audienceTargetRoute, array_filter(['audiens' => $lensKey === 'all' ? null : $lensKey, 'kategori' => request()->query('kategori')])) }}"
                                        class="flex items-center justify-between px-3.5 py-2 hover:bg-slate-100 dark:hover:bg-slate-700 {{ $activeAudience === $lensKey ? 'font-bold text-blue-600 dark:text-blue-400 bg-blue-50/60 dark:bg-blue-950/40' : '' }}"
                                    >
                                        <span>{{ $lensLabel }}</span>
                                        @if ($activeAudience === $lensKey)
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                                <path d="M20 6 9 17l-5-5"/>
                                            </svg>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Uiverse Animated Sun/Moon Sliding Switch -->
                    <label class="uiv-theme-switch" title="Ganti mode terang / gelap">
                        <input type="checkbox" data-theme-checkbox aria-label="Ganti mode terang atau gelap">
                        <span class="uiv-theme-track">
                            <svg class="w-3.5 h-3.5 text-amber-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <circle cx="12" cy="12" r="5"/>
                                <path stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"/>
                            </svg>
                            <svg class="w-3.5 h-3.5 text-slate-400 dark:text-blue-200" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M21 12.79A9 9 0 1 1 11.21 3a7 7 0 0 0 9.79 9.79Z"/>
                            </svg>
                            <span class="uiv-theme-thumb"></span>
                        </span>
                    </label>

                    @auth
                        <!-- Flowbite User Avatar Dropdown -->
                        <button
                            id="userMenuButton"
                            data-dropdown-toggle="userMenuDropdown"
                            type="button"
                            class="inline-flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-blue-500 cursor-pointer"
                        >
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-600 text-white text-xs font-bold">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden lg:block text-xs font-semibold text-slate-800 dark:text-slate-100 max-w-28 truncate">
                                {{ auth()->user()->name }}
                            </span>
                            <svg class="w-3 h-3 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </button>

                        <div id="userMenuDropdown" class="z-50 hidden bg-white divide-y divide-slate-100 rounded-xl shadow-lg w-60 dark:bg-gray-800 dark:divide-slate-700 border border-slate-200 dark:border-slate-700">
                            <div class="px-4 py-3 text-xs">
                                <div class="font-bold text-slate-900 dark:text-white">{{ auth()->user()->name }}</div>
                                <div class="text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ auth()->user()->email }}</div>
                                <span class="inline-flex mt-2 px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200">
                                    {{ auth()->user()->roleLabel() }}
                                </span>
                            </div>
                            <ul class="py-1.5 text-xs text-slate-700 dark:text-slate-200" aria-labelledby="userMenuButton">
                                <li>
                                    <a href="{{ route('dashboard.index') }}" class="block px-4 py-2 font-medium hover:bg-slate-100 dark:hover:bg-slate-700">
                                        {{ auth()->user()->canAccessEditorialDesk() ? 'Buka Meja Redaksi' : 'Ruang Pembaca Saya' }}
                                    </a>
                                </li>
                                @if (auth()->user()->canAccessEditorialDesk())
                                    <li>
                                        <a href="{{ route('editorial.posts.create') }}" class="block px-4 py-2 font-medium hover:bg-slate-100 dark:hover:bg-slate-700">
                                            Tulis Naskah Baru
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a href="{{ route('bookmarks.index') }}" class="block px-4 py-2 font-medium hover:bg-slate-100 dark:hover:bg-slate-700">
                                        Daftar Bacaan Tersimpan
                                    </a>
                                </li>
                            </ul>
                            <div class="py-1.5">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-red-600 dark:text-red-400 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer">
                                        Keluar Sesi
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex uiv-btn-secondary text-xs py-2 px-3.5">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex uiv-btn-primary text-xs py-2 px-4">
                            <span>Daftar</span>
                        </a>
                    @endauth

                    <!-- Flowbite Collapse Hamburger Button (Mobile Only) -->
                    <button
                        data-collapse-toggle="navbar-bm3-collapse"
                        type="button"
                        class="inline-flex items-center p-2 w-9 h-9 justify-center text-slate-600 rounded-xl md:hidden hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 cursor-pointer"
                        aria-controls="navbar-bm3-collapse"
                        aria-expanded="false"
                    >
                        <span class="sr-only">Buka menu navigasi</span>
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                        </svg>
                    </button>
                </div>

                <!-- Center Navigation Links (Flowbite Collapsible Menu) -->
                <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-bm3-collapse">
                    <ul class="flex flex-col p-3 md:p-0 mt-3 font-semibold border border-slate-200 rounded-2xl bg-slate-50 md:space-x-1.5 md:flex-row md:mt-0 md:border-0 md:bg-transparent dark:bg-slate-900 md:dark:bg-transparent dark:border-slate-800 text-sm">
                        <li>
                            <a
                                href="{{ route('home') }}"
                                class="block py-2 px-3.5 rounded-xl {{ request()->routeIs('home') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                            >
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('posts.index') }}"
                                class="block py-2 px-3.5 rounded-xl {{ request()->routeIs('posts.*') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                            >
                                Berita &amp; Edaran
                            </a>
                        </li>
                        <li>
                            <a
                                href="{{ route('agendas.index') }}"
                                class="block py-2 px-3.5 rounded-xl {{ request()->routeIs('agendas.*') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                            >
                                Kalender Agenda
                            </a>
                        </li>
                        @auth
                            <li>
                                <a
                                    href="{{ route('dashboard.index') }}"
                                    class="block py-2 px-3.5 rounded-xl {{ request()->routeIs('dashboard.*') || request()->routeIs('editorial.*') ? 'bg-blue-600 text-white shadow-sm shadow-blue-600/25' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}"
                                >
                                    {{ auth()->user()->canAccessEditorialDesk() ? 'Meja Redaksi' : 'Ruang Pembaca' }}
                                </a>
                            </li>
                        @else
                            <li class="sm:hidden pt-2 mt-2 border-t border-slate-200 dark:border-slate-800 flex gap-2">
                                <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-2 px-3 w-1/2">Masuk</a>
                                <a href="{{ route('register') }}" class="uiv-btn-primary text-xs py-2 px-3 w-1/2 justify-center">Daftar</a>
                            </li>
                        @endauth
                        <li class="sm:hidden pt-2.5 mt-2 border-t border-slate-200 dark:border-slate-800 space-y-1.5">
                            <span class="block px-1 text-xs text-slate-500 dark:text-slate-400">Lensa Pembaca:</span>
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

    <!-- FLOWBITE DISMISSIBLE ALERTS -->
    @if (session('status'))
        <div class="portal-container pt-4">
            <div id="flash-status-alert" class="flex items-center p-4 text-emerald-800 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/70" role="status">
                <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <div class="ms-3 text-sm font-semibold">{{ session('status') }}</div>
                <button type="button" data-dismiss-target="#flash-status-alert" aria-label="Tutup" class="ms-auto -mx-1.5 -my-1.5 bg-emerald-50 text-emerald-600 rounded-lg p-1.5 hover:bg-emerald-100 inline-flex items-center justify-center h-8 w-8 dark:bg-transparent dark:text-emerald-300 dark:hover:bg-emerald-900/50 cursor-pointer">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="portal-container pt-4">
            <div class="p-4 text-sm text-red-800 rounded-2xl bg-red-50 dark:bg-red-950/60 dark:text-red-300 border border-red-200 dark:border-red-900" role="alert">
                <div class="font-bold mb-1">Mohon periksa kembali isian formulir:</div>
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

    <!-- FLOWBITE MODERN FOOTER -->
    <footer class="mt-16 bg-white dark:bg-gray-900 border-t border-slate-200 dark:border-slate-800">
        <div class="portal-container py-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                <div class="md:col-span-5 space-y-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-blue-600 text-white font-bold text-sm">
                            BM3
                        </span>
                        <span class="text-lg font-bold text-slate-900 dark:text-white">Warta BM3</span>
                    </a>
                    <p class="text-sm text-slate-600 dark:text-slate-400 max-w-md leading-relaxed">
                        Portal informasi satu pintu, meja redaksi jurnalisme siswa berjenjang, dan kalender agenda kegiatan interaktif SMK Bina Mandiri Multimedia.
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Modul A Lomba Web Development Kelas 11 &amp; 12 PPLG. Konten awal merupakan data simulasi portal sekolah.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2.5">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Navigasi Cepat</h2>
                    <ul class="text-sm text-slate-600 dark:text-slate-400 space-y-2">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Beranda Utama</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Arsip Berita &amp; Edaran</a></li>
                        <li><a href="{{ route('agendas.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Kalender &amp; Unduh .ics</a></li>
                        <li><a href="{{ route('posts.index', ['audiens' => 'parents']) }}" class="hover:text-blue-600 dark:hover:text-blue-400">Informasi Orang Tua / Wali</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-3">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Redaksi OSIS &amp; Humas</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-400">
                        Pengurus OSIS dan ekstrakurikuler dapat mengirim liputan serta usulan jadwal kegiatan untuk dikurasi pembina.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @auth
                            <a href="{{ route('dashboard.index') }}" class="uiv-btn-secondary text-xs py-2 px-3.5">Buka Dasbor</a>
                        @else
                            <a href="{{ route('login') }}" class="uiv-btn-primary text-xs py-2 px-4">Masuk Redaksi / Siswa</a>
                        @endauth
                    </div>
                </div>
            </div>

            <hr class="my-6 border-slate-200 dark:border-slate-800">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
                <span>SMK Bina Mandiri Multimedia — Program Keahlian PPLG, DKV, TJKT &amp; BCF</span>
                <span class="tabular-nums-mono">Laravel {{ app()->version() }} · Flowbite &amp; Uiverse UI</span>
            </div>
        </div>
    </footer>
</body>
</html>

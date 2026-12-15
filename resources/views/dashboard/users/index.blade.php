@extends('layouts.app')

@section('title', 'Manajemen Akun — Warta BM3')

@section('content')
    <section class="portal-container pt-6 sm:pt-8 space-y-7">
        <!-- Admin Workspace Sub-Navigation Tabs -->
        <div class="scroll-strip -mx-4 px-4 md:mx-0 md:px-0 border-b border-zinc-200 dark:border-zinc-800">
            <a href="{{ route('dashboard.index') }}" class="editorial-tab">
                Meja Redaksi &amp; Agenda
            </a>
            <a href="{{ route('editorial.users.index') }}" class="editorial-tab is-active">
                Manajemen Akun ({{ $roleCounts['total'] }})
            </a>
        </div>

        <!-- Open Header -->
        <div class="space-y-1.5 max-w-2xl">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-white">
                Manajemen Akun Guru, Jabatan &amp; Pengguna
            </h1>
            <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400">
                Siswa mendaftar mandiri lewat halaman Daftar Siswa, sedangkan akun khusus Guru, Staf, Pembina, atau Redaktur OSIS ditambahkan dan dikelola langsung di halaman ini.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left Column: Add Teacher / Staff / Official Account Form -->
            <div class="lg:col-span-5">
                <form method="POST" action="{{ route('editorial.users.store') }}" class="uiv-surface p-5 sm:p-6 space-y-4">
                    @csrf
                    <div class="space-y-1 pb-3 border-b border-zinc-200 dark:border-zinc-800">
                        <h2 class="text-base sm:text-lg font-bold text-zinc-950 dark:text-white">
                            Tambah Akun Guru / Jabatan Baru
                        </h2>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                            Akun langsung aktif dan siap digunakan masuk setelah disimpan.
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="new-user-name" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Nama Lengkap &amp; Gelar</label>
                        <input id="new-user-name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Dra. Siti Rahmawati, M.Pd." class="fb-input text-sm">
                    </div>

                    <div class="space-y-1.5">
                        <label for="new-user-email" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Surel Resmi</label>
                        <input id="new-user-email" type="email" name="email" value="{{ old('email') }}" required placeholder="siti.rahma@bm3.sch.id" class="fb-input text-sm">
                    </div>

                    <div class="space-y-1.5">
                        <label for="new-user-role" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Peran Akses</label>
                        <select id="new-user-role" name="role" required class="fb-input text-sm">
                            <option value="teacher" @selected(old('role', 'teacher') === 'teacher')>Guru &amp; Staf Sekolah</option>
                            <option value="editor" @selected(old('role') === 'editor')>Redaktur OSIS &amp; Jurnalistik</option>
                            <option value="admin" @selected(old('role') === 'admin')>Admin / Pembina Redaksi</option>
                            <option value="student" @selected(old('role') === 'student')>Siswa / Murid</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="new-user-unit" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Jabatan / Unit / Kelas</label>
                        <input id="new-user-unit" type="text" name="unit" value="{{ old('unit') }}" required placeholder="Contoh: Wakasek Kurikulum / Guru Produktif PPLG" class="fb-input text-sm">
                    </div>

                    <div class="space-y-1.5">
                        <label for="new-user-password" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Kata Sandi Awal</label>
                        <input id="new-user-password" type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="fb-input text-sm">
                    </div>

                    <button type="submit" class="uiv-btn-primary w-full justify-center py-2.5 text-sm">
                        Tambah Akun
                    </button>
                </form>
            </div>

            <!-- Right Column: Search, Role Filter Tabs & Accounts List -->
            <div class="lg:col-span-7 space-y-5">
                <div class="space-y-3">
                    <form method="GET" action="{{ route('editorial.users.index') }}" class="flex gap-2">
                        @if ($roleFilter !== '')
                            <input type="hidden" name="peran" value="{{ $roleFilter }}">
                        @endif
                        <div class="relative grow">
                            <label for="user-search" class="sr-only">Cari akun pengguna</label>
                            <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-zinc-400">
                                <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                </svg>
                            </div>
                            <input
                                id="user-search"
                                type="search"
                                name="q"
                                value="{{ $searchQuery }}"
                                placeholder="Cari nama, surel, atau jabatan..."
                                class="fb-input ps-9 py-2 text-sm bg-zinc-50 dark:bg-zinc-900"
                            >
                        </div>
                        <button type="submit" class="uiv-btn-secondary text-xs px-3.5">Cari</button>
                        @if ($searchQuery !== '' || $roleFilter !== '')
                            <a href="{{ route('editorial.users.index') }}" class="uiv-btn-secondary text-xs px-3">Reset</a>
                        @endif
                    </form>

                    <!-- Role Filter Underline Tabs -->
                    <div class="scroll-strip -mx-4 px-4 md:mx-0 md:px-0 border-b border-zinc-200 dark:border-zinc-800">
                        @foreach ([
                            '' => 'Semua ('.$roleCounts['total'].')',
                            'teacher' => 'Guru & Staf ('.$roleCounts['teacher'].')',
                            'editor' => 'Redaktur OSIS ('.$roleCounts['editor'].')',
                            'admin' => 'Admin ('.$roleCounts['admin'].')',
                            'student' => 'Siswa ('.$roleCounts['student'].')',
                        ] as $rKey => $rLabel)
                            <a
                                href="{{ route('editorial.users.index', array_filter(['peran' => $rKey !== '' ? $rKey : null, 'q' => $searchQuery !== '' ? $searchQuery : null])) }}"
                                class="editorial-tab text-xs sm:text-sm {{ $roleFilter === $rKey ? 'is-active' : '' }}"
                            >
                                {{ $rLabel }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Hairline User Rows -->
                <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse ($managedUsers as $mUser)
                        <div class="py-4 first:pt-1 space-y-3 text-xs">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 space-y-0.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-sm text-zinc-950 dark:text-white">{{ $mUser->name }}</span>
                                        <span class="font-semibold text-teal-700 dark:text-teal-400">{{ $mUser->roleLabel() }}</span>
                                    </div>
                                    <div class="text-zinc-500 dark:text-zinc-400 truncate">
                                        {{ $mUser->email }}
                                        @if ($mUser->posts_count > 0)
                                            — <span class="tabular-nums-clean">{{ $mUser->posts_count }} artikel</span>
                                        @endif
                                    </div>
                                </div>

                                @if ($mUser->id !== $user->id)
                                    <form method="POST" action="{{ route('editorial.users.destroy', $mUser) }}" onsubmit="return confirm('Hapus akun {{ addslashes($mUser->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 dark:text-red-400 font-semibold hover:underline cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 font-semibold shrink-0">
                                        Sesi Aktif
                                    </span>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('editorial.users.role', $mUser) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2">
                                @csrf
                                @method('PUT')
                                <div class="sm:col-span-6">
                                    <label for="unit-{{ $mUser->id }}" class="sr-only">Jabatan atau Kelas {{ $mUser->name }}</label>
                                    <input
                                        id="unit-{{ $mUser->id }}"
                                        type="text"
                                        name="unit"
                                        value="{{ $mUser->unit }}"
                                        placeholder="Jabatan / Unit / Kelas"
                                        class="fb-input py-1.5 text-xs bg-zinc-50 dark:bg-zinc-900"
                                    >
                                </div>
                                <div class="sm:col-span-4">
                                    <label for="role-{{ $mUser->id }}" class="sr-only">Peran {{ $mUser->name }}</label>
                                    <select id="role-{{ $mUser->id }}" name="role" class="fb-input py-1.5 text-xs bg-zinc-50 dark:bg-zinc-900" @disabled($mUser->id === $user->id)>
                                        <option value="student" @selected($mUser->role === 'student')>Siswa / Murid</option>
                                        <option value="editor" @selected($mUser->role === 'editor')>Redaktur OSIS</option>
                                        <option value="teacher" @selected($mUser->role === 'teacher')>Guru &amp; Staf</option>
                                        <option value="admin" @selected($mUser->role === 'admin')>Admin / Pembina</option>
                                    </select>
                                    @if ($mUser->id === $user->id)
                                        <input type="hidden" name="role" value="admin">
                                    @endif
                                </div>
                                <div class="sm:col-span-2">
                                    <button type="submit" class="uiv-btn-secondary w-full text-xs py-1.5 px-2.5">Simpan</button>
                                </div>
                            </form>
                        </div>
                    @empty
                        <div class="py-10 text-center text-sm text-zinc-500 dark:text-zinc-400">
                            Tidak ditemukan akun yang sesuai pencarian.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Masuk Akun — Warta BM3')

@section('content')
    <section class="portal-container pt-10">
        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            <!-- Flowbite Sign-In Card (7 cols) -->
            <div class="md:col-span-7 p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-sm space-y-6">
                <div class="space-y-1.5">
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                        Masuk ke Ruang Layanan
                    </h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Gunakan akun Pembina/Admin, Redaktur OSIS &amp; Jurnalistik, atau Siswa SMK Bina Mandiri Multimedia.
                    </p>
                </div>

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Surel Sekolah</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@bm3.sch.id" class="fb-input">
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Kata Sandi</label>
                        <input id="password" type="password" name="password" required placeholder="Masukkan kata sandi" class="fb-input">
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-400 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span>Ingat sesi saya</span>
                        </label>
                        <a href="{{ route('register') }}" class="font-bold text-blue-600 dark:text-blue-400 hover:underline">
                            Daftar akun baru
                        </a>
                    </div>

                    <button type="submit" class="uiv-btn-primary w-full justify-center py-3">
                        <span>Masuk ke Portal</span>
                        <span class="uiv-btn-icon">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </span>
                    </button>
                </form>
            </div>

            <!-- Uiverse Interactive Demo Role Cards (5 cols) -->
            <aside class="md:col-span-5 p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4">
                <div class="space-y-1 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Akun Uji Demonstrasi Lomba</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Klik kartu peran untuk mengisi otomatis surel &amp; sandi (<code class="tabular-nums-mono font-semibold text-blue-600 dark:text-blue-400">password123</code>).
                    </p>
                </div>

                <div class="space-y-2.5">
                    @foreach ([
                        ['role' => 'Admin / Pembina', 'badge' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200', 'name' => 'Hendra Wijaya, S.Kom.', 'email' => 'pembina@bm3.sch.id'],
                        ['role' => 'Redaktur OSIS', 'badge' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200', 'name' => 'Nadia Putri Pratama (XII PPLG 1)', 'email' => 'redaksi.osis@bm3.sch.id'],
                        ['role' => 'Jurnalistik DKV', 'badge' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200', 'name' => 'Rafi Akbar Ramadhan (XI DKV 2)', 'email' => 'jurnalistik@bm3.sch.id'],
                        ['role' => 'Siswa / Pembaca', 'badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300', 'name' => 'Dimas Arya Saputra (XI PPLG 2)', 'email' => 'siswa.pplg@bm3.sch.id'],
                    ] as $demo)
                        <button
                            type="button"
                            data-demo-email="{{ $demo['email'] }}"
                            data-demo-password="password123"
                            class="uiv-card w-full text-left p-3.5 cursor-pointer space-y-1"
                        >
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $demo['badge'] }}">{{ $demo['role'] }}</span>
                                <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Pilih</span>
                            </div>
                            <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $demo['name'] }}</div>
                            <div class="text-xs text-slate-500 tabular-nums-mono">{{ $demo['email'] }}</div>
                        </button>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>
@endsection

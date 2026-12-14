@extends('layouts.app')

@section('title', 'Daftar Akun Siswa — Warta BM3')

@section('content')
    <section class="portal-container pt-8 sm:pt-10">
        <div class="max-w-xl mx-auto uiv-card p-6 sm:p-8 space-y-6">
            <div class="space-y-1.5">
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                    Daftar Akun Siswa
                </h1>
                <p class="text-sm text-slate-600 dark:text-slate-400">
                    Pendaftaran mandiri khusus siswa SMK Bina Mandiri Multimedia untuk menyimpan bacaan, berdiskusi, dan konfirmasi kehadiran agenda.
                </p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Nama Lengkap Siswa</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Rizky Maulana" class="fb-input">
                </div>

                <div class="space-y-1.5">
                    <label for="unit" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Kelas &amp; Jurusan</label>
                    <input id="unit" type="text" name="unit" value="{{ old('unit') }}" required placeholder="Contoh: Kelas XI PPLG 1 atau XII DKV 2" class="fb-input">
                </div>

                <div class="space-y-1.5">
                    <label for="reg-email" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Surel Siswa</label>
                    <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama.siswa@bm3.sch.id" class="fb-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label for="reg-password" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Kata Sandi (min. 8 karakter)</label>
                        <input id="reg-password" type="password" name="password" required class="fb-input">
                    </div>
                    <div class="space-y-1.5">
                        <label for="reg-password-confirm" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Ulangi Kata Sandi</label>
                        <input id="reg-password-confirm" type="password" name="password_confirmation" required class="fb-input">
                    </div>
                </div>

                <button type="submit" class="uiv-btn-primary w-full justify-center py-2.5">
                    <span>Daftar Akun Siswa</span>
                </button>

                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-1.5 text-xs text-slate-500 dark:text-slate-400">
                    <p>
                        Catatan: Akun khusus <strong class="text-slate-700 dark:text-slate-300">Guru, Staf, Pembina, atau Redaktur OSIS</strong> ditambahkan langsung oleh Admin melalui Meja Redaksi.
                    </p>
                    <p>
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-bold text-blue-700 dark:text-blue-400 hover:underline">Masuk Akun</a>
                    </p>
                </div>
            </form>
        </div>
    </section>
@endsection

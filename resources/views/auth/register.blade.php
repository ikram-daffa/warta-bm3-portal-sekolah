@extends('layouts.app')

@section('title', 'Daftar Akun Warga Sekolah — Warta BM3')

@section('content')
    <section class="portal-container pt-10">
        <div class="max-w-xl mx-auto p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-sm space-y-6">
            <div class="space-y-1.5">
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                    Buat Akun Warga Sekolah
                </h1>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Simpan daftar bacaan penting, ikut berdiskusi pada artikel berita, dan konfirmasi kehadiran pada agenda kegiatan.
                </p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="name" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Rizky Maulana" class="fb-input">
                </div>

                <div class="space-y-1.5">
                    <label for="unit" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Kelas / Jurusan / Peran</label>
                    <input id="unit" type="text" name="unit" value="{{ old('unit') }}" required placeholder="Contoh: Siswa XI PPLG 1 atau Wali Murid Kelas X DKV" class="fb-input">
                </div>

                <div class="space-y-1.5">
                    <label for="reg-email" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Alamat Surel</label>
                    <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@bm3.sch.id" class="fb-input">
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

                <button type="submit" class="uiv-btn-primary w-full justify-center py-3">
                    <span>Daftarkan Akun Warga</span>
                </button>

                <p class="text-xs text-center text-slate-500 dark:text-slate-400">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-blue-600 dark:text-blue-400 hover:underline">Masuk di sini</a>
                </p>
            </form>
        </div>
    </section>
@endsection

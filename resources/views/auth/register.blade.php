@extends('layouts.app')

@section('title', 'Daftar Akun Warga Sekolah — Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-10">
        <div class="max-w-xl mx-auto p-6 sm:p-8 rounded-[4px] border border-rule-strong bg-surface space-y-5">
            <div class="space-y-1.5 pb-4 border-b border-rule">
                <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-ink">
                    Registrasi Akun Warga Sekolah
                </h1>
                <p class="text-sm text-ink-secondary">
                    Buat akun untuk menyimpan daftar bacaan edaran penting, berdiskusi pada artikel berita, serta konfirmasi kehadiran pada agenda kegiatan SMK Bina Mandiri Multimedia.
                </p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="name" class="block text-sm font-semibold text-ink">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Rizky Maulana" class="editorial-input">
                </div>

                <div class="space-y-1.5">
                    <label for="unit" class="block text-sm font-semibold text-ink">Kelas / Jurusan / Peran di Sekolah</label>
                    <input id="unit" type="text" name="unit" value="{{ old('unit') }}" required placeholder="Contoh: Siswa XI PPLG 1 atau Wali Murid Kelas X DKV" class="editorial-input">
                </div>

                <div class="space-y-1.5">
                    <label for="reg-email" class="block text-sm font-semibold text-ink">Alamat Surel</label>
                    <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@bm3.sch.id" class="editorial-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-1.5">
                        <label for="reg-password" class="block text-sm font-semibold text-ink">Kata Sandi (min. 8 karakter)</label>
                        <input id="reg-password" type="password" name="password" required class="editorial-input">
                    </div>
                    <div class="space-y-1.5">
                        <label for="reg-password-confirm" class="block text-sm font-semibold text-ink">Ulangi Kata Sandi</label>
                        <input id="reg-password-confirm" type="password" name="password_confirmation" required class="editorial-input">
                    </div>
                </div>

                <button type="submit" class="btn-press-primary w-full py-2.5">
                    Daftarkan Akun Warga
                </button>

                <p class="text-xs text-center text-ink-secondary pt-1">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-semibold text-accent hover:underline underline-offset-4">Masuk di sini</a>
                </p>
            </form>
        </div>
    </section>
@endsection

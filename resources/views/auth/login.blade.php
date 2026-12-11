@extends('layouts.app')

@section('title', 'Masuk Akun — Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-10">
        <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
            <!-- Login Form (7 cols) -->
            <div class="md:col-span-7 p-6 sm:p-8 rounded-[4px] border border-rule-strong bg-surface space-y-5">
                <div class="space-y-1.5 pb-4 border-b border-rule">
                    <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-ink">
                        Masuk Ruang Layanan Warta BM3
                    </h1>
                    <p class="text-sm text-ink-secondary">
                        Gunakan akun Pembina/Admin, Redaktur OSIS &amp; Jurnalistik, atau Siswa SMK Bina Mandiri Multimedia.
                    </p>
                </div>

                <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-1.5">
                        <label for="email" class="block text-sm font-semibold text-ink">Alamat Surel Sekolah</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            placeholder="nama@bm3.sch.id"
                            class="editorial-input"
                        >
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="block text-sm font-semibold text-ink">Kata Sandi</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="Masukkan kata sandi"
                            class="editorial-input"
                        >
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center gap-2 text-ink-secondary cursor-pointer">
                            <input type="checkbox" name="remember" class="accent-accent">
                            <span>Ingat sesi saya di perangkat ini</span>
                        </label>
                        <a href="{{ route('register') }}" class="font-semibold text-accent hover:underline underline-offset-4">
                            Belum punya akun? Daftar
                        </a>
                    </div>

                    <button type="submit" class="btn-press-primary w-full py-2.5">
                        Masuk ke Portal
                    </button>
                </form>
            </div>

            <!-- 1-Click Demo Credentials Card for Jury Assessment (5 cols) -->
            <aside class="md:col-span-5 p-5 rounded-[4px] border border-rule bg-surface space-y-4">
                <div class="space-y-1 pb-3 border-b border-rule">
                    <h2 class="font-editorial text-lg font-bold text-ink">Akun Uji Demonstrasi Lomba</h2>
                    <p class="text-xs text-ink-secondary">
                        Klik salah satu kartu peran di bawah untuk mengisi otomatis surel dan kata sandi (<code class="tabular-nums-mono text-ink">password123</code>) saat demonstrasi penjurian.
                    </p>
                </div>

                <div class="space-y-2.5">
                    <button
                        type="button"
                        data-demo-email="pembina@bm3.sch.id"
                        data-demo-password="password123"
                        class="w-full text-left p-3 rounded-[3px] border border-rule bg-surface-muted/40 hover:border-ink cursor-pointer space-y-1"
                    >
                        <div class="flex items-center justify-between">
                            <span class="editorial-tag editorial-tag-vermilion">Admin / Pembina</span>
                            <span class="text-xs tabular-nums-mono text-ink-muted">Isi otomatis</span>
                        </div>
                        <div class="text-sm font-bold text-ink">Hendra Wijaya, S.Kom.</div>
                        <div class="text-xs text-ink-muted tabular-nums-mono">pembina@bm3.sch.id</div>
                    </button>

                    <button
                        type="button"
                        data-demo-email="redaksi.osis@bm3.sch.id"
                        data-demo-password="password123"
                        class="w-full text-left p-3 rounded-[3px] border border-rule bg-surface-muted/40 hover:border-ink cursor-pointer space-y-1"
                    >
                        <div class="flex items-center justify-between">
                            <span class="editorial-tag editorial-tag-amber">Redaktur OSIS</span>
                            <span class="text-xs tabular-nums-mono text-ink-muted">Isi otomatis</span>
                        </div>
                        <div class="text-sm font-bold text-ink">Nadia Putri Pratama (XII PPLG 1)</div>
                        <div class="text-xs text-ink-muted tabular-nums-mono">redaksi.osis@bm3.sch.id</div>
                    </button>

                    <button
                        type="button"
                        data-demo-email="jurnalistik@bm3.sch.id"
                        data-demo-password="password123"
                        class="w-full text-left p-3 rounded-[3px] border border-rule bg-surface-muted/40 hover:border-ink cursor-pointer space-y-1"
                    >
                        <div class="flex items-center justify-between">
                            <span class="editorial-tag editorial-tag-amber">Jurnalistik DKV</span>
                            <span class="text-xs tabular-nums-mono text-ink-muted">Isi otomatis</span>
                        </div>
                        <div class="text-sm font-bold text-ink">Rafi Akbar Ramadhan (XI DKV 2)</div>
                        <div class="text-xs text-ink-muted tabular-nums-mono">jurnalistik@bm3.sch.id</div>
                    </button>

                    <button
                        type="button"
                        data-demo-email="siswa.pplg@bm3.sch.id"
                        data-demo-password="password123"
                        class="w-full text-left p-3 rounded-[3px] border border-rule bg-surface-muted/40 hover:border-ink cursor-pointer space-y-1"
                    >
                        <div class="flex items-center justify-between">
                            <span class="editorial-tag editorial-tag-forest">Siswa / Pembaca</span>
                            <span class="text-xs tabular-nums-mono text-ink-muted">Isi otomatis</span>
                        </div>
                        <div class="text-sm font-bold text-ink">Dimas Arya Saputra (XI PPLG 2)</div>
                        <div class="text-xs text-ink-muted tabular-nums-mono">siswa.pplg@bm3.sch.id</div>
                    </button>
                </div>
            </aside>
        </div>
    </section>
@endsection

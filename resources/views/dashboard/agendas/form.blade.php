@extends('layouts.app')

@section('title', ($isEdit ? 'Sunting Agenda Sekolah' : 'Tambah Agenda Sekolah').' — Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-8">
        <div class="max-w-3xl mx-auto space-y-5">
            <a href="{{ route('dashboard.index') }}" class="text-xs font-semibold text-ink-secondary hover:text-accent hover:underline underline-offset-4">
                Kembali ke Meja Redaksi
            </a>

            <form
                method="POST"
                action="{{ $isEdit ? route('editorial.agendas.update', $agenda) : route('editorial.agendas.store') }}"
                class="p-6 sm:p-8 rounded-[4px] border border-rule-strong bg-surface space-y-5"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="pb-3 border-b border-rule">
                    <h1 class="font-editorial text-2xl font-bold text-ink">
                        {{ $isEdit ? 'Perbarui Jadwal Agenda Sekolah' : 'Catat Jadwal Agenda Sekolah Baru' }}
                    </h1>
                    <p class="text-xs text-ink-secondary mt-1">
                        Setiap agenda yang tayang otomatis dilengkapi penghitung waktu mundur, ekspor Google Calendar, serta berkas unduhan iCalendar (.ics).
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="agenda-title" class="block text-sm font-semibold text-ink">Nama Kegiatan / Agenda</label>
                    <input
                        id="agenda-title"
                        type="text"
                        name="title"
                        value="{{ old('title', $agenda->title) }}"
                        required
                        placeholder="Contoh: Presentasi Lomba Web Development PPLG 2026"
                        class="editorial-input font-semibold"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label for="agenda-cat" class="block text-xs font-semibold text-ink">Kategori Kegiatan</label>
                        <select id="agenda-cat" name="category" required class="editorial-input text-sm">
                            <option value="akademik" @selected(old('category', $agenda->category) === 'akademik')>Kalender Akademik</option>
                            <option value="lomba" @selected(old('category', $agenda->category) === 'lomba')>Kompetisi &amp; Lomba</option>
                            <option value="osis" @selected(old('category', $agenda->category) === 'osis')>Kegiatan OSIS &amp; Ekskul</option>
                            <option value="acara_sekolah" @selected(old('category', $agenda->category) === 'acara_sekolah')>Acara Resmi Sekolah</option>
                            <option value="industri" @selected(old('category', $agenda->category) === 'industri')>Kunjungan Industri &amp; PKL</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="agenda-aud" class="block text-xs font-semibold text-ink">Sasaran Warga</label>
                        <select id="agenda-aud" name="target_audience" required class="editorial-input text-sm">
                            <option value="all" @selected(old('target_audience', $agenda->target_audience) === 'all')>Semua Warga BM3</option>
                            <option value="students" @selected(old('target_audience', $agenda->target_audience) === 'students')>Siswa</option>
                            <option value="teachers" @selected(old('target_audience', $agenda->target_audience) === 'teachers')>Guru &amp; Staf</option>
                            <option value="parents" @selected(old('target_audience', $agenda->target_audience) === 'parents')>Orang Tua / Wali</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="agenda-scope" class="block text-xs font-semibold text-ink">Lingkup Kelas / Jurusan</label>
                        <input
                            id="agenda-scope"
                            type="text"
                            name="department_scope"
                            value="{{ old('department_scope', $agenda->department_scope) }}"
                            required
                            placeholder="Kelas 11 & 12 PPLG"
                            class="editorial-input text-sm"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="starts_at" class="block text-xs font-semibold text-ink">Waktu Mulai</label>
                        <input
                            id="starts_at"
                            type="datetime-local"
                            name="starts_at"
                            value="{{ old('starts_at', $agenda->starts_at?->format('Y-m-d\TH:i')) }}"
                            required
                            class="editorial-input text-sm tabular-nums-mono"
                        >
                    </div>
                    <div class="space-y-1.5">
                        <label for="ends_at" class="block text-xs font-semibold text-ink">Waktu Selesai</label>
                        <input
                            id="ends_at"
                            type="datetime-local"
                            name="ends_at"
                            value="{{ old('ends_at', $agenda->ends_at?->format('Y-m-d\TH:i')) }}"
                            required
                            class="editorial-input text-sm tabular-nums-mono"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="location" class="block text-xs font-semibold text-ink">Ruang / Lokasi Pelaksanaan</label>
                        <input
                            id="location"
                            type="text"
                            name="location"
                            value="{{ old('location', $agenda->location) }}"
                            required
                            placeholder="Lab Utama PPLG / Aula BM3"
                            class="editorial-input text-sm"
                        >
                    </div>
                    <div class="space-y-1.5">
                        <label for="organizer" class="block text-xs font-semibold text-ink">Unit Penyelenggara</label>
                        <input
                            id="organizer"
                            type="text"
                            name="organizer"
                            value="{{ old('organizer', $agenda->organizer) }}"
                            required
                            placeholder="OSIS / Panitia Lomba PPLG"
                            class="editorial-input text-sm"
                        >
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="description" class="block text-sm font-semibold text-ink">Rincian Acara &amp; Perlengkapan Peserta</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        required
                        placeholder="Jelaskan agenda kegiatan, ketentuan pakaian/perlengkapan, atau berkas yang perlu disiapkan..."
                        class="editorial-input text-sm"
                    >{{ old('description', $agenda->description) }}</textarea>
                </div>

                <div class="flex flex-wrap gap-5 text-xs pt-1">
                    <label class="inline-flex items-center gap-2 text-ink-secondary cursor-pointer">
                        <input type="checkbox" name="is_all_day" value="1" @checked(old('is_all_day', $agenda->is_all_day)) class="accent-accent">
                        <span>Kegiatan berlangsung seharian penuh</span>
                    </label>
                    @if (auth()->user()->isAdmin())
                        <label class="inline-flex items-center gap-2 text-ink-secondary cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $agenda->is_featured)) class="accent-accent">
                            <span>Tampilkan pada Sorotan Hitung Mundur Utama</span>
                        </label>
                    @endif
                </div>

                <div class="pt-3 border-t border-rule flex flex-wrap justify-end gap-3">
                    <a href="{{ route('dashboard.index') }}" class="btn-press-outline">Batal</a>
                    <button type="submit" class="btn-press-primary">
                        {{ $isEdit ? 'Simpan Perubahan Agenda' : (auth()->user()->isAdmin() ? 'Terbitkan Agenda' : 'Ajukan Usulan Agenda') }}
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

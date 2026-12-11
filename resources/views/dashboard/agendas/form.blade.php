@extends('layouts.app')

@section('title', ($isEdit ? 'Sunting Agenda Sekolah' : 'Tambah Agenda Sekolah').' — Warta BM3')

@section('content')
    <section class="portal-container pt-8">
        <div class="max-w-3xl mx-auto space-y-5">
            <a href="{{ route('dashboard.index') }}" class="uiv-btn-secondary text-xs py-1.5 px-3">
                Kembali ke Meja Redaksi
            </a>

            <form
                method="POST"
                action="{{ $isEdit ? route('editorial.agendas.update', $agenda) : route('editorial.agendas.store') }}"
                class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-5"
            >
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="pb-3 border-b border-slate-100 dark:border-slate-800">
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                        {{ $isEdit ? 'Perbarui Jadwal Agenda Sekolah' : 'Catat Jadwal Agenda Sekolah Baru' }}
                    </h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Dilengkapi hitung mundur otomatis, tautan Google Calendar, serta berkas unduhan iCalendar (.ics).
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="agenda-title" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Nama Kegiatan / Agenda</label>
                    <input id="agenda-title" type="text" name="title" value="{{ old('title', $agenda->title) }}" required placeholder="Contoh: Presentasi Lomba Web Development PPLG 2026" class="fb-input font-semibold">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label for="agenda-cat" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Kategori Kegiatan</label>
                        <select id="agenda-cat" name="category" required class="fb-input text-xs">
                            <option value="akademik" @selected(old('category', $agenda->category) === 'akademik')>Kalender Akademik</option>
                            <option value="lomba" @selected(old('category', $agenda->category) === 'lomba')>Kompetisi &amp; Lomba</option>
                            <option value="osis" @selected(old('category', $agenda->category) === 'osis')>Kegiatan OSIS &amp; Ekskul</option>
                            <option value="acara_sekolah" @selected(old('category', $agenda->category) === 'acara_sekolah')>Acara Resmi Sekolah</option>
                            <option value="industri" @selected(old('category', $agenda->category) === 'industri')>Kunjungan Industri &amp; PKL</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="agenda-aud" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Sasaran Warga</label>
                        <select id="agenda-aud" name="target_audience" required class="fb-input text-xs">
                            <option value="all" @selected(old('target_audience', $agenda->target_audience) === 'all')>Semua Warga BM3</option>
                            <option value="students" @selected(old('target_audience', $agenda->target_audience) === 'students')>Siswa</option>
                            <option value="teachers" @selected(old('target_audience', $agenda->target_audience) === 'teachers')>Guru &amp; Staf</option>
                            <option value="parents" @selected(old('target_audience', $agenda->target_audience) === 'parents')>Orang Tua / Wali</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="agenda-scope" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Lingkup Kelas / Jurusan</label>
                        <input id="agenda-scope" type="text" name="department_scope" value="{{ old('department_scope', $agenda->department_scope) }}" required placeholder="Kelas 11 & 12 PPLG" class="fb-input text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="starts_at" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Waktu Mulai</label>
                        <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', $agenda->starts_at?->format('Y-m-d\TH:i')) }}" required class="fb-input text-xs tabular-nums-mono">
                    </div>
                    <div class="space-y-1.5">
                        <label for="ends_at" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Waktu Selesai</label>
                        <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', $agenda->ends_at?->format('Y-m-d\TH:i')) }}" required class="fb-input text-xs tabular-nums-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label for="location" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Ruang / Lokasi</label>
                        <input id="location" type="text" name="location" value="{{ old('location', $agenda->location) }}" required placeholder="Lab Utama PPLG / Aula BM3" class="fb-input text-xs">
                    </div>
                    <div class="space-y-1.5">
                        <label for="organizer" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Unit Penyelenggara</label>
                        <input id="organizer" type="text" name="organizer" value="{{ old('organizer', $agenda->organizer) }}" required placeholder="OSIS / Panitia Lomba PPLG" class="fb-input text-xs">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="description" class="block text-xs font-bold text-slate-700 dark:text-slate-300">Rincian Acara</label>
                    <textarea id="description" name="description" rows="4" required placeholder="Jelaskan rincian kegiatan..." class="fb-input">{{ old('description', $agenda->description) }}</textarea>
                </div>

                <div class="flex flex-wrap gap-5 text-xs">
                    <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300 cursor-pointer">
                        <input type="checkbox" name="is_all_day" value="1" @checked(old('is_all_day', $agenda->is_all_day)) class="rounded text-blue-600">
                        <span>Kegiatan seharian penuh</span>
                    </label>
                    @if (auth()->user()->isAdmin())
                        <label class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $agenda->is_featured)) class="rounded text-blue-600">
                            <span>Tampilkan di Sorotan Hitung Mundur Utama</span>
                        </label>
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-wrap justify-end gap-3">
                    <a href="{{ route('dashboard.index') }}" class="uiv-btn-secondary">Batal</a>
                    <button type="submit" class="uiv-btn-primary">
                        {{ $isEdit ? 'Simpan Perubahan' : (auth()->user()->isAdmin() ? 'Terbitkan Agenda' : 'Ajukan Usulan Agenda') }}
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', $agenda->title.' — Agenda Warta BM3')

@section('content')
    <section class="portal-container pt-8">
        <nav class="flex mb-5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a></li>
                <li><span>/</span></li>
                <li><a href="{{ route('agendas.index') }}" class="hover:text-blue-600">Kalender Agenda</a></li>
                <li><span>/</span></li>
                <li class="text-slate-700 dark:text-slate-200 truncate max-w-xs">{{ $agenda->title }}</li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 space-y-6">
                <div class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-6">
                    <div class="space-y-3 pb-5 border-b border-slate-200 dark:border-slate-800">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200">{{ $agenda->categoryLabel() }}</span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300">{{ $agenda->timingLabel() }}</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">{{ $agenda->audienceLabel() }}</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white leading-tight">
                            {{ $agenda->title }}
                        </h1>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 text-sm">
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Mulai Pelaksanaan</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums-mono mt-0.5">{{ $agenda->starts_at->translatedFormat('l, d F Y, H:i') }} WIB</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Selesai Pelaksanaan</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums-mono mt-0.5">{{ $agenda->ends_at->translatedFormat('l, d F Y, H:i') }} WIB</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Lokasi Ruang</div>
                            <div class="font-bold text-slate-900 dark:text-white mt-0.5">{{ $agenda->location }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Lingkup Peserta &amp; Penyelenggara</div>
                            <div class="font-bold text-slate-900 dark:text-white mt-0.5">{{ $agenda->department_scope }} — {{ $agenda->organizer }}</div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">Uraian Kegiatan</h2>
                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $agenda->description }}</p>
                    </div>

                    <div class="p-5 rounded-xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-900 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div class="text-sm font-bold text-slate-900 dark:text-white">Simpan Jadwal ke Perangkat</div>
                            <div class="text-xs text-slate-600 dark:text-slate-300">Tambahkan pengingat otomatis ke Google Calendar atau aplikasi kalender ponsel (.ics).</div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ $agenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-primary text-xs py-2 px-4">Simpan ke Google Calendar</a>
                            <a href="{{ route('agendas.ics', $agenda) }}" class="uiv-btn-secondary text-xs py-2 px-4">Unduh Berkas .ics</a>
                        </div>
                    </div>
                </div>

                <!-- RSVP Section -->
                <section class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-5">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                        Konfirmasi Kehadiran Warga Sekolah ({{ $agenda->rsvps_count }})
                    </h2>

                    @auth
                        <form method="POST" action="{{ route('agendas.rsvp', $agenda) }}" class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-3">
                            @csrf
                            <div class="text-xs font-bold text-slate-800 dark:text-slate-200">
                                Catat kehadiran kamu ({{ auth()->user()->name }})
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                <div class="sm:col-span-4">
                                    <select name="attendance_status" class="fb-input text-xs">
                                        <option value="going" @selected($userRsvp?->attendance_status === 'going')>Hadir / Mengikuti</option>
                                        <option value="interested" @selected($userRsvp?->attendance_status === 'interested')>Tandai Pengingat</option>
                                        @if ($userRsvp)
                                            <option value="cancel">Batalkan Konfirmasi</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="sm:col-span-5">
                                    <input type="text" name="note" value="{{ old('note', $userRsvp?->note) }}" placeholder="Keterangan kelas/perwakilan (opsional)" class="fb-input text-xs">
                                </div>
                                <div class="sm:col-span-3">
                                    <button type="submit" class="uiv-btn-primary w-full justify-center text-xs py-2.5">Simpan</button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-600 dark:text-slate-300">
                            <span>Masuk akun warga sekolah untuk konfirmasi kehadiran pada agenda ini.</span>
                            <a href="{{ route('login') }}" class="uiv-btn-secondary text-xs py-1.5 px-3.5">Masuk Akun</a>
                        </div>
                    @endauth

                    @if ($agenda->rsvps->isNotEmpty())
                        <div class="divide-y divide-slate-100 dark:divide-slate-800 border border-slate-200 dark:border-slate-800 rounded-xl overflow-hidden">
                            @foreach ($agenda->rsvps as $rsvp)
                                <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-2 text-xs bg-white dark:bg-gray-900">
                                    <div>
                                        <strong class="text-slate-900 dark:text-white">{{ $rsvp->user->name }}</strong>
                                        <span class="text-slate-500">({{ $rsvp->user->unit ?? $rsvp->user->roleLabel() }})</span>
                                        @if ($rsvp->note)
                                            <span class="block text-slate-600 dark:text-slate-400 mt-0.5">{{ $rsvp->note }}</span>
                                        @endif
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full font-semibold {{ $rsvp->attendance_status === 'going' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                        {{ $rsvp->attendance_status === 'going' ? 'Siap Hadir' : 'Pengingat' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <aside class="lg:col-span-4 space-y-5">
                <div
                    class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4"
                    data-countdown-target="{{ $agenda->starts_at->toIso8601String() }}"
                >
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Hitung Mundur Pelaksanaan</h2>
                    <div class="grid grid-cols-4 gap-2">
                        <div class="uiv-digit-tile">
                            <span data-cd-days class="tabular-nums-mono text-xl font-bold leading-none">00</span>
                            <span class="text-xs text-slate-400 mt-1">Hari</span>
                        </div>
                        <div class="uiv-digit-tile">
                            <span data-cd-hours class="tabular-nums-mono text-xl font-bold leading-none">00</span>
                            <span class="text-xs text-slate-400 mt-1">Jam</span>
                        </div>
                        <div class="uiv-digit-tile">
                            <span data-cd-mins class="tabular-nums-mono text-xl font-bold leading-none">00</span>
                            <span class="text-xs text-slate-400 mt-1">Menit</span>
                        </div>
                        <div class="uiv-digit-tile">
                            <span data-cd-secs class="tabular-nums-mono text-xl font-bold text-blue-400 leading-none">00</span>
                            <span class="text-xs text-slate-400 mt-1">Detik</span>
                        </div>
                    </div>
                    <p data-cd-status class="text-xs text-slate-500 dark:text-slate-400">Zona waktu sekolah (WIB)</p>
                </div>

                @if ($otherAgendas->isNotEmpty())
                    <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-3">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white pb-2 border-b border-slate-100 dark:border-slate-800">
                            Agenda Terdekat Lainnya
                        </h2>
                        <div class="space-y-3">
                            @foreach ($otherAgendas as $other)
                                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 space-y-1">
                                    <div class="text-xs tabular-nums-mono text-blue-600 dark:text-blue-400 font-semibold">
                                        {{ $other->starts_at->translatedFormat('d M Y, H:i') }} WIB
                                    </div>
                                    <a href="{{ route('agendas.show', $other) }}" class="block text-sm font-bold text-slate-900 dark:text-white hover:text-blue-600">
                                        {{ $other->title }}
                                    </a>
                                    <div class="text-xs text-slate-500">{{ $other->location }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection

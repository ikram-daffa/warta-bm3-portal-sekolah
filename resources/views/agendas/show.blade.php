@extends('layouts.app')

@section('title', $agenda->title.' — Agenda Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-8">
        <nav aria-label="Jejak agenda" class="text-xs text-ink-muted mb-4 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-accent hover:underline underline-offset-4">Beranda</a>
            <span>/</span>
            <a href="{{ route('agendas.index') }}" class="hover:text-accent hover:underline underline-offset-4">Kalender Agenda</a>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Event Main Sheet (8 cols) -->
            <div class="lg:col-span-8 space-y-6">
                <div class="pb-6 border-b-2 border-rule-strong space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="editorial-tag editorial-tag-vermilion">{{ $agenda->categoryLabel() }}</span>
                        <span class="editorial-tag editorial-tag-forest">{{ $agenda->timingLabel() }}</span>
                        <span class="editorial-tag">{{ $agenda->audienceLabel() }}</span>
                    </div>

                    <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-ink leading-tight">
                        {{ $agenda->title }}
                    </h1>
                </div>

                <!-- Event Metadata Table -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-5 rounded-[4px] border border-rule bg-surface text-sm">
                    <div class="space-y-1">
                        <div class="text-xs text-ink-muted">Mulai Pelaksanaan</div>
                        <div class="font-semibold text-ink tabular-nums-mono">
                            {{ $agenda->starts_at->translatedFormat('l, d F Y, H:i') }} WIB
                        </div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-xs text-ink-muted">Selesai Pelaksanaan</div>
                        <div class="font-semibold text-ink tabular-nums-mono">
                            {{ $agenda->ends_at->translatedFormat('l, d F Y, H:i') }} WIB
                        </div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-xs text-ink-muted">Lokasi Kegiatan</div>
                        <div class="font-semibold text-ink">{{ $agenda->location }}</div>
                    </div>
                    <div class="space-y-1">
                        <div class="text-xs text-ink-muted">Lingkup Peserta &amp; Penyelenggara</div>
                        <div class="font-semibold text-ink">{{ $agenda->department_scope }} — {{ $agenda->organizer }}</div>
                    </div>
                </div>

                <div class="space-y-3">
                    <h2 class="font-editorial text-xl font-bold text-ink">Uraian Kegiatan</h2>
                    <p class="text-base text-ink-secondary leading-relaxed whitespace-pre-line">{{ $agenda->description }}</p>
                </div>

                <!-- Export Calendar Action Bar -->
                <div class="p-5 rounded-[4px] border border-rule bg-surface flex flex-wrap items-center justify-between gap-4">
                    <div class="space-y-0.5">
                        <div class="text-sm font-bold text-ink">Simpan Pengingat Otomatis ke Perangkat</div>
                        <div class="text-xs text-ink-secondary">Tambahkan jadwal ini ke Google Calendar atau aplikasi kalender ponsel (.ics).</div>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <a href="{{ $agenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-press-primary text-xs">
                            Simpan ke Google Calendar
                        </a>
                        <a href="{{ route('agendas.ics', $agenda) }}" class="btn-press-outline text-xs">
                            Unduh Berkas .ics
                        </a>
                    </div>
                </div>

                <!-- Attendee RSVP Ledger -->
                <section class="pt-6 border-t border-rule space-y-4">
                    <h2 class="font-editorial text-xl font-bold text-ink">
                        Daftar Konfirmasi Kehadiran Warga Sekolah ({{ $agenda->rsvps_count }})
                    </h2>

                    @auth
                        <form method="POST" action="{{ route('agendas.rsvp', $agenda) }}" class="p-4 rounded-[4px] border border-rule bg-surface space-y-3">
                            @csrf
                            <div class="text-sm font-semibold text-ink">
                                Catat kehadiran atau pengingat kamu ({{ auth()->user()->name }})
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                <div class="sm:col-span-4">
                                    <label for="attendance-status" class="sr-only">Status kehadiran</label>
                                    <select id="attendance-status" name="attendance_status" class="editorial-input text-sm">
                                        <option value="going" @selected($userRsvp?->attendance_status === 'going')>Hadir / Mengikuti</option>
                                        <option value="interested" @selected($userRsvp?->attendance_status === 'interested')>Tandai Pengingat</option>
                                        @if ($userRsvp)
                                            <option value="cancel">Batalkan Konfirmasi</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="sm:col-span-5">
                                    <label for="rsvp-note" class="sr-only">Catatan singkat</label>
                                    <input
                                        id="rsvp-note"
                                        type="text"
                                        name="note"
                                        value="{{ old('note', $userRsvp?->note) }}"
                                        placeholder="Keterangan kelas/perwakilan (opsional)"
                                        class="editorial-input text-sm"
                                    >
                                </div>
                                <div class="sm:col-span-3">
                                    <button type="submit" class="btn-press-ink w-full text-xs py-2.5">
                                        Simpan Konfirmasi
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="p-4 rounded-[4px] border border-rule bg-surface flex flex-wrap items-center justify-between gap-3 text-sm text-ink-secondary">
                            <span>Masuk akun warga sekolah untuk mencatat konfirmasi kehadiran pada agenda ini.</span>
                            <a href="{{ route('login') }}" class="btn-press-outline text-xs">Masuk Akun</a>
                        </div>
                    @endauth

                    @if ($agenda->rsvps->isNotEmpty())
                        <div class="divide-y divide-rule border border-rule rounded-[4px] bg-surface">
                            @foreach ($agenda->rsvps as $rsvp)
                                <div class="px-4 py-3 flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <div>
                                        <strong class="text-ink">{{ $rsvp->user->name }}</strong>
                                        <span class="text-ink-muted">({{ $rsvp->user->unit ?? $rsvp->user->roleLabel() }})</span>
                                        @if ($rsvp->note)
                                            <span class="block text-ink-secondary mt-0.5">{{ $rsvp->note }}</span>
                                        @endif
                                    </div>
                                    <span class="editorial-tag {{ $rsvp->attendance_status === 'going' ? 'editorial-tag-forest' : '' }}">
                                        {{ $rsvp->attendance_status === 'going' ? 'Siap Hadir' : 'Pengingat' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            <!-- Right Rail: Live Countdown + Other Agendas -->
            <aside class="lg:col-span-4 space-y-5">
                <div
                    class="p-5 rounded-[4px] border border-rule-strong bg-surface space-y-3"
                    data-countdown-target="{{ $agenda->starts_at->toIso8601String() }}"
                >
                    <div class="text-xs font-semibold text-ink-muted">Hitung Mundur Menuju Acara</div>
                    <div class="grid grid-cols-4 gap-2 text-center py-2.5 px-2 rounded-[3px] bg-surface-muted border border-rule">
                        <div>
                            <span data-cd-days class="block tabular-nums-mono text-xl font-bold text-ink">00</span>
                            <span class="block text-xs text-ink-muted">Hari</span>
                        </div>
                        <div>
                            <span data-cd-hours class="block tabular-nums-mono text-xl font-bold text-ink">00</span>
                            <span class="block text-xs text-ink-muted">Jam</span>
                        </div>
                        <div>
                            <span data-cd-mins class="block tabular-nums-mono text-xl font-bold text-ink">00</span>
                            <span class="block text-xs text-ink-muted">Menit</span>
                        </div>
                        <div>
                            <span data-cd-secs class="block tabular-nums-mono text-xl font-bold text-accent">00</span>
                            <span class="block text-xs text-ink-muted">Detik</span>
                        </div>
                    </div>
                    <p data-cd-status class="text-xs text-ink-secondary">
                        Waktu lokal sekolah (WIB)
                    </p>
                </div>

                @if ($otherAgendas->isNotEmpty())
                    <div class="p-5 rounded-[4px] border border-rule bg-surface space-y-3">
                        <h2 class="font-editorial text-lg font-bold text-ink pb-2 border-b border-rule">
                            Agenda Terdekat Lainnya
                        </h2>
                        <div class="divide-y divide-rule">
                            @foreach ($otherAgendas as $other)
                                <div class="py-2.5 first:pt-0 last:pb-0 space-y-1">
                                    <div class="text-xs tabular-nums-mono text-accent font-semibold">
                                        {{ $other->starts_at->translatedFormat('d M Y, H:i') }} WIB
                                    </div>
                                    <a href="{{ route('agendas.show', $other) }}" class="block font-editorial text-sm font-bold text-ink hover:text-accent">
                                        {{ $other->title }}
                                    </a>
                                    <div class="text-xs text-ink-muted">{{ $other->location }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </section>
@endsection

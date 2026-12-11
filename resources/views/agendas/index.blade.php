@extends('layouts.app')

@section('title', 'Kalender Agenda Interaktif — Warta BM3')

@section('content')
    <section class="broadsheet-shell pt-8 pb-6 border-b-2 border-rule-strong">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 space-y-2">
                <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-ink">
                    Kalender Agenda &amp; Jadwal Kegiatan Sekolah
                </h1>
                <p class="text-base text-ink-secondary">
                    Klik tanggal pada kalender interaktif untuk memeriksa rincian kegiatan, lokasi ruang, hitung mundur waktu pelaksanaan, serta simpan pengingat langsung ke Google Calendar atau berkas iCalendar (.ics).
                </p>

                <!-- Filter Bar -->
                <form method="GET" action="{{ route('agendas.index') }}" class="pt-3 flex flex-wrap items-center gap-2">
                    <input type="hidden" name="bulan" value="{{ $activeMonth->format('Y-m') }}">
                    <select name="kategori" onchange="this.form.submit()" class="editorial-input w-auto py-1.5 text-sm">
                        <option value="">Semua Jenis Kegiatan</option>
                        <option value="akademik" @selected($selectedCategory === 'akademik')>Kalender Akademik</option>
                        <option value="lomba" @selected($selectedCategory === 'lomba')>Kompetisi &amp; Lomba</option>
                        <option value="osis" @selected($selectedCategory === 'osis')>Kegiatan OSIS &amp; Ekskul</option>
                        <option value="acara_sekolah" @selected($selectedCategory === 'acara_sekolah')>Acara Resmi Sekolah</option>
                        <option value="industri" @selected($selectedCategory === 'industri')>Kunjungan Industri &amp; PKL</option>
                    </select>

                    <select name="audiens" onchange="this.form.submit()" class="editorial-input w-auto py-1.5 text-sm">
                        <option value="all" @selected($selectedAudience === 'all')>Semua Sasaran Warga</option>
                        <option value="students" @selected($selectedAudience === 'students')>Siswa</option>
                        <option value="teachers" @selected($selectedAudience === 'teachers')>Guru &amp; Staf</option>
                        <option value="parents" @selected($selectedAudience === 'parents')>Orang Tua / Wali</option>
                    </select>

                    @if ($selectedCategory !== '' || $selectedAudience !== 'all')
                        <a href="{{ route('agendas.index', ['bulan' => $activeMonth->format('Y-m')]) }}" class="btn-press-outline text-xs py-1.5 px-3">
                            Reset Filter
                        </a>
                    @endif
                </form>
            </div>

            <!-- Featured Event Live Countdown Box -->
            <div class="lg:col-span-5">
                @if ($featuredCountdownAgenda)
                    <div
                        class="p-5 rounded-[4px] border border-rule-strong bg-surface space-y-3"
                        data-countdown-target="{{ $featuredCountdownAgenda->starts_at->toIso8601String() }}"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="editorial-tag editorial-tag-vermilion">Sorotan Hitung Mundur</span>
                            <span class="text-xs tabular-nums-mono text-ink-muted">
                                {{ $featuredCountdownAgenda->starts_at->translatedFormat('d F Y, H:i') }} WIB
                            </span>
                        </div>
                        <h2 class="font-editorial text-lg font-bold text-ink leading-snug">
                            <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="hover:text-accent">
                                {{ $featuredCountdownAgenda->title }}
                            </a>
                        </h2>
                        <div class="grid grid-cols-4 gap-2 text-center py-2 px-2 rounded-[3px] bg-surface-muted border border-rule">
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
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ $featuredCountdownAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-press-ink text-xs py-1.5 px-3">
                                Simpan ke Google Calendar
                            </a>
                            <a href="{{ route('agendas.ics', $featuredCountdownAgenda) }}" class="btn-press-outline text-xs py-1.5 px-3">
                                Unduh .ics
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Interactive Monthly Calendar + Day Detail Inspector -->
    <section class="broadsheet-shell pt-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            <!-- Monthly Grid (8 cols) -->
            <div class="lg:col-span-8 rounded-[4px] border border-rule bg-surface overflow-hidden">
                <div class="p-4 border-b border-rule flex flex-wrap items-center justify-between gap-3 bg-surface-muted/50">
                    <h2 class="font-editorial text-xl font-bold text-ink capitalize">
                        {{ $activeMonth->translatedFormat('F Y') }}
                    </h2>
                    <div class="flex items-center gap-2">
                        <a
                            href="{{ route('agendas.index', ['bulan' => $prevMonth, 'kategori' => $selectedCategory, 'audiens' => $selectedAudience]) }}"
                            class="btn-press-outline text-xs py-1.5 px-3"
                        >
                            Bulan Sebelumnya
                        </a>
                        <a
                            href="{{ route('agendas.index', ['bulan' => now()->format('Y-m'), 'kategori' => $selectedCategory, 'audiens' => $selectedAudience]) }}"
                            class="btn-press-outline text-xs py-1.5 px-3"
                        >
                            Hari Ini
                        </a>
                        <a
                            href="{{ route('agendas.index', ['bulan' => $nextMonth, 'kategori' => $selectedCategory, 'audiens' => $selectedAudience]) }}"
                            class="btn-press-outline text-xs py-1.5 px-3"
                        >
                            Bulan Berikutnya
                        </a>
                    </div>
                </div>

                <!-- Weekday Header -->
                <div class="grid grid-cols-7 border-b border-rule bg-surface-muted/30 text-center text-xs font-semibold text-ink-secondary">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                        <div class="py-2.5 border-r border-rule last:border-r-0">{{ $weekday }}</div>
                    @endforeach
                </div>

                <!-- Day Cells -->
                <div class="grid grid-cols-7">
                    @foreach ($calendarDays as $cell)
                        @php
                            $hasEvents = $cell['events']->isNotEmpty();
                            $formattedDate = \Carbon\CarbonImmutable::parse($cell['date'])->translatedFormat('l, d F Y');
                        @endphp
                        <button
                            type="button"
                            data-calendar-date="{{ $cell['date'] }}"
                            data-calendar-label="{{ $formattedDate }}"
                            class="min-h-24 sm:min-h-28 p-2 border-r border-b border-rule text-left flex flex-col justify-between transition-colors cursor-pointer hover:bg-surface-muted/60 {{ $cell['isCurrentMonth'] ? 'bg-surface' : 'bg-surface-muted/25 opacity-60' }} {{ $cell['isToday'] ? 'bg-accent-soft/40' : '' }}"
                        >
                            <div class="flex items-center justify-between w-full">
                                <span class="tabular-nums-mono text-xs font-bold {{ $cell['isToday'] ? 'px-1.5 py-0.5 rounded-[2px] bg-accent text-white' : 'text-ink' }}">
                                    {{ $cell['dayNumber'] }}
                                </span>
                                @if ($hasEvents)
                                    <span class="tabular-nums-mono text-xs font-semibold px-1.5 rounded-[2px] bg-forest-soft text-forest border border-forest/40">
                                        {{ $cell['events']->count() }}
                                    </span>
                                @endif
                            </div>

                            <div class="mt-1.5 space-y-1 w-full overflow-hidden">
                                @foreach ($cell['events']->take(2) as $ev)
                                    <div class="truncate text-xs font-medium px-1.5 py-0.5 rounded-[2px] {{ $ev->category === 'lomba' ? 'bg-accent-soft text-accent' : 'bg-surface-muted text-ink' }}">
                                        {{ $ev->title }}
                                    </div>
                                @endforeach
                                @if ($cell['events']->count() > 2)
                                    <div class="text-xs text-ink-muted pl-1">
                                        +{{ $cell['events']->count() - 2 }} agenda lain
                                    </div>
                                @endif
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Interactive Day Inspector Panel (4 cols) -->
            <aside id="calendar-day-inspector" class="lg:col-span-4 p-5 rounded-[4px] border border-rule-strong bg-surface space-y-3">
                <div class="pb-3 border-b border-rule">
                    <div class="text-xs text-ink-muted">Rincian Tanggal Terpilih</div>
                    <h2 data-inspector-date class="font-editorial text-xl font-bold text-ink mt-0.5">
                        @if ($featuredCountdownAgenda)
                            {{ $featuredCountdownAgenda->starts_at->translatedFormat('l, d F Y') }}
                        @else
                            {{ now()->translatedFormat('l, d F Y') }}
                        @endif
                    </h2>
                </div>

                <div data-inspector-list>
                    @if ($featuredCountdownAgenda)
                        <article class="py-2 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="editorial-tag editorial-tag-vermilion">{{ $featuredCountdownAgenda->categoryLabel() }}</span>
                                <span class="text-xs font-medium text-ink-muted">{{ $featuredCountdownAgenda->timingLabel() }}</span>
                            </div>
                            <h3 class="font-editorial text-lg font-bold leading-snug text-ink">
                                <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="hover:text-accent hover:underline underline-offset-4">
                                    {{ $featuredCountdownAgenda->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-ink-secondary">{{ $featuredCountdownAgenda->description }}</p>
                            <dl class="text-xs text-ink-muted space-y-1 pt-1">
                                <div><strong class="text-ink">Waktu:</strong> {{ $featuredCountdownAgenda->starts_at->translatedFormat('l, d F Y') }}, pukul {{ $featuredCountdownAgenda->starts_at->format('H:i') }} WIB</div>
                                <div><strong class="text-ink">Lokasi:</strong> {{ $featuredCountdownAgenda->location }}</div>
                                <div><strong class="text-ink">Sasaran:</strong> {{ $featuredCountdownAgenda->department_scope }}</div>
                            </dl>
                            <div class="flex flex-wrap gap-2 pt-2">
                                <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="btn-press-ink text-xs py-1.5 px-3">Detail &amp; Kehadiran</a>
                                <a href="{{ $featuredCountdownAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-press-outline text-xs py-1.5 px-3">Simpan ke Google Calendar</a>
                                <a href="{{ route('agendas.ics', $featuredCountdownAgenda) }}" class="btn-press-outline text-xs py-1.5 px-3">Unduh .ics</a>
                            </div>
                        </article>
                    @else
                        <p class="text-sm text-ink-muted py-4">
                            Klik salah satu tanggal pada kalender di samping untuk meninjau rincian acara sekolah.
                        </p>
                    @endif
                </div>
            </aside>
        </div>

        <script id="bm3-agenda-events-json" type="application/json">{!! json_encode($eventsPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    </section>

    <!-- Full Upcoming Agendas Ledger -->
    <section class="broadsheet-shell pt-12">
        <div class="pb-4 border-b-2 border-rule-strong flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="font-editorial text-2xl font-bold text-ink">Daftar Urut Agenda Mendatang</h2>
            <span class="text-xs text-ink-muted">Mendukung ekspor kalender ke Android, iOS, dan Google Calendar</span>
        </div>

        <div class="divide-y divide-rule border-b border-rule">
            @forelse ($upcomingAgendas as $item)
                <article class="py-5 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    <div class="md:col-span-2 flex md:block items-center gap-3">
                        <div class="inline-flex flex-col items-center justify-center px-3.5 py-2 rounded-[4px] border border-rule bg-surface text-center">
                            <span class="tabular-nums-mono text-2xl font-bold text-ink leading-none">{{ $item->starts_at->format('d') }}</span>
                            <span class="text-xs font-semibold text-accent mt-1">{{ $item->starts_at->translatedFormat('M Y') }}</span>
                        </div>
                    </div>

                    <div class="md:col-span-7 space-y-1.5 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="editorial-tag editorial-tag-forest">{{ $item->categoryLabel() }}</span>
                            <span class="editorial-tag">{{ $item->department_scope }}</span>
                            <span class="text-xs tabular-nums-mono text-ink-muted">
                                {{ $item->starts_at->format('H:i') }} - {{ $item->ends_at->format('H:i') }} WIB
                            </span>
                        </div>
                        <h3 class="font-editorial text-xl font-bold text-ink">
                            <a href="{{ route('agendas.show', $item) }}" class="hover:text-accent">
                                {{ $item->title }}
                            </a>
                        </h3>
                        <p class="text-xs text-ink-secondary">
                            Lokasi: <strong class="text-ink">{{ $item->location }}</strong> — Penyelenggara: {{ $item->organizer }} ({{ $item->rsvps_count }} konfirmasi hadir)
                        </p>
                    </div>

                    <div class="md:col-span-3 flex flex-wrap md:justify-end gap-2">
                        <a href="{{ route('agendas.show', $item) }}" class="btn-press-outline text-xs py-1.5 px-3">Rincian</a>
                        <a href="{{ $item->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="btn-press-ink text-xs py-1.5 px-3">Google Calendar</a>
                        <a href="{{ route('agendas.ics', $item) }}" class="btn-press-outline text-xs py-1.5 px-3">.ics</a>
                    </div>
                </article>
            @empty
                <p class="py-8 text-sm text-ink-muted">Belum ada agenda mendatang untuk kategori terpilih.</p>
            @endforelse
        </div>
    </section>
@endsection

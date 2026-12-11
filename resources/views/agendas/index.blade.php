@extends('layouts.app')

@section('title', 'Kalender Agenda Interaktif — Warta BM3')

@section('content')
    <section class="portal-container pt-8 space-y-8">
        <!-- Top Bento Header: Title/Filters + Uiverse Digital Countdown Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-7 p-6 sm:p-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs flex flex-col justify-between space-y-5">
                <div class="space-y-2">
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                        Kalender Agenda &amp; Kegiatan Sekolah
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed">
                        Klik tanggal pada kalender interaktif untuk melihat detail acara, hitung mundur pelaksanaan, konfirmasi kehadiran (RSVP), serta ekspor pengingat satu klik ke Google Calendar atau berkas iCalendar (.ics).
                    </p>
                </div>

                <form method="GET" action="{{ route('agendas.index') }}" class="pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center gap-2.5">
                    <input type="hidden" name="bulan" value="{{ $activeMonth->format('Y-m') }}">
                    <select name="kategori" onchange="this.form.submit()" class="fb-input w-auto py-2 text-xs font-semibold">
                        <option value="">Semua Jenis Kegiatan</option>
                        <option value="akademik" @selected($selectedCategory === 'akademik')>Kalender Akademik</option>
                        <option value="lomba" @selected($selectedCategory === 'lomba')>Kompetisi &amp; Lomba</option>
                        <option value="osis" @selected($selectedCategory === 'osis')>Kegiatan OSIS &amp; Ekskul</option>
                        <option value="acara_sekolah" @selected($selectedCategory === 'acara_sekolah')>Acara Resmi Sekolah</option>
                        <option value="industri" @selected($selectedCategory === 'industri')>Kunjungan Industri &amp; PKL</option>
                    </select>

                    <select name="audiens" onchange="this.form.submit()" class="fb-input w-auto py-2 text-xs font-semibold">
                        <option value="all" @selected($selectedAudience === 'all')>Semua Sasaran Warga</option>
                        <option value="students" @selected($selectedAudience === 'students')>Siswa</option>
                        <option value="teachers" @selected($selectedAudience === 'teachers')>Guru &amp; Staf</option>
                        <option value="parents" @selected($selectedAudience === 'parents')>Orang Tua / Wali</option>
                    </select>

                    @if ($selectedCategory !== '' || $selectedAudience !== 'all')
                        <a href="{{ route('agendas.index', ['bulan' => $activeMonth->format('Y-m')]) }}" class="uiv-btn-secondary text-xs py-2 px-3">
                            Reset Filter
                        </a>
                    @endif
                </form>
            </div>

            <!-- Featured Event Digital Countdown -->
            <div class="lg:col-span-5 flex">
                @if ($featuredCountdownAgenda)
                    <div
                        class="w-full p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs flex flex-col justify-between space-y-4"
                        data-countdown-target="{{ $featuredCountdownAgenda->starts_at->toIso8601String() }}"
                    >
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200">
                                Sorotan Hitung Mundur
                            </span>
                            <span class="text-xs font-semibold tabular-nums-mono text-slate-500 dark:text-slate-400">
                                {{ $featuredCountdownAgenda->starts_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>

                        <h2 class="text-lg font-bold text-slate-900 dark:text-white leading-snug">
                            <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                {{ $featuredCountdownAgenda->title }}
                            </a>
                        </h2>

                        <div class="grid grid-cols-4 gap-2.5">
                            <div class="uiv-digit-tile">
                                <span data-cd-days class="tabular-nums-mono text-2xl font-bold leading-none">00</span>
                                <span class="text-xs text-slate-400 mt-1">Hari</span>
                            </div>
                            <div class="uiv-digit-tile">
                                <span data-cd-hours class="tabular-nums-mono text-2xl font-bold leading-none">00</span>
                                <span class="text-xs text-slate-400 mt-1">Jam</span>
                            </div>
                            <div class="uiv-digit-tile">
                                <span data-cd-mins class="tabular-nums-mono text-2xl font-bold leading-none">00</span>
                                <span class="text-xs text-slate-400 mt-1">Menit</span>
                            </div>
                            <div class="uiv-digit-tile">
                                <span data-cd-secs class="tabular-nums-mono text-2xl font-bold text-blue-400 leading-none">00</span>
                                <span class="text-xs text-slate-400 mt-1">Detik</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <a href="{{ $featuredCountdownAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-primary text-xs py-2 px-3.5 grow justify-center">
                                Simpan ke Google Calendar
                            </a>
                            <a href="{{ route('agendas.ics', $featuredCountdownAgenda) }}" class="uiv-btn-secondary text-xs py-2 px-3.5">
                                Unduh .ics
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Interactive Monthly Calendar Card + Day Inspector Card -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Monthly Calendar (8 cols) -->
            <div class="lg:col-span-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white capitalize">
                        {{ $activeMonth->translatedFormat('F Y') }}
                    </h2>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('agendas.index', ['bulan' => $prevMonth, 'kategori' => $selectedCategory, 'audiens' => $selectedAudience]) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">
                            Sebelumnya
                        </a>
                        <a href="{{ route('agendas.index', ['bulan' => now()->format('Y-m'), 'kategori' => $selectedCategory, 'audiens' => $selectedAudience]) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">
                            Hari Ini
                        </a>
                        <a href="{{ route('agendas.index', ['bulan' => $nextMonth, 'kategori' => $selectedCategory, 'audiens' => $selectedAudience]) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">
                            Berikutnya
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-7 border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 text-center text-xs font-bold text-slate-600 dark:text-slate-300">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                        <div class="py-2.5 border-r border-slate-200/70 dark:border-slate-800 last:border-r-0">{{ $weekday }}</div>
                    @endforeach
                </div>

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
                            class="relative min-h-24 sm:min-h-28 p-2 border-r border-b border-slate-200/70 dark:border-slate-800 text-left flex flex-col justify-between transition-colors cursor-pointer hover:bg-blue-50/50 dark:hover:bg-slate-800/70 {{ $cell['isCurrentMonth'] ? 'bg-white dark:bg-gray-900' : 'bg-slate-50/70 dark:bg-slate-950/40 opacity-55' }} {{ $cell['isToday'] ? 'bg-blue-50/60 dark:bg-blue-950/30' : '' }}"
                        >
                            <div class="flex items-center justify-between w-full">
                                <span class="tabular-nums-mono text-xs font-bold {{ $cell['isToday'] ? 'px-2 py-0.5 rounded-full bg-blue-600 text-white' : 'text-slate-800 dark:text-slate-200' }}">
                                    {{ $cell['dayNumber'] }}
                                </span>
                                @if ($hasEvents)
                                    <span class="tabular-nums-mono text-xs font-bold px-1.5 rounded-md bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300">
                                        {{ $cell['events']->count() }}
                                    </span>
                                @endif
                            </div>

                            <div class="mt-1.5 space-y-1 w-full overflow-hidden">
                                @foreach ($cell['events']->take(2) as $ev)
                                    <div class="truncate text-xs font-semibold px-1.5 py-0.5 rounded-md {{ $ev->category === 'lomba' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' }}">
                                        {{ $ev->title }}
                                    </div>
                                @endforeach
                                @if ($cell['events']->count() > 2)
                                    <div class="text-xs text-slate-500 pl-1">+{{ $cell['events']->count() - 2 }} lainnya</div>
                                @endif
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Day Inspector Panel (4 cols) -->
            <aside id="calendar-day-inspector" class="lg:col-span-4 p-6 rounded-2xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-800 shadow-xs space-y-4">
                <div class="pb-3 border-b border-slate-200 dark:border-slate-800">
                    <h2 data-inspector-date class="text-lg font-bold text-slate-900 dark:text-white">
                        @if ($featuredCountdownAgenda)
                            {{ $featuredCountdownAgenda->starts_at->translatedFormat('l, d F Y') }}
                        @else
                            {{ now()->translatedFormat('l, d F Y') }}
                        @endif
                    </h2>
                </div>

                <div data-inspector-list class="space-y-3">
                    @if ($featuredCountdownAgenda)
                        <article class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200">
                                    {{ $featuredCountdownAgenda->categoryLabel() }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300">
                                    {{ $featuredCountdownAgenda->timingLabel() }}
                                </span>
                            </div>
                            <h3 class="text-base font-bold leading-snug text-slate-900 dark:text-white">
                                <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="hover:text-blue-600 dark:hover:text-blue-400">
                                    {{ $featuredCountdownAgenda->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-300">{{ $featuredCountdownAgenda->description }}</p>
                            <div class="text-xs text-slate-500 dark:text-slate-400 space-y-1 pt-2 border-t border-slate-200 dark:border-slate-700">
                                <div><strong class="text-slate-800 dark:text-slate-200">Waktu:</strong> {{ $featuredCountdownAgenda->starts_at->translatedFormat('l, d F Y') }}, pukul {{ $featuredCountdownAgenda->starts_at->format('H:i') }} WIB</div>
                                <div><strong class="text-slate-800 dark:text-slate-200">Lokasi:</strong> {{ $featuredCountdownAgenda->location }}</div>
                                <div><strong class="text-slate-800 dark:text-slate-200">Sasaran:</strong> {{ $featuredCountdownAgenda->department_scope }}</div>
                            </div>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="uiv-btn-primary text-xs py-1.5 px-3">Detail &amp; RSVP</a>
                                <a href="{{ $featuredCountdownAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-secondary text-xs py-1.5 px-3">Google Calendar</a>
                                <a href="{{ route('agendas.ics', $featuredCountdownAgenda) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Unduh .ics</a>
                            </div>
                        </article>
                    @else
                        <p class="text-sm text-slate-500 py-4">Pilih tanggal pada kalender untuk melihat rincian kegiatan.</p>
                    @endif
                </div>
            </aside>
        </div>

        <script id="bm3-agenda-events-json" type="application/json">{!! json_encode($eventsPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

        <!-- Upcoming Schedule Cards -->
        <div class="space-y-4 pt-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Daftar Urut Agenda Mendatang</h2>
                <span class="text-xs text-slate-500 dark:text-slate-400">Kompatibel dengan Google Calendar, Apple Calendar &amp; Outlook (.ics)</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($upcomingAgendas as $item)
                    <article class="uiv-card p-5 flex items-start gap-4">
                        <div class="w-14 shrink-0 rounded-xl bg-blue-50 dark:bg-blue-950/70 border border-blue-200/70 dark:border-blue-800 py-2 text-center">
                            <span class="block tabular-nums-mono text-xl font-bold text-blue-700 dark:text-blue-300 leading-none">{{ $item->starts_at->format('d') }}</span>
                            <span class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mt-1">{{ $item->starts_at->translatedFormat('M') }}</span>
                        </div>
                        <div class="min-w-0 grow space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300">
                                    {{ $item->categoryLabel() }}
                                </span>
                                <span class="text-xs tabular-nums-mono text-slate-500 dark:text-slate-400">
                                    {{ $item->starts_at->format('H:i') }} - {{ $item->ends_at->format('H:i') }} WIB
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                                <a href="{{ route('agendas.show', $item) }}" class="hover:text-blue-600 dark:hover:text-blue-400">{{ $item->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                {{ $item->location }} · {{ $item->rsvps_count }} konfirmasi hadir
                            </p>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <a href="{{ route('agendas.show', $item) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">Rincian</a>
                                <a href="{{ $item->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-primary text-xs py-1 px-3">Google Calendar</a>
                                <a href="{{ route('agendas.ics', $item) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">.ics</a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-slate-500">Belum ada agenda mendatang untuk kategori terpilih.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection

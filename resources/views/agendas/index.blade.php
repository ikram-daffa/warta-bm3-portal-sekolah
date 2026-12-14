@extends('layouts.app')

@section('title', 'Kalender Agenda Sekolah — Warta BM3')

@section('content')
    <section class="portal-container pt-5 sm:pt-7 space-y-6">
        <!-- Header & Nearest Agenda Countdown -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
            <div class="lg:col-span-7 uiv-card p-4 sm:p-6 flex flex-col justify-between space-y-4">
                <div class="space-y-1.5">
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-slate-900 dark:text-white">
                        Kalender Agenda &amp; Kegiatan Sekolah
                    </h1>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Ketuk tanggal pada kalender untuk melihat rincian acara, lokasi ruang, konfirmasi kehadiran (RSVP), serta simpan jadwal ke Google Calendar atau berkas iCalendar (.ics).
                    </p>
                </div>

                <form method="GET" action="{{ route('agendas.index') }}" class="pt-3 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2">
                    <input type="hidden" name="bulan" value="{{ $activeMonth->format('Y-m') }}">
                    <select name="kategori" onchange="this.form.submit()" class="fb-input sm:w-auto py-1.5 text-xs sm:text-sm font-semibold">
                        <option value="">Semua Kegiatan</option>
                        <option value="akademik" @selected($selectedCategory === 'akademik')>Akademik</option>
                        <option value="lomba" @selected($selectedCategory === 'lomba')>Kompetisi &amp; Lomba</option>
                        <option value="osis" @selected($selectedCategory === 'osis')>OSIS &amp; Ekskul</option>
                        <option value="acara_sekolah" @selected($selectedCategory === 'acara_sekolah')>Acara Sekolah</option>
                        <option value="industri" @selected($selectedCategory === 'industri')>Industri &amp; PKL</option>
                    </select>

                    <select name="audiens" onchange="this.form.submit()" class="fb-input sm:w-auto py-1.5 text-xs sm:text-sm font-semibold">
                        <option value="all" @selected($selectedAudience === 'all')>Semua Sasaran</option>
                        <option value="students" @selected($selectedAudience === 'students')>Siswa</option>
                        <option value="teachers" @selected($selectedAudience === 'teachers')>Guru &amp; Staf</option>
                        <option value="parents" @selected($selectedAudience === 'parents')>Wali Murid</option>
                    </select>

                    @if ($selectedCategory !== '' || $selectedAudience !== 'all')
                        <a href="{{ route('agendas.index', ['bulan' => $activeMonth->format('Y-m')]) }}" class="col-span-2 sm:col-span-1 uiv-btn-secondary text-xs py-1.5 px-3">
                            Atur Ulang
                        </a>
                    @endif
                </form>
            </div>

            <!-- Nearest Countdown Card -->
            <div class="lg:col-span-5 flex">
                @if ($featuredCountdownAgenda)
                    <div
                        class="w-full uiv-card p-4 sm:p-5 flex flex-col justify-between space-y-3.5"
                        data-countdown-target="{{ $featuredCountdownAgenda->starts_at->toIso8601String() }}"
                    >
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-bold text-blue-700 dark:text-blue-400">Hitung Mundur Kegiatan</span>
                            <span class="tabular-nums-clean text-slate-500 dark:text-slate-400">
                                {{ $featuredCountdownAgenda->starts_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>

                        <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-snug">
                            <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="hover:text-blue-700 dark:hover:text-blue-400">
                                {{ $featuredCountdownAgenda->title }}
                            </a>
                        </h2>

                        <div class="grid grid-cols-4 gap-2">
                            <div class="uiv-digit-tile">
                                <span data-cd-days class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                <span class="text-xs text-slate-600 dark:text-slate-400 mt-1">Hari</span>
                            </div>
                            <div class="uiv-digit-tile">
                                <span data-cd-hours class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                <span class="text-xs text-slate-600 dark:text-slate-400 mt-1">Jam</span>
                            </div>
                            <div class="uiv-digit-tile">
                                <span data-cd-mins class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                <span class="text-xs text-slate-600 dark:text-slate-400 mt-1">Menit</span>
                            </div>
                            <div class="uiv-digit-tile">
                                <span data-cd-secs class="tabular-nums-clean text-lg sm:text-xl font-bold text-blue-700 dark:text-blue-400 leading-none">00</span>
                                <span class="text-xs text-slate-600 dark:text-slate-400 mt-1">Detik</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:flex gap-2">
                            <a href="{{ $featuredCountdownAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-primary text-xs py-2 px-3 sm:grow">
                                Google Calendar
                            </a>
                            <a href="{{ route('agendas.ics', $featuredCountdownAgenda) }}" class="uiv-btn-secondary text-xs py-2 px-3">
                                Unduh .ics
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Mobile-Responsive Monthly Calendar + Day Inspector -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <div class="lg:col-span-8 uiv-card">
                <div class="p-3.5 sm:p-4 border-b border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white capitalize">
                        {{ $activeMonth->translatedFormat('F Y') }}
                    </h2>
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('agendas.index', ['bulan' => $prevMonth, 'kategori' => $selectedCategory, 'audiens' => $selectedAudience]) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">
                            &lsaquo; Lalu
                        </a>
                        <a href="{{ route('agendas.index', ['bulan' => now()->format('Y-m'), 'kategori' => $selectedCategory, 'audiens' => $selectedAudience]) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">
                            Bulan Ini
                        </a>
                        <a href="{{ route('agendas.index', ['bulan' => $nextMonth, 'kategori' => $selectedCategory, 'audiens' => $selectedAudience]) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">
                            Depan &rsaquo;
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-7 border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/50 text-center text-xs font-bold text-slate-600 dark:text-slate-300">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                        <div class="py-2 border-r border-slate-200/70 dark:border-slate-800 last:border-r-0">{{ $weekday }}</div>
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
                            class="relative min-h-13 sm:min-h-24 p-1.5 sm:p-2 border-r border-b border-slate-200/70 dark:border-slate-800 text-left flex flex-col justify-between transition-colors cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800/70 {{ $cell['isCurrentMonth'] ? 'bg-white dark:bg-gray-900' : 'bg-slate-50/70 dark:bg-slate-950/40 opacity-50' }}"
                        >
                            <div class="flex items-center justify-between w-full">
                                <span class="tabular-nums-clean text-xs font-bold {{ $cell['isToday'] ? 'w-6 h-6 inline-flex items-center justify-center rounded-full bg-blue-700 text-white' : 'text-slate-800 dark:text-slate-200' }}">
                                    {{ $cell['dayNumber'] }}
                                </span>
                                @if ($hasEvents)
                                    <span class="hidden sm:inline-block tabular-nums-clean text-xs font-bold px-1.5 rounded bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-300">
                                        {{ $cell['events']->count() }}
                                    </span>
                                @endif
                            </div>

                            <!-- Mobile: clean indicator dots; Desktop: readable title chips -->
                            @if ($hasEvents)
                                <div class="sm:hidden flex items-center justify-center gap-1 pt-1 w-full">
                                    @foreach ($cell['events']->take(3) as $ev)
                                        <span class="w-1.5 h-1.5 rounded-full {{ $ev->category === 'lomba' ? 'bg-blue-600' : 'bg-emerald-600' }}"></span>
                                    @endforeach
                                </div>

                                <div class="hidden sm:block mt-1 space-y-1 w-full overflow-hidden">
                                    @foreach ($cell['events']->take(2) as $ev)
                                        <div class="truncate text-xs font-semibold px-1.5 py-0.5 rounded {{ $ev->category === 'lomba' ? 'bg-blue-50 text-blue-800 dark:bg-blue-950 dark:text-blue-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' }}">
                                            {{ $ev->title }}
                                        </div>
                                    @endforeach
                                    @if ($cell['events']->count() > 2)
                                        <div class="text-xs text-slate-500 pl-1">+{{ $cell['events']->count() - 2 }} lagi</div>
                                    @endif
                                </div>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Selected Date Detail Card -->
            <aside id="calendar-day-inspector" class="lg:col-span-4 uiv-card p-4 sm:p-5 space-y-3.5">
                <div class="pb-2.5 border-b border-slate-200 dark:border-slate-800">
                    <h2 data-inspector-date class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">
                        @if ($featuredCountdownAgenda)
                            {{ $featuredCountdownAgenda->starts_at->translatedFormat('l, d F Y') }}
                        @else
                            {{ now()->translatedFormat('l, d F Y') }}
                        @endif
                    </h2>
                </div>

                <div data-inspector-list class="space-y-3">
                    @if ($featuredCountdownAgenda)
                        <article class="p-4 rounded-lg bg-slate-50 dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-blue-700 dark:text-blue-400">{{ $featuredCountdownAgenda->categoryLabel() }}</span>
                                <span class="text-slate-500 dark:text-slate-400">{{ $featuredCountdownAgenda->timingLabel() }}</span>
                            </div>
                            <h3 class="text-base font-bold leading-snug text-slate-900 dark:text-white">
                                <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="hover:text-blue-700 dark:hover:text-blue-400">
                                    {{ $featuredCountdownAgenda->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-slate-600 dark:text-slate-300">{{ $featuredCountdownAgenda->description }}</p>
                            <div class="text-xs text-slate-600 dark:text-slate-400 space-y-1 pt-2 border-t border-slate-200 dark:border-slate-700">
                                <div><strong class="text-slate-800 dark:text-slate-200">Waktu:</strong> {{ $featuredCountdownAgenda->starts_at->translatedFormat('l, d F Y') }}, pukul {{ $featuredCountdownAgenda->starts_at->format('H:i') }} WIB</div>
                                <div><strong class="text-slate-800 dark:text-slate-200">Lokasi:</strong> {{ $featuredCountdownAgenda->location }}</div>
                                <div><strong class="text-slate-800 dark:text-slate-200">Peserta:</strong> {{ $featuredCountdownAgenda->department_scope }}</div>
                            </div>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="uiv-btn-primary text-xs py-1.5 px-3">Detail &amp; Kehadiran</a>
                                <a href="{{ $featuredCountdownAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-secondary text-xs py-1.5 px-3">Google Calendar</a>
                                <a href="{{ route('agendas.ics', $featuredCountdownAgenda) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Unduh .ics</a>
                            </div>
                        </article>
                    @else
                        <p class="text-sm text-slate-500 py-3">Ketuk tanggal pada kalender untuk melihat rincian kegiatan.</p>
                    @endif
                </div>
            </aside>
        </div>

        <script id="bm3-agenda-events-json" type="application/json">{!! json_encode($eventsPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

        <!-- Chronological Upcoming Agendas -->
        <div class="space-y-3.5 pt-2">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">Daftar Urut Agenda Mendatang</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($upcomingAgendas as $item)
                    <article class="uiv-card p-4 flex items-start gap-3.5">
                        <div class="w-12 shrink-0 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 py-1.5 text-center">
                            <span class="block tabular-nums-clean text-lg font-bold text-slate-900 dark:text-white leading-none">{{ $item->starts_at->format('d') }}</span>
                            <span class="block text-xs font-semibold text-slate-500 dark:text-slate-400 mt-0.5">{{ $item->starts_at->translatedFormat('M') }}</span>
                        </div>
                        <div class="min-w-0 grow space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-bold text-emerald-700 dark:text-emerald-400">{{ $item->categoryLabel() }}</span>
                                <span class="tabular-nums-clean text-slate-500 dark:text-slate-400">
                                    {{ $item->starts_at->format('H:i') }} - {{ $item->ends_at->format('H:i') }} WIB
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                                <a href="{{ route('agendas.show', $item) }}" class="hover:text-blue-700 dark:hover:text-blue-400">{{ $item->title }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                {{ $item->location }} ({{ $item->rsvps_count }} konfirmasi hadir)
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

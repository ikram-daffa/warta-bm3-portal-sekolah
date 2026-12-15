@extends('layouts.app')

@section('title', 'Agenda Sekolah — Warta BM3')

@section('content')
    <section class="portal-container pt-6 sm:pt-9 space-y-8">
        <!-- Open Header & Nearest Countdown -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-2.5">
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-[-0.025em] text-zinc-950 dark:text-white">
                    Kalender Agenda Sekolah
                </h1>
                <p class="text-sm sm:text-base text-zinc-600 dark:text-zinc-400 leading-relaxed max-w-xl">
                    Pilih tanggal pada kalender untuk memeriksa rincian kegiatan, lokasi ruang, konfirmasi kehadiran, serta ekspor ke Google Calendar atau berkas iCalendar (.ics).
                </p>
            </div>

            <!-- Nearest Countdown Surface -->
            <div class="lg:col-span-5">
                @if ($featuredCountdownAgenda)
                    <div
                        class="uiv-surface p-5 space-y-3.5"
                        data-countdown-target="{{ $featuredCountdownAgenda->starts_at->toIso8601String() }}"
                    >
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="font-semibold text-teal-700 dark:text-teal-400">Hitung Mundur Kegiatan</span>
                            <span class="tabular-nums-clean text-zinc-500 dark:text-zinc-400">
                                {{ $featuredCountdownAgenda->starts_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>

                        <h2 class="text-base sm:text-lg font-bold text-zinc-950 dark:text-white leading-snug">
                            <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="hover:text-teal-700 dark:hover:text-teal-300 transition-colors">
                                {{ $featuredCountdownAgenda->title }}
                            </a>
                        </h2>

                        <div class="grid grid-cols-4 gap-2">
                            <div class="uiv-digit-tile">
                                <span data-cd-days class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                <span class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Hari</span>
                            </div>
                            <div class="uiv-digit-tile">
                                <span data-cd-hours class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                <span class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Jam</span>
                            </div>
                            <div class="uiv-digit-tile">
                                <span data-cd-mins class="tabular-nums-clean text-lg sm:text-xl font-bold leading-none">00</span>
                                <span class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Menit</span>
                            </div>
                            <div class="uiv-digit-tile">
                                <span data-cd-secs class="tabular-nums-clean text-lg sm:text-xl font-bold text-teal-700 dark:text-teal-400 leading-none">00</span>
                                <span class="text-xs text-zinc-600 dark:text-zinc-400 mt-1">Detik</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:flex gap-2">
                            <a href="{{ $featuredCountdownAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-primary text-xs py-2 px-3 sm:grow">
                                Google Calendar
                            </a>
                            <a href="{{ route('agendas.ics', $featuredCountdownAgenda) }}" class="uiv-btn-secondary text-xs py-2 px-3 bg-white dark:bg-zinc-950">
                                Unduh .ics
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Full-Width Category Underline Tabs (never clips on desktop, swipeable on mobile) -->
        <div class="scroll-strip -mx-4 px-4 md:mx-0 md:px-0 border-b border-zinc-200 dark:border-zinc-800">
            @foreach ([
                '' => 'Semua Kegiatan',
                'akademik' => 'Akademik',
                'lomba' => 'Kompetisi & Lomba',
                'osis' => 'OSIS & Ekskul',
                'acara_sekolah' => 'Acara Sekolah',
                'industri' => 'Industri & PKL',
            ] as $catKey => $catLabel)
                <a
                    href="{{ route('agendas.index', array_filter(['bulan' => $activeMonth->format('Y-m'), 'kategori' => $catKey !== '' ? $catKey : null])) }}"
                    class="editorial-tab {{ $selectedCategory === $catKey ? 'is-active' : '' }}"
                >
                    {{ $catLabel }}
                </a>
            @endforeach
        </div>

        <!-- Monthly Calendar Grid + Day Inspector -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 uiv-card">
                <div class="p-3.5 sm:p-4 border-b border-zinc-200 dark:border-zinc-800 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base sm:text-lg font-bold text-zinc-950 dark:text-white capitalize">
                        {{ $activeMonth->translatedFormat('F Y') }}
                    </h2>
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('agendas.index', array_filter(['bulan' => $prevMonth, 'kategori' => $selectedCategory ?: null])) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">
                            &lsaquo; Lalu
                        </a>
                        <a href="{{ route('agendas.index', array_filter(['bulan' => now()->format('Y-m'), 'kategori' => $selectedCategory ?: null])) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">
                            Bulan Ini
                        </a>
                        <a href="{{ route('agendas.index', array_filter(['bulan' => $nextMonth, 'kategori' => $selectedCategory ?: null])) }}" class="uiv-btn-secondary text-xs py-1 px-2.5">
                            Depan &rsaquo;
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-7 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/60 text-center text-xs font-bold text-zinc-600 dark:text-zinc-300">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)
                        <div class="py-2 border-r border-zinc-200/70 dark:border-zinc-800 last:border-r-0">{{ $weekday }}</div>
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
                            class="relative min-h-13 sm:min-h-24 p-1.5 sm:p-2 border-r border-b border-zinc-200/70 dark:border-zinc-800 text-left flex flex-col justify-between transition-colors cursor-pointer hover:bg-zinc-50 dark:hover:bg-zinc-900/70 {{ $cell['isCurrentMonth'] ? 'bg-white dark:bg-zinc-950' : 'bg-zinc-50/70 dark:bg-zinc-900/30 opacity-45' }}"
                        >
                            <div class="flex items-center justify-between w-full">
                                <span class="tabular-nums-clean text-xs font-bold {{ $cell['isToday'] ? 'w-6 h-6 inline-flex items-center justify-center rounded-full bg-zinc-950 text-white dark:bg-white dark:text-zinc-950' : 'text-zinc-800 dark:text-zinc-200' }}">
                                    {{ $cell['dayNumber'] }}
                                </span>
                                @if ($hasEvents)
                                    <span class="hidden sm:inline-block tabular-nums-clean text-xs font-bold px-1.5 rounded bg-teal-50 text-teal-800 dark:bg-teal-950 dark:text-teal-300">
                                        {{ $cell['events']->count() }}
                                    </span>
                                @endif
                            </div>

                            @if ($hasEvents)
                                <div class="sm:hidden flex items-center justify-center gap-1 pt-1 w-full">
                                    @foreach ($cell['events']->take(3) as $ev)
                                        <span class="w-1.5 h-1.5 rounded-full bg-teal-600 dark:bg-teal-400"></span>
                                    @endforeach
                                </div>

                                <div class="hidden sm:block mt-1 space-y-1 w-full overflow-hidden">
                                    @foreach ($cell['events']->take(2) as $ev)
                                        <div class="truncate text-xs font-semibold px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-800 dark:bg-zinc-900 dark:text-zinc-200">
                                            {{ $ev->title }}
                                        </div>
                                    @endforeach
                                    @if ($cell['events']->count() > 2)
                                        <div class="text-xs text-zinc-500 pl-1">+{{ $cell['events']->count() - 2 }} lagi</div>
                                    @endif
                                </div>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Selected Date Inspector -->
            <aside id="calendar-day-inspector" class="lg:col-span-4 uiv-surface p-5 space-y-3.5">
                <div class="pb-2.5 border-b border-zinc-200 dark:border-zinc-800">
                    <h2 data-inspector-date class="text-base sm:text-lg font-bold text-zinc-950 dark:text-white">
                        @if ($featuredCountdownAgenda)
                            {{ $featuredCountdownAgenda->starts_at->translatedFormat('l, d F Y') }}
                        @else
                            {{ now()->translatedFormat('l, d F Y') }}
                        @endif
                    </h2>
                </div>

                <div data-inspector-list class="space-y-3">
                    @if ($featuredCountdownAgenda)
                        <article class="p-4 rounded-lg bg-white dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-teal-700 dark:text-teal-400">{{ $featuredCountdownAgenda->categoryLabel() }}</span>
                                <span class="text-zinc-500 dark:text-zinc-400">{{ $featuredCountdownAgenda->timingLabel() }}</span>
                            </div>
                            <h3 class="text-base font-bold leading-snug text-zinc-950 dark:text-white">
                                <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="hover:text-teal-700 dark:hover:text-teal-300 transition-colors">
                                    {{ $featuredCountdownAgenda->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ $featuredCountdownAgenda->description }}</p>
                            <div class="text-xs text-zinc-600 dark:text-zinc-400 space-y-1 pt-2 border-t border-zinc-200 dark:border-zinc-800">
                                <div><strong class="text-zinc-900 dark:text-zinc-200">Waktu:</strong> {{ $featuredCountdownAgenda->starts_at->translatedFormat('l, d F Y') }}, pukul {{ $featuredCountdownAgenda->starts_at->format('H:i') }} WIB</div>
                                <div><strong class="text-zinc-900 dark:text-zinc-200">Lokasi:</strong> {{ $featuredCountdownAgenda->location }}</div>
                                <div><strong class="text-zinc-900 dark:text-zinc-200">Lingkup:</strong> {{ $featuredCountdownAgenda->department_scope }}</div>
                            </div>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <a href="{{ route('agendas.show', $featuredCountdownAgenda) }}" class="uiv-btn-primary text-xs py-1.5 px-3">Detail &amp; Kehadiran</a>
                                <a href="{{ $featuredCountdownAgenda->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-secondary text-xs py-1.5 px-3">Google Calendar</a>
                                <a href="{{ route('agendas.ics', $featuredCountdownAgenda) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Unduh .ics</a>
                            </div>
                        </article>
                    @else
                        <p class="text-sm text-zinc-500 py-3">Pilih tanggal pada kalender untuk melihat rincian kegiatan.</p>
                    @endif
                </div>
            </aside>
        </div>

        <script id="bm3-agenda-events-json" type="application/json">{!! json_encode($eventsPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

        <!-- Clean Hairline Chronological Upcoming Agendas -->
        <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800 space-y-4">
            <h2 class="text-lg sm:text-xl font-bold text-zinc-950 dark:text-white">Daftar Agenda Mendatang</h2>

            <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @forelse ($upcomingAgendas as $item)
                    <article class="py-4 first:pt-0 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4 min-w-0">
                            <div class="w-12 shrink-0 rounded-lg bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 py-1.5 text-center">
                                <span class="block tabular-nums-clean text-lg font-bold text-zinc-950 dark:text-white leading-none">{{ $item->starts_at->format('d') }}</span>
                                <span class="block text-xs font-semibold text-zinc-500 dark:text-zinc-400 mt-0.5">{{ $item->starts_at->translatedFormat('M') }}</span>
                            </div>
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="font-semibold text-teal-700 dark:text-teal-400">{{ $item->categoryLabel() }}</span>
                                    <span class="tabular-nums-clean text-zinc-500 dark:text-zinc-400">
                                        {{ $item->starts_at->format('H:i') }} – {{ $item->ends_at->format('H:i') }} WIB
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-zinc-950 dark:text-white leading-snug">
                                    <a href="{{ route('agendas.show', $item) }}" class="hover:text-teal-700 dark:hover:text-teal-300 transition-colors">{{ $item->title }}</a>
                                </h3>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400">
                                    {{ $item->location }} ({{ $item->rsvps_count }} konfirmasi hadir)
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0 sm:pl-4">
                            <a href="{{ route('agendas.show', $item) }}" class="uiv-btn-secondary text-xs py-1.5 px-3">Detail</a>
                            <a href="{{ $item->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer" class="uiv-btn-primary text-xs py-1.5 px-3">Google Calendar</a>
                            <a href="{{ route('agendas.ics', $item) }}" class="uiv-btn-secondary text-xs py-1.5 px-2.5">.ics</a>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-zinc-500 py-4">Belum ada agenda mendatang untuk kategori terpilih.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection

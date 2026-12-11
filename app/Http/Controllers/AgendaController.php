<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\AgendaRsvp;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        $monthParam = $request->string('bulan')->trim()->toString();
        $selectedCategory = $request->string('kategori')->trim()->toString();
        $selectedAudience = $request->string('audiens', 'all')->trim()->toString();

        $activeMonth = preg_match('/^\d{4}-\d{2}$/', $monthParam) === 1
            ? CarbonImmutable::createFromFormat('Y-m-d', "{$monthParam}-01")->startOfMonth()
            : CarbonImmutable::now()->startOfMonth();

        $gridStart = $activeMonth->startOfWeek(CarbonImmutable::MONDAY);
        $gridEnd = $activeMonth->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);

        $calendarAgendas = Agenda::query()
            ->published()
            ->when($selectedCategory !== '', fn (Builder $query): Builder => $query->where('category', $selectedCategory))
            ->when($selectedAudience !== '' && $selectedAudience !== 'all', function (Builder $query) use ($selectedAudience): void {
                $query->whereIn('target_audience', ['all', $selectedAudience]);
            })
            ->where(function (Builder $query) use ($gridStart, $gridEnd): void {
                $query
                    ->whereBetween('starts_at', [$gridStart->startOfDay(), $gridEnd->endOfDay()])
                    ->orWhereBetween('ends_at', [$gridStart->startOfDay(), $gridEnd->endOfDay()]);
            })
            ->withCount('rsvps')
            ->orderBy('starts_at')
            ->get();

        $upcomingAgendas = Agenda::query()
            ->published()
            ->when($selectedCategory !== '', fn (Builder $query): Builder => $query->where('category', $selectedCategory))
            ->when($selectedAudience !== '' && $selectedAudience !== 'all', function (Builder $query) use ($selectedAudience): void {
                $query->whereIn('target_audience', ['all', $selectedAudience]);
            })
            ->upcoming()
            ->withCount('rsvps')
            ->limit(10)
            ->get();

        $featuredCountdownAgenda = $upcomingAgendas->firstWhere('is_featured', true) ?? $upcomingAgendas->first();

        $calendarDays = [];
        $cursor = $gridStart;
        while ($cursor->lte($gridEnd)) {
            $dayDate = $cursor->toDateString();
            $dayEvents = $calendarAgendas->filter(function (Agenda $agenda) use ($cursor): bool {
                return $cursor->between(
                    $agenda->starts_at->copy()->startOfDay(),
                    $agenda->ends_at->copy()->endOfDay()
                );
            })->values();

            $calendarDays[] = [
                'date' => $dayDate,
                'dayNumber' => $cursor->day,
                'isCurrentMonth' => $cursor->month === $activeMonth->month,
                'isToday' => $cursor->isToday(),
                'events' => $dayEvents,
            ];

            $cursor = $cursor->addDay();
        }

        $eventsPayload = $calendarAgendas->concat($upcomingAgendas)
            ->unique('id')
            ->values()
            ->map(fn (Agenda $agenda): array => [
                'id' => $agenda->id,
                'slug' => $agenda->slug,
                'title' => $agenda->title,
                'category' => $agenda->categoryLabel(),
                'audience' => $agenda->audienceLabel(),
                'scope' => $agenda->department_scope,
                'location' => $agenda->location,
                'organizer' => $agenda->organizer,
                'description' => $agenda->description,
                'starts_at_iso' => $agenda->starts_at->toIso8601String(),
                'starts_label' => $agenda->starts_at->translatedFormat('l, d F Y').', pukul '.$agenda->starts_at->format('H:i').' WIB',
                'ends_label' => $agenda->ends_at->translatedFormat('d F Y').', pukul '.$agenda->ends_at->format('H:i').' WIB',
                'date_key' => $agenda->starts_at->toDateString(),
                'timing_state' => $agenda->timingState(),
                'timing_label' => $agenda->timingLabel(),
                'rsvps_count' => $agenda->rsvps_count ?? 0,
                'detail_url' => route('agendas.show', $agenda),
                'ics_url' => route('agendas.ics', $agenda),
                'gcal_url' => $agenda->googleCalendarUrl(),
            ]);

        return view('agendas.index', [
            'activeMonth' => $activeMonth,
            'prevMonth' => $activeMonth->subMonth()->format('Y-m'),
            'nextMonth' => $activeMonth->addMonth()->format('Y-m'),
            'calendarDays' => $calendarDays,
            'upcomingAgendas' => $upcomingAgendas,
            'featuredCountdownAgenda' => $featuredCountdownAgenda,
            'eventsPayload' => $eventsPayload,
            'selectedCategory' => $selectedCategory,
            'selectedAudience' => $selectedAudience ?: 'all',
        ]);
    }

    public function show(Request $request, Agenda $agenda): View
    {
        abort_if(
            $agenda->status !== Agenda::STATUS_PUBLISHED && ! ($request->user()?->canAccessEditorialDesk() ?? false),
            404
        );

        $agenda->load(['creator', 'rsvps.user'])->loadCount('rsvps');

        $userRsvp = $request->user() !== null
            ? $agenda->rsvps->firstWhere('user_id', $request->user()->id)
            : null;

        $otherAgendas = Agenda::query()
            ->published()
            ->upcoming()
            ->where('id', '!=', $agenda->id)
            ->limit(3)
            ->get();

        return view('agendas.show', [
            'agenda' => $agenda,
            'userRsvp' => $userRsvp,
            'otherAgendas' => $otherAgendas,
        ]);
    }

    public function downloadIcs(Agenda $agenda): Response
    {
        abort_if($agenda->status !== Agenda::STATUS_PUBLISHED, 404);

        $filename = "agenda-bm3-{$agenda->slug}.ics";

        return response($agenda->toIcsContent(), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function rsvp(Request $request, Agenda $agenda): RedirectResponse
    {
        abort_if($agenda->status !== Agenda::STATUS_PUBLISHED, 404);

        $validated = $request->validate([
            'attendance_status' => ['required', Rule::in(['going', 'interested', 'cancel'])],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        if ($validated['attendance_status'] === 'cancel') {
            AgendaRsvp::query()
                ->where('agenda_id', $agenda->id)
                ->where('user_id', $request->user()->id)
                ->delete();

            return back()->with('status', 'Konfirmasi kehadiran pada agenda telah dibatalkan.');
        }

        AgendaRsvp::query()->updateOrCreate(
            [
                'agenda_id' => $agenda->id,
                'user_id' => $request->user()->id,
            ],
            [
                'attendance_status' => $validated['attendance_status'],
                'note' => $validated['note'] ?? null,
            ]
        );

        return back()->with('status', 'Konfirmasi kehadiran kamu pada agenda sekolah berhasil tercatat.');
    }
}

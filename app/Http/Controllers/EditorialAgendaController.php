<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAgendaRequest;
use App\Models\Agenda;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EditorialAgendaController extends Controller
{
    public function create(): View
    {
        Gate::authorize('create', Agenda::class);

        return view('dashboard.agendas.form', [
            'agenda' => new Agenda([
                'category' => 'akademik',
                'target_audience' => 'all',
                'department_scope' => 'Semua Jurusan',
                'starts_at' => now()->addDays(2)->setTime(8, 30),
                'ends_at' => now()->addDays(2)->setTime(11, 30),
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(StoreAgendaRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $status = $user->canPublishDirectly() ? Agenda::STATUS_PUBLISHED : Agenda::STATUS_PENDING;

        Agenda::query()->create([
            'creator_id' => $user->id,
            'title' => trim($validated['title']),
            'slug' => Agenda::generateUniqueSlug($validated['title']),
            'category' => $validated['category'],
            'target_audience' => $validated['target_audience'] ?? 'all',
            'department_scope' => trim($validated['department_scope']),
            'description' => trim($validated['description']),
            'location' => trim($validated['location']),
            'organizer' => trim($validated['organizer']),
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_all_day' => $request->boolean('is_all_day'),
            'is_featured' => $user->isAdmin() && $request->boolean('is_featured'),
            'status' => $status,
            'registration_link' => $validated['registration_link'] ?? null,
        ]);

        $message = $status === Agenda::STATUS_PUBLISHED
            ? 'Jadwal agenda baru telah tayang di Kalender Sekolah.'
            : 'Usulan agenda kegiatan berhasil diajukan dan menunggu konfirmasi Pembina.';

        return redirect()->route('dashboard.index')->with('status', $message);
    }

    public function edit(Agenda $agenda): View
    {
        Gate::authorize('update', $agenda);

        return view('dashboard.agendas.form', [
            'agenda' => $agenda,
            'isEdit' => true,
        ]);
    }

    public function update(StoreAgendaRequest $request, Agenda $agenda): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $agenda->update([
            'title' => trim($validated['title']),
            'category' => $validated['category'],
            'target_audience' => $validated['target_audience'] ?? $agenda->target_audience ?? 'all',
            'department_scope' => trim($validated['department_scope']),
            'description' => trim($validated['description']),
            'location' => trim($validated['location']),
            'organizer' => trim($validated['organizer']),
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_all_day' => $request->boolean('is_all_day'),
            'is_featured' => $user->isAdmin() ? $request->boolean('is_featured') : $agenda->is_featured,
            'registration_link' => $validated['registration_link'] ?? null,
        ]);

        return redirect()->route('dashboard.index')
            ->with('status', 'Rincian agenda sekolah berhasil diperbarui.');
    }

    public function approve(Request $request, Agenda $agenda): RedirectResponse
    {
        Gate::authorize('approve', $agenda);

        $agenda->update([
            'status' => Agenda::STATUS_PUBLISHED,
        ]);

        return redirect()->route('dashboard.index')
            ->with('status', "Agenda \"{$agenda->title}\" telah disetujui dan tayang di kalender.");
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        Gate::authorize('delete', $agenda);

        $agenda->delete();

        return redirect()->route('dashboard.index')
            ->with('status', 'Agenda kegiatan telah dihapus.');
    }
}

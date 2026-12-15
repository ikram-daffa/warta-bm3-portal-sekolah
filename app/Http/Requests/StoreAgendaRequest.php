<?php

namespace App\Http\Requests;

use App\Models\Agenda;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAgendaRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Agenda|null $agenda */
        $agenda = $this->route('agenda');

        if ($agenda !== null) {
            return $this->user()?->can('update', $agenda) ?? false;
        }

        return $this->user()?->can('create', Agenda::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:6', 'max:180'],
            'category' => ['required', Rule::in(['akademik', 'lomba', 'osis', 'industri', 'acara_sekolah'])],
            'target_audience' => ['nullable', Rule::in(['all', 'students', 'teachers', 'parents'])],
            'department_scope' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:15', 'max:2000'],
            'location' => ['required', 'string', 'max:160'],
            'organizer' => ['required', 'string', 'max:120'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'is_all_day' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'registration_link' => ['nullable', 'url', 'max:255'],
        ];
    }
}

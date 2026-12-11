<?php

namespace Database\Factories;

use App\Models\Agenda;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Agenda>
 */
class AgendaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = rtrim(fake()->sentence(5), '.');
        $start = now()->addDays(fake()->numberBetween(1, 20))->setTime(8, 30);

        return [
            'creator_id' => User::factory()->admin(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'category' => fake()->randomElement(['akademik', 'lomba', 'osis', 'industri', 'acara_sekolah']),
            'target_audience' => 'all',
            'department_scope' => 'Semua Jurusan',
            'description' => fake()->paragraph(3),
            'location' => 'Aula Utama SMK Bina Mandiri Multimedia',
            'organizer' => 'Panitia Kegiatan BM3',
            'starts_at' => $start,
            'ends_at' => $start->copy()->addHours(3),
            'is_all_day' => false,
            'is_featured' => false,
            'status' => Agenda::STATUS_PUBLISHED,
            'registration_link' => null,
        ];
    }
}

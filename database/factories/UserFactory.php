<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'role' => User::ROLE_STUDENT,
            'unit' => fake()->randomElement(['XI PPLG 1', 'XI PPLG 2', 'XII PPLG 1', 'XI DKV 2', 'XII TJKT 1']),
            'bio' => 'Warga SMK Bina Mandiri Multimedia.',
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_ADMIN,
            'unit' => 'Pembina Redaksi & Humas BM3',
        ]);
    }

    public function editor(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_EDITOR,
            'unit' => 'Divisi Jurnalistik OSIS BM3',
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }
}

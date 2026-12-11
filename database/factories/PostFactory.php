<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(7);
        $paragraphs = collect(fake()->paragraphs(4))
            ->map(fn (string $paragraph): string => "<p>{$paragraph}</p>")
            ->implode("\n");

        return [
            'category_id' => Category::factory(),
            'author_id' => User::factory()->editor(),
            'reviewer_id' => null,
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(100, 9999),
            'excerpt' => fake()->sentence(18),
            'body' => $paragraphs,
            'cover_image' => '/images/covers/pplg-competition.svg',
            'cover_caption' => 'Dokumentasi simulasi redaksi SMK Bina Mandiri Multimedia.',
            'status' => Post::STATUS_PUBLISHED,
            'target_audience' => 'all',
            'is_featured' => false,
            'is_pinned' => false,
            'is_urgent' => false,
            'views_count' => fake()->numberBetween(15, 320),
            'submitted_at' => now()->subDays(2),
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Post::STATUS_DRAFT,
            'submitted_at' => null,
            'published_at' => null,
        ]);
    }

    public function pendingReview(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Post::STATUS_PENDING,
            'submitted_at' => now()->subHours(4),
            'published_at' => null,
        ]);
    }
}

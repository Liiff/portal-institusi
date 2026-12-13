<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);

        return [
            'user_id' => User::factory()->editor(),
            'type' => Post::TYPE_NEWS,
            'title' => $title,
            'slug' => fn (array $attributes) => Str::slug(Str::limit($attributes['title'].' '.fake()->unique()->numerify('#####'), 80, '')),
            'category' => fake()->randomElement(['Prestasi', 'Akademik', 'Kegiatan', 'Kerja Sama']),
            'excerpt' => fake()->sentence(12),
            'body' => implode("\n\n", fake()->paragraphs(3)),
            'status' => Post::STATUS_DRAFT,
            'image' => null,
            'published_at' => null,
        ];
    }

    public function news(): static
    {
        return $this->state(fn (array $attributes) => ['type' => Post::TYPE_NEWS]);
    }

    public function announcement(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => Post::TYPE_ANNOUNCEMENT,
            'category' => fake()->randomElement(['Penerimaan', 'Akademik', 'Kepegawaian']),
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDays(fake()->numberBetween(0, 30)),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }
}

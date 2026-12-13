<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $start = now()->addDays(fake()->numberBetween(1, 60));

        return [
            'title' => fake()->sentence(5),
            'slug' => fn (array $attributes) => Str::slug(Str::limit($attributes['title'].' '.fake()->unique()->numerify('#####'), 80, '')),
            'description' => fake()->sentence(12),
            'start_date' => $start,
            'end_date' => (clone $start)->addHours(3),
            'location' => fake()->randomElement(['Aula Utama Poliban', 'Gedung Laboratorium Terpadu', 'Daring']),
        ];
    }

    public function upcoming(): static
    {
        return $this->state(fn (array $attributes) => [
            'start_date' => now()->addDays(fake()->numberBetween(1, 30)),
        ]);
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes) => [
            'start_date' => now()->subDays(fake()->numberBetween(1, 30)),
            'end_date' => now()->subDay(),
        ]);
    }
}

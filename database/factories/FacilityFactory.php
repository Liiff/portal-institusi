<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(10),
            'location' => fake()->randomElement(['Gedung Utama', 'Gedung Laboratorium Terpadu', 'Workshop Teknik Mesin']),
            'image' => null,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }
}

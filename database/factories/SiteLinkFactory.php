<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'label' => fake()->unique()->words(2, true),
            'url' => fake()->url(),
            'sort_order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }
}

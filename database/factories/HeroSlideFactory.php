<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(6),
            'description' => fake()->sentence(14),
            'badge' => fake()->randomElement(['Prestasi & Inovasi', 'Profil Institusi', 'Penerimaan Mahasiswa Baru']),
            'image' => null,
            'cta_label' => fake()->randomElement(['Jelajahi Program Studi', 'Baca Liputan Lengkap', 'Profil Kampus']),
            'cta_url' => fake()->randomElement(['/program-studi', '/berita', '/profil']),
            'sort_order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => ['is_active' => false]);
    }
}

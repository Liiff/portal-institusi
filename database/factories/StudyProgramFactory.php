<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department' => fake()->randomElement(['Teknik Sipil & Kebumian', 'Teknik Mesin', 'Teknik Elektro', 'Akuntansi', 'Administrasi Bisnis']),
            'name' => fake()->unique()->words(3, true),
            'level' => fake()->randomElement(['D3', 'D4']),
            'accreditation' => fake()->randomElement(['Baik Sekali', 'Baik', 'Unggul']),
            'description' => fake()->sentence(10),
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }
}

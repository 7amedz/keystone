<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\JobOpening;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobOpening>
 */
class JobOpeningFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'description' => fake()->paragraph(),
            'department_id' => Department::factory(),
            'openings' => 1,
            'closes_at' => now()->addMonth(),
            'status' => 'open',
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\JobOpening;
use Illuminate\Database\Seeder;

class JobOpeningSeeder extends Seeder
{
    public function run(): void
    {
        JobOpening::create([
            'title' => 'Backend Developer',
            'description' => fake()->paragraph(),
            'department_id' => Department::where('name', 'IT')->firstOrFail()->id,
            'openings' => 1,
            'closes_at' => now()->addMonth(),
            'status' => 'open',
        ]);

        JobOpening::create([
            'title' => 'Accountant',
            'description' => fake()->paragraph(),
            'department_id' => Department::where('name', 'Finance')->firstOrFail()->id,
            'openings' => 1,
            'closes_at' => now()->addMonth(),
            'status' => 'open',
        ]);

        JobOpening::create([
            'title' => 'Support Agent',
            'description' => fake()->paragraph(),
            'department_id' => Department::where('name', 'Support')->firstOrFail()->id,
            'openings' => 1,
            'closes_at' => now()->addMonth(),
            'status' => 'open',
        ]);

        JobOpening::create([
            'title' => 'HR Assistant',
            'description' => fake()->paragraph(),
            'department_id' => Department::where('name', 'Human Resources')->firstOrFail()->id,
            'openings' => 1,
            'closes_at' => now()->addMonth(),
            'status' => 'closed',
        ]);
    }
}

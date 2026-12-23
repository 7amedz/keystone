<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beirut = Branch::create(['name' => 'Beirut HQ', 'city' => 'Beirut']);
        $tripoli = Branch::create(['name' => 'Tripoli Office', 'city' => 'Tripoli']);

        $beirut->departments()->createMany([
            ['name' => 'Human Resources'],
            ['name' => 'Finance'],
            ['name' => 'IT'],
        ]);

        $tripoli->departments()->createMany([
            ['name' => 'Sales'],
            ['name' => 'Support'],
        ]);
        //
    }
}

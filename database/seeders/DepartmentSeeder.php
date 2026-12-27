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
        $beirut = Branch::firstOrCreate(['name' => 'Beirut HQ'], ['city' => 'Beirut']);
        $tripoli = Branch::firstOrCreate(['name' => 'Tripoli Office'], ['city' => 'Tripoli']);

        foreach (['Human Resources', 'Finance', 'IT'] as $name) {
            $beirut->departments()->firstOrCreate(['name' => $name]);
        }

        foreach (['Sales', 'Support'] as $name) {
            $tripoli->departments()->firstOrCreate(['name' => $name]);
        }
        //
    }
}

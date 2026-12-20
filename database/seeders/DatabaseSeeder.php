<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([RolesAndPermissionsSeeder::class, DepartmentSeeder::class]);

        // One test user per role, password is "password"
        $users = [
            ['name' => 'Admin User', 'email' => 'admin@keystone.test', 'role' => 'Admin'],
            ['name' => 'HR Manager', 'email' => 'hr@keystone.test', 'role' => 'HR Manager'],
            ['name' => 'Department Manager', 'email' => 'deptmanager@keystone.test', 'role' => 'Department Manager'],
            ['name' => 'Project Manager', 'email' => 'projectmanager@keystone.test', 'role' => 'Project Manager'],
            ['name' => 'Accountant', 'email' => 'accountant@keystone.test', 'role' => 'Accountant'],
            ['name' => 'Employee', 'email' => 'employee@keystone.test', 'role' => 'Employee'],
            ['name' => 'Intern', 'email' => 'intern@keystone.test', 'role' => 'Intern'],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => 'password', 'email_verified_at' => now()],
            );

            $user->syncRoles([$data['role']]);
        }
    }
}

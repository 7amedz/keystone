<?php

namespace Database\Seeders;

use App\Models\Department;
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

        // The test users work in IT, managed by the Department Manager
        $it = Department::where('name', 'IT')->first();
        $it->update(['manager_id' => User::where('email', 'deptmanager@keystone.test')->value('id')]);
        User::query()->update(['department_id' => $it->id]);

        // Module seeders, in the order they need each other. Missing ones are skipped
        $seeders = [
            'EmployeeSeeder', 'ProjectSeeder', 'MilestoneSeeder', 'TaskSeeder',
            'JobOpeningSeeder', 'JobApplicationSeeder',
            'InternshipPositionSeeder', 'InternshipApplicationSeeder', 'InternSeeder',
            'AttendanceSeeder', 'TimesheetSeeder',
            'DeductionRateSeeder', 'ExpenseSeeder', 'InvoiceSeeder',
            'EventSeeder', 'AnnouncementSeeder',
        ];

        foreach ($seeders as $seeder) {
            if (class_exists("Database\\Seeders\\{$seeder}")) {
                $this->call("Database\\Seeders\\{$seeder}");
            }
        }
    }
}

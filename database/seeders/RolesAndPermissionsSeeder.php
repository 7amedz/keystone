<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view departments', 'manage departments',
            'view employees', 'manage employees', 'view own profile', 'manage users',
            'view internships', 'manage internships', 'evaluate interns', 'view own evaluations',
            'view projects', 'manage projects', 'assign project members', 'manage tasks', 'view own projects', 'submit tasks',
            'check in', 'view own attendance', 'view attendance', 'manage attendance', 'submit timesheets', 'approve timesheets',
            'view own payslips', 'manage payroll', 'manage invoices',
            'manage recruitment',
            'view documents', 'manage documents',
            'view events', 'manage events',
            'view reports', 'view financial reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $employee = [
            'view own profile', 'view own projects', 'submit tasks', 'check in',
            'view own attendance', 'submit timesheets', 'view own payslips',
            'view documents', 'view events',
        ];

        $intern = [
            'view own profile', 'view own projects', 'submit tasks', 'check in',
            'view own attendance', 'view own evaluations', 'view documents', 'view events',
        ];

        $hrManager = array_merge($employee, [
            'view employees', 'manage employees', 'manage users',
            'view internships', 'manage internships', 'manage recruitment',
            'manage documents', 'manage events', 'view attendance', 'manage attendance',
            'view reports', 'view departments',
        ]);

        $departmentManager = array_merge($employee, [
            'view employees', 'view projects', 'assign project members',
            'approve timesheets', 'evaluate interns', 'manage events',
            'view reports', 'view departments',
        ]);

        $projectManager = array_merge($employee, [
            'view projects', 'manage projects', 'assign project members',
            'manage tasks', 'view employees',
        ]);

        $accountant = array_merge($employee, [
            'manage payroll', 'manage invoices', 'view financial reports', 'view reports',
        ]);

        Role::firstOrCreate(['name' => 'Admin'])->syncPermissions($permissions);
        Role::firstOrCreate(['name' => 'Employee'])->syncPermissions($employee);
        Role::firstOrCreate(['name' => 'Intern'])->syncPermissions($intern);
        Role::firstOrCreate(['name' => 'HR Manager'])->syncPermissions($hrManager);
        Role::firstOrCreate(['name' => 'Department Manager'])->syncPermissions($departmentManager);
        Role::firstOrCreate(['name' => 'Project Manager'])->syncPermissions($projectManager);
        Role::firstOrCreate(['name' => 'Accountant'])->syncPermissions($accountant);
    }
}

<?php

namespace Tests\Feature\Departments;

use App\Models\Branch;
use App\Models\Department;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        $this->withoutVite();
    }

    private function userWithRole(string $role): User
    {
        return User::factory()->create()->assignRole($role);
    }

    // Viewing the list

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('departments.index'))
            ->assertRedirect(route('login'));
    }

    public function test_hr_can_see_the_list(): void
    {
        $department = Department::factory()->create();

        $this->actingAs($this->userWithRole('HR Manager'))
            ->get(route('departments.index'))
            ->assertOk()
            ->assertSee($department->name);
    }

    public function test_employee_cannot_see_the_list(): void
    {
        $this->actingAs($this->userWithRole('Employee'))
            ->get(route('departments.index'))
            ->assertForbidden();
    }

    // Create

    public function test_admin_can_create_a_department(): void
    {
        $this->actingAs($this->userWithRole('Admin'))
            ->post(route('departments.store'), ['name' => 'Legal'])
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseHas('departments', ['name' => 'Legal']);
    }

    public function test_hr_cannot_create_a_department(): void
    {
        $this->actingAs($this->userWithRole('HR Manager'))
            ->post(route('departments.store'), ['name' => 'Legal'])
            ->assertForbidden();

        $this->assertDatabaseMissing('departments', ['name' => 'Legal']);
    }

    // Update

    public function test_admin_can_update_a_department(): void
    {
        $department = Department::factory()->create();

        $this->actingAs($this->userWithRole('Admin'))
            ->put(route('departments.update', $department), ['name' => 'New Name'])
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => 'New Name']);
    }

    public function test_hr_cannot_update_a_department(): void
    {
        $department = Department::factory()->create();

        $this->actingAs($this->userWithRole('HR Manager'))
            ->put(route('departments.update', $department), ['name' => 'New Name'])
            ->assertForbidden();

        $this->assertDatabaseMissing('departments', ['name' => 'New Name']);
    }

    // Delete

    public function test_admin_can_delete_a_department(): void
    {
        $department = Department::factory()->create();

        $this->actingAs($this->userWithRole('Admin'))
            ->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'));

        $this->assertModelMissing($department);
    }

    public function test_department_with_people_cannot_be_deleted(): void
    {
        $department = Department::factory()->create();
        User::factory()->create(['department_id' => $department->id]);

        $this->actingAs($this->userWithRole('Admin'))
            ->from(route('departments.index'))
            ->followingRedirects()
            ->delete(route('departments.destroy', $department))
            ->assertSee('This department still has people.');

        $this->assertModelExists($department);
    }

    public function test_hr_cannot_delete_a_department(): void
    {
        $department = Department::factory()->create();

        $this->actingAs($this->userWithRole('HR Manager'))
            ->delete(route('departments.destroy', $department))
            ->assertForbidden();

        $this->assertModelExists($department);
    }

    // Bad input

    public function test_name_is_required(): void
    {
        $this->actingAs($this->userWithRole('Admin'))
            ->post(route('departments.store'), ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_same_name_is_refused_in_the_same_branch(): void
    {
        $branch = Branch::factory()->create();
        Department::factory()->create(['name' => 'IT', 'branch_id' => $branch->id]);

        $this->actingAs($this->userWithRole('Admin'))
            ->post(route('departments.store'), ['name' => 'IT', 'branch_id' => $branch->id])
            ->assertSessionHasErrors('name');
    }

    public function test_same_name_is_allowed_in_another_branch(): void
    {
        $branch = Branch::factory()->create();
        $otherBranch = Branch::factory()->create();
        Department::factory()->create(['name' => 'IT', 'branch_id' => $branch->id]);

        $this->actingAs($this->userWithRole('Admin'))
            ->post(route('departments.store'), ['name' => 'IT', 'branch_id' => $otherBranch->id])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('departments', 2);
    }

    public function test_department_can_keep_its_own_name_on_update(): void
    {
        $department = Department::factory()->create(['name' => 'IT']);

        $this->actingAs($this->userWithRole('Admin'))
            ->put(route('departments.update', $department), [
                'name' => 'IT',
                'branch_id' => $department->branch_id,
                'description' => 'Changed',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'description' => 'Changed']);
    }

    public function test_manager_without_approve_timesheets_is_refused(): void
    {
        $employee = $this->userWithRole('Employee');

        $this->actingAs($this->userWithRole('Admin'))
            ->post(route('departments.store'), ['name' => 'Legal', 'manager_id' => $employee->id])
            ->assertSessionHasErrors('manager_id');
    }
}

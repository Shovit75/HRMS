<?php

use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use Spatie\Permission\Models\Role;

function createAdminForDepartmentModules(): User
{
    $role = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
    $admin = User::factory()->create();
    $admin->assignRole($role);

    return $admin;
}

test('admins can render department and designation data tables', function () {
    $admin = createAdminForDepartmentModules();

    $this->actingAs($admin)
        ->get(route('departments.index'))
        ->assertOk()
        ->assertSee('departments-table');

    $this->get(route('designations.index'))
        ->assertOk()
        ->assertSee('designations-table');

    $this->get(route('users.index'))
        ->assertOk()
        ->assertSee('All Departments')
        ->assertSee('All Designations');
});

test('admins can create and update departments', function () {
    $admin = createAdminForDepartmentModules();

    $this->actingAs($admin)
        ->post(route('departments.store'), [
            'name' => 'Engineering',
            'description' => 'Product engineering',
            'status' => 'Active',
        ])
        ->assertRedirect(route('departments.index'));

    $department = Department::where('name', 'Engineering')->firstOrFail();

    $this->put(route('departments.update', $department), [
        'name' => 'Technology',
        'description' => 'Technology department',
        'status' => 'Inactive',
    ])->assertRedirect(route('departments.index'));

    $this->assertDatabaseHas('departments', [
        'id' => $department->id,
        'name' => 'Technology',
        'status' => 'Inactive',
    ]);
});

test('admins can create designations associated with departments', function () {
    $admin = createAdminForDepartmentModules();
    $department = Department::create(['name' => 'People', 'status' => 'Active']);

    $this->actingAs($admin)
        ->post(route('designations.store'), [
            'title' => 'HR Manager',
            'department_id' => $department->id,
        ])
        ->assertRedirect(route('designations.index'));

    $designation = Designation::where('title', 'HR Manager')->firstOrFail();
    expect($designation->department->is($department))->toBeTrue();
});

test('users can be assigned a department and a matching designation', function () {
    $admin = createAdminForDepartmentModules();
    $managerRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
    $user = User::factory()->create();
    $user->assignRole($managerRole);
    $department = Department::create(['name' => 'Finance', 'status' => 'Active']);
    $designation = Designation::create([
        'title' => 'Accountant',
        'department_id' => $department->id,
    ]);

    $this->actingAs($admin)
        ->post(route('users.update', $user->id), [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '9876543210',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'Manager',
            'status' => 'Active',
            'department_id' => $department->id,
            'designation_id' => $designation->id,
        ])
        ->assertRedirect(route('users.index'));

    expect($user->fresh()->department->is($department))->toBeTrue()
        ->and($user->fresh()->designation->is($designation))->toBeTrue();
});

test('a user designation must belong to the selected department', function () {
    $admin = createAdminForDepartmentModules();
    $managerRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
    $user = User::factory()->create();
    $user->assignRole($managerRole);
    $department = Department::create(['name' => 'Finance', 'status' => 'Active']);
    $otherDepartment = Department::create(['name' => 'Operations', 'status' => 'Active']);
    $designation = Designation::create([
        'title' => 'Accountant',
        'department_id' => $department->id,
    ]);

    $this->actingAs($admin)
        ->from(route('users.edit', $user->id))
        ->post(route('users.update', $user->id), [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '9876543210',
            'password' => '',
            'password_confirmation' => '',
            'role' => 'Manager',
            'status' => 'Active',
            'department_id' => $otherDepartment->id,
            'designation_id' => $designation->id,
        ])
        ->assertRedirect(route('users.edit', $user->id))
        ->assertSessionHasErrors('designation_id');

    expect($user->fresh()->department_id)->toBeNull();
});

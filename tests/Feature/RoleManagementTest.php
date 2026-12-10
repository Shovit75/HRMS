<?php

use App\Models\User;
use Database\Seeders\RolesSeeder;
use Spatie\Permission\Models\Role;

test('non-admin and non-HR users cannot access the roles list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('roles.index'))
        ->assertForbidden();
});

test('roles seeder creates the HR role', function () {
    app(RolesSeeder::class)->run();

    $this->assertDatabaseHas('roles', [
        'name' => 'HR',
        'guard_name' => 'web',
    ]);
});

test('HR users have admin access to management modules', function () {
    $hrRole = Role::create(['name' => 'HR', 'guard_name' => 'web']);
    $adminRole = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
    $hr = User::factory()->create();
    $hr->assignRole($hrRole);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $this->actingAs($hr)
        ->get(route('users.create'))
        ->assertOk()
        ->assertSee('Admin');

    foreach ([
        'roles.index',
        'users.index',
        'departments.index',
        'designations.index',
        'leave-types.index',
    ] as $routeName) {
        $this->get(route($routeName))->assertOk();
    }

    $this->get(route('email-logs.index'))
        ->assertOk()
        ->assertSee('data-flatpickr="date"', false);

    $this->get(route('attendances.index'))
        ->assertOk()
        ->assertSee('My Attendance')
        ->assertSee('Check In')
        ->assertSee('attendances-table');

    $this->get(route('users.index', ['draw' => 1, 'start' => 0, 'length' => 10]), [
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'application/json',
    ])
        ->assertOk()
        ->assertJsonPath('recordsTotal', 2)
        ->assertJsonFragment(['name' => $admin->name]);
});

test('non-admin and non-HR users cannot assign privileged roles', function () {
    foreach (['Admin', 'HR', 'Manager'] as $name) {
        Role::create(['name' => $name, 'guard_name' => 'web']);
    }

    $user = User::factory()->create();
    $this->actingAs($user);

    foreach (['Admin', 'HR'] as $privilegedRole) {
        $this->from(route('users.create'))
            ->post(route('users.store'), [
                'name' => 'New employee',
                'email' => 'new-'.strtolower($privilegedRole).'@example.com',
                'phone' => '9876543210',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
                'role' => $privilegedRole,
                'status' => 'Active',
            ])
            ->assertRedirect(route('users.create'))
            ->assertSessionHasErrors('role');
    }

    $target = User::factory()->create();

    $this->from(route('users.edit', $target))
        ->post(route('users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
            'phone' => '9876543210',
            'role' => 'Admin',
            'status' => 'Active',
        ])
        ->assertRedirect(route('users.edit', $target))
        ->assertSessionHasErrors('role');
});

test('admins can see role names and assigned user counts without actions', function () {
    $adminRole = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $managerRole = Role::create(['name' => 'Manager', 'guard_name' => 'web']);
    $manager = User::factory()->create();
    $manager->assignRole($managerRole);

    $this->actingAs($admin)
        ->get(route('roles.index'))
        ->assertOk()
        ->assertSee('roles-table')
        ->assertSee('Role Name')
        ->assertSee('Users Count')
        ->assertDontSee('Actions')
        ->assertDontSee('Create Role')
        ->assertDontSee('Delete');

    $this->get(route('roles.index', ['draw' => 1, 'start' => 0, 'length' => 10]), [
        'X-Requested-With' => 'XMLHttpRequest',
        'Accept' => 'application/json',
    ])
        ->assertOk()
        ->assertJsonPath('recordsTotal', 2)
        ->assertJsonFragment(['name' => 'Admin', 'users_count' => 1])
        ->assertJsonFragment(['name' => 'Manager', 'users_count' => 1])
        ->assertJsonMissingPath('data.0.action')
        ->assertJsonMissingPath('data.0.actions');
});

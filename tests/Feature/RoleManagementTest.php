<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

test('only admins can access the roles list', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('roles.index'))
        ->assertForbidden();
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
        ->assertSee('Role Name')
        ->assertSee('Users Count')
        ->assertSee('Admin')
        ->assertSee('Manager')
        ->assertSee('1')
        ->assertDontSee('Actions')
        ->assertDontSee('Create Role')
        ->assertDontSee('Delete');
});

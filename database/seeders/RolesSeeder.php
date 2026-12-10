<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role_names = [
            'Admin',
            'HR',
            'Employee',
            // Add more roles as needed
        ];

        foreach ($role_names as $role_name) {
            Role::firstOrCreate([
                'name' => $role_name,
                'guard_name' => 'web',
            ]);
        }
    }
}

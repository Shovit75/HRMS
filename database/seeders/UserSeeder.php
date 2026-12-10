<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Role::firstOrCreate(['name' => 'Admin']);

        $user = User::firstOrCreate(
            ['email_hash' => hash('sha256', strtolower('admin@example.com'))],
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'phone' => '9876543210',
                'password' => Hash::make('Secret@123'),
                'status' => 'Active',
            ]
        );

        $user->syncRoles(['Admin']);
    }
}

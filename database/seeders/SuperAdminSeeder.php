<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Make sure Super Admin role exists
        $role = Role::firstOrCreate(
            ['name' => 'Super Admin'],
            ['created_at' => now(), 'updated_at' => now()]
        );

        // Create Super Admin user
        $user = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'), // You should change this
                'remember_token' => Str::random(10),
                'role_id' => $role->id,
                'is_active' => true
            ]
        );
    }
}

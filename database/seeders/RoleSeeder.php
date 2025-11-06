<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Roles for admin guard
        Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'admin'
        ]);

        // Roles for staff guard
        Role::firstOrCreate([
            'name' => 'staff',
            'guard_name' => 'staff'
        ]);

        // Roles for customer guard
        Role::firstOrCreate([
            'name' => 'customer',
            'guard_name' => 'customer'
        ]);
    }
}

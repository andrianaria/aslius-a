<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Create admin role
        Role::create([
            'id' => 1,
            'name' => 'Admin',
            'slug' => 'admin',
        ]);

        // Create staff role
        Role::create([
            'id' => 2,
            'name' => 'Staff',
            'slug' => 'staff',
        ]);

        // Create warehouse staff role
        Role::create([
            'id' => 3,
            'name' => 'Warehouse Staff',
            'slug' => 'warehouse_staff',
        ]);

        // Create finance role
        Role::create([
            'id' => 4, // Ensure this ID is unique and not already used
            'name' => 'Finance',
            'slug' => 'finance',
        ]);

        // Create finance role
        Role::create([
            'id' => 5, // Ensure this ID is unique and not already used
            'name' => 'Master Admin',
            'slug' => 'master_admin',
        ]);
    }
}

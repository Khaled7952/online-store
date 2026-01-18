<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ManageAttributesPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permission = 'attributes';

        // Create Permission
        Permission::firstOrCreate([
            'name' => $permission,
            'guard_name' => 'admin',
        ]);

        // Get Roles
        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $editor     = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'admin']);
        $seller     = Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'admin']); // مش هياخدها

        // Assign permission
        $superadmin->givePermissionTo($permission);
        $admin->givePermissionTo($permission);
        $editor->givePermissionTo($permission);
    }
}

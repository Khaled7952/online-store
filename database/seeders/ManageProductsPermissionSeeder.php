<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ManageProductsPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $manageProducts = Permission::firstOrCreate([
            'name' => 'products',
            'guard_name' => 'admin',
        ]);

        $restore = Permission::firstOrCreate([
            'name' => 'products.restore',
            'guard_name' => 'admin',
        ]);

        $forceDelete = Permission::firstOrCreate([
            'name' => 'products.force_delete',
            'guard_name' => 'admin',
        ]);

        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $editor     = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'admin']);
        $seller     = Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'admin']);
        $content    = Role::firstOrCreate(['name' => 'content', 'guard_name' => 'admin']);

        $superadmin->givePermissionTo([$manageProducts , $restore, $forceDelete]);
        $admin->givePermissionTo([$manageProducts, $restore]);
        $editor->givePermissionTo([$manageProducts]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        // Permission::whereIn('name', ['view', 'changeStatus'])->delete();

        $view = 'view';
        $changeStatus = 'changeStatus';

        $view = 'users.view';
        $changeStatus = 'users.changeStatus';

        Permission::firstOrCreate([
            'name' => $view,
            'guard_name' => 'admin',
        ]);

        Permission::firstOrCreate([
            'name' => $changeStatus,
            'guard_name' => 'admin',
        ]);

        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'admin']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'admin']);
        $seller = Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'admin']);
        $content = Role::firstOrCreate(['name' => 'content', 'guard_name' => 'admin']);

        $superadmin->givePermissionTo([$view, $changeStatus]);
        $admin->givePermissionTo([$view]);
        $seller->givePermissionTo([$view]);
    }
}

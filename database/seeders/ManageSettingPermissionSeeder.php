<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ManageSettingPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage-general-settings',
            'manage-banners',
            'manage-custom-codes',
            'manage-header-menu',
            'manage-footer-menu',
            'manage-shipping-settings',
            'manage-paymob-settings',
            'manage-colors-fonts',
            'manage-seo',
            'show-and-hidden',
            'manage-content',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'admin',
            ]);
        }

        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'admin']);
        $admin      = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $editor     = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'admin']);
        $content    = Role::firstOrCreate(['name' => 'content', 'guard_name' => 'admin']);

        $superadmin->givePermissionTo($permissions);

        $admin->givePermissionTo([
            'manage-general-settings',
            'manage-banners',
            'manage-custom-codes',
            'manage-header-menu',
            'manage-footer-menu',
            'manage-colors-fonts',
            'manage-seo',
            'show-and-hidden',
            'manage-content',
        ]);

        $editor->givePermissionTo([
            'manage-general-settings',
            'manage-banners',
            'manage-custom-codes',
            'manage-header-menu',
            'manage-footer-menu',
            'manage-seo',
            'show-and-hidden',
            'manage-content',
        ]);

        $content->givePermissionTo([
            'manage-banners',
            'manage-custom-codes',
            'manage-header-menu',
            'manage-footer-menu',
            'manage-seo',
        ]);
    }
}

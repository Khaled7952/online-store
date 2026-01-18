<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PagePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          Permission::firstOrCreate([
            'name' => 'pages',
            'guard_name' => 'admin',
        ]);

        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'admin']);
        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'admin']);

        $superadmin->givePermissionTo('pages');
        $admin->givePermissionTo('pages');
        $editor->givePermissionTo('pages');
    }
}

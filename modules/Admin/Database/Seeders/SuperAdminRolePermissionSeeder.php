<?php

namespace Modules\Admin\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SuperAdminRolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'admin',
        ]);
        $permissions = Permission::where('guard_name', 'admin')->get();

        foreach ($permissions as $permission) {
            $admin->givePermissionTo($permission);
        }

    }
}

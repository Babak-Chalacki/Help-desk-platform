<?php

namespace Modules\Admin\Database\Seeders;

use Modules\Admin\Enums\PermissionGroupNameEnum;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class AdminRolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['name' => 'dashboard index', 'group_name' => PermissionGroupNameEnum::DASHBOARD],

            ['name' => 'admins index', 'group_name' => PermissionGroupNameEnum::ADMIN],
            ['name' => 'admins detail', 'group_name' => PermissionGroupNameEnum::ADMIN],
            ['name' => 'admins store', 'group_name' => PermissionGroupNameEnum::ADMIN],
            ['name' => 'admins update', 'group_name' => PermissionGroupNameEnum::ADMIN],
            ['name' => 'admins destroy', 'group_name' => PermissionGroupNameEnum::ADMIN],

            ['name' => 'roles index', 'group_name' => PermissionGroupNameEnum::ROLE],
            ['name' => 'roles detail', 'group_name' => PermissionGroupNameEnum::ROLE],
            ['name' => 'roles store', 'group_name' => PermissionGroupNameEnum::ROLE],
            ['name' => 'roles update', 'group_name' => PermissionGroupNameEnum::ROLE],
            ['name' => 'roles destroy', 'group_name' => PermissionGroupNameEnum::ROLE],

            ['name' => 'users index', 'group_name' => PermissionGroupNameEnum::USER],
            ['name' => 'users detail', 'group_name' => PermissionGroupNameEnum::USER],
            ['name' => 'users update', 'group_name' => PermissionGroupNameEnum::USER],

            ['name' => 'tickets index', 'group_name' => PermissionGroupNameEnum::TICKET],
            ['name' => 'tickets detail', 'group_name' => PermissionGroupNameEnum::TICKET],
            ['name' => 'tickets update', 'group_name' => PermissionGroupNameEnum::TICKET],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                [
                    'name' => $permission['name'],
                    'guard_name' => 'admin',
                ],
                [
                    'group_name' => $permission['group_name']->value,
                ]
            );
        }
    }
}

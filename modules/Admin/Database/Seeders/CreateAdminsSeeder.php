<?php

namespace Modules\Admin\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\Models\Admin;

class CreateAdminsSeeder extends Seeder
{
    public function run(): void
    {
        $admins = Admin::factory()->count(10)->create();

        foreach ($admins as $admin) {
            $admin->givePermissionTo([
                'tickets index',
                'dashboard index',
            ]);
        }
    }
}

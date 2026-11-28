<?php

namespace Modules\Admin\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Admin\Models\Admin;

class CreateSupperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::firstOrCreate(
                [
                    'email' => 'admin@gmail.com',
                ],
            [
                'name' => 'Super Admin',
                'password' => 'admin1234'
            ]
        );
        $admin->assignRole('super_admin');
    }
}

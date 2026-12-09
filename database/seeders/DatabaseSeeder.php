<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Admin\Database\Seeders\AdminRolePermissionSeeder;
use Modules\Admin\Database\Seeders\CreateAdminsSeeder;
use Modules\Admin\Database\Seeders\CreateSupperAdminSeeder;
use Modules\Admin\Database\Seeders\SuperAdminRolePermissionSeeder;
use Modules\Product\Database\Seeders\ProductSeeder;
use Modules\Ticket\Database\Seeders\TicketSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         User::factory(10)->create();
            $this->call([
                ProductSeeder::class,
            ]);
            $this->call(AdminRolePermissionSeeder::class);
            $this->call(SuperAdminRolePermissionSeeder::class);
            $this->call(CreateSupperAdminSeeder::class);
            $this->call(CreateAdminsSeeder::class);
            $this->call(TicketSeeder::class);
    }

}

<?php

namespace Modules\Admin\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Admin\Repositories\AdminRepository;
use Modules\Admin\Repositories\AdminRepositoryInterface;
use Modules\Admin\Services\AdminAuthService;
use Modules\Admin\Services\AdminAuthServiceInterface;

class AdminServiceProvider extends ServiceProvider
{
    public function register()
    {

        // repositories


        $this->app->singleton(AdminRepositoryInterface::class, AdminRepository::class);
        // services


        $this->app->singleton(AdminAuthServiceInterface::class, AdminAuthService::class);

    }

    public function boot()
    {
        $this->loadMigrationsFrom(
            base_path('modules/Admin/Database/Migrations')
        );

        $this->loadRoutesFrom(
            base_path('modules/Admin/Routes/Auth.php')
        );
    }
}

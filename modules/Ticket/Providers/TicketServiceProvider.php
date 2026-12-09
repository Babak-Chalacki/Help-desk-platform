<?php

namespace Modules\Ticket\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Ticket\Repositories\TicketRepository;
use Modules\Ticket\Repositories\TicketRepositoryInterface;
use Modules\Ticket\Services\TicketService;
use Modules\Ticket\Services\TicketServiceInterface;

class TicketServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TicketServiceInterface::class, TicketService::class);


        $this->app->singleton(TicketRepositoryInterface::class, TicketRepository::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(base_path('modules/Ticket/Database/Migrations'));
    }
}

<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    Modules\Admin\Providers\AdminServiceProvider::class,
    Modules\Product\Providers\ProductServiceProvider::class,
    Modules\Ticket\Providers\TicketServiceProvider::class,
];

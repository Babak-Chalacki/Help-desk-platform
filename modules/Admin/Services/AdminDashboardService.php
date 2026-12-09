<?php

namespace Modules\Admin\Services;

use Modules\Product\Enums\DepartmentsNameEnum;
use Modules\Ticket\Services\TicketServiceInterface;

class AdminDashboardService implements AdminDashboardServiceInterface
{
    public function __construct(
        private readonly TicketServiceInterface $ticketService
    ) {}

    public function getDashboardData(): array
    {
        return [
            'financialTickets' => $this->ticketService
                ->getTicketsByDepartment(
                    DepartmentsNameEnum::FINANCIAL,
                ),
        ];
    }
}

<?php

namespace Modules\Ticket\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Product\Enums\DepartmentsNameEnum;
use Modules\Ticket\Repositories\TicketRepositoryInterface;

class TicketService implements TicketServiceInterface
{
    public function __construct(readonly private TicketRepositoryInterface $ticketRepository)
    {}

    public function getTicketsByDepartment(
        DepartmentsNameEnum|array $departmentEnum
    ): Collection {
        return $this->ticketRepository
            ->allTicketsByDepartment($departmentEnum);
    }

    public function getAllTickets(int $length = 10): LengthAwarePaginator
    {
        return $this->ticketRepository->getAllTickets($length);
    }

    public function getTicketsCountByDate(): Collection
    {
        $department = auth('admin')->user()->department;

        if ($department === null) {
            return $this->ticketRepository->getTicketsCountByDate();
        }

        return $this->ticketRepository
            ->getTicketsCountByDateAndDepartment($department);
    }
}

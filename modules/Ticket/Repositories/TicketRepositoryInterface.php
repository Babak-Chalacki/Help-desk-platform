<?php

namespace Modules\Ticket\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Product\Enums\DepartmentsNameEnum;

interface TicketRepositoryInterface
{
    /**
     * @param DepartmentsNameEnum|array<DepartmentsNameEnum> $departmentEnum
     */
    public function allTicketsByDepartment(DepartmentsNameEnum|array $departmentEnum): Collection;

    public function getAllTickets(int $length = 10): LengthAwarePaginator;

    public function getTicketsCountByDate(): Collection;

    public function getTicketsCountByDateAndDepartment(DepartmentsNameEnum $department): Collection;

}

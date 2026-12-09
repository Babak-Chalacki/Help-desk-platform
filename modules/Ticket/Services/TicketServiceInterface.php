<?php

namespace Modules\Ticket\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Product\Enums\DepartmentsNameEnum;

interface TicketServiceInterface
{

    public function getAllTickets(int $length = 10): LengthAwarePaginator;
    public function getTicketsByDepartment(DepartmentsNameEnum $departmentEnum): Collection;
    public function getTicketsCountByDate(): Collection;

}

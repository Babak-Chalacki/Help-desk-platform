<?php

namespace Modules\Ticket\Repositories;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Product\Enums\DepartmentsNameEnum;
use Modules\Ticket\Models\Ticket;

class TicketRepository implements TicketRepositoryInterface
{
    public function allTicketsByDepartment(DepartmentsNameEnum|array $departmentEnum): Collection
    {
        return Ticket::whereIn('department', $departmentEnum)->orderBy('created_at', 'DESC')->get();
    }

    public function getAllTickets(int $length = 10): LengthAwarePaginator
    {
        return Ticket::query()->paginate($length);
    }

    public function getTicketsCountByDate(): Collection
    {
        return Ticket::query()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function getTicketsCountByDateAndDepartment(
        DepartmentsNameEnum $department
    ): Collection {
        return Ticket::query()
            ->where('department', $department)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}

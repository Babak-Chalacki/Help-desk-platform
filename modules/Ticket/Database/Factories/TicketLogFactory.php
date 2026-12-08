<?php

namespace Modules\Ticket\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Ticket\Enums\TicketStatusEnum;
use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Models\TicketLog;

/**
 * @extends Factory<TicketLog>
 */
class TicketLogFactory extends Factory
{
    protected $model = TicketLog::class;

    public function definition(): array
    {
        $statuses = TicketStatusEnum::getArray();

        return [
            'ticket_id' => Ticket::factory(),
            'latest_status' => fake()->randomElement($statuses),
            'current_status' => fake()->randomElement($statuses),
        ];
    }
}

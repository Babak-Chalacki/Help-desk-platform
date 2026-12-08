<?php

namespace Modules\Ticket\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Models\TicketMessage;

/**
 * @extends Factory<TicketMessage>
 */
class TicketMessageFactory extends Factory
{
    protected $model = TicketMessage::class;

    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'user_id' => User::factory(),
            'admin_id' => null,
            'message' => fake()->paragraph(),
        ];
    }

    public function fromAdmin(int $adminId): static
    {
        return $this->state(fn () => [
            'user_id' => null,
            'admin_id' => $adminId,
        ]);
    }

    public function fromUser(int $userId): static
    {
        return $this->state(fn () => [
            'user_id' => $userId,
            'admin_id' => null,
        ]);
    }
}

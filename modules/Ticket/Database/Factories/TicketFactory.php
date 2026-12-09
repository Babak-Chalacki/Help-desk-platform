<?php

namespace Modules\Ticket\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use Modules\Product\Enums\DepartmentsNameEnum;
use Modules\Ticket\Enums\TicketStatusEnum;
use Modules\Ticket\Models\Ticket;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subject' => fake()->sentence(6),
            'department' => fake()->randomElement(
                DepartmentsNameEnum::getArray()
            ),
            'status' => fake()->randomElement(
                TicketStatusEnum::getArray()
            ),
            'created_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}

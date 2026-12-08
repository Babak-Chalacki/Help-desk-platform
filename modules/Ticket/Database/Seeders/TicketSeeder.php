<?php

namespace Modules\Ticket\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Modules\Admin\Models\Admin;
use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Models\TicketMessage;
use Modules\Ticket\Models\TicketLog;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory()->count(10)->create();

        $admins = Admin::query()->pluck('id');

        foreach ($users as $user) {

            // Create tickets for each user
            $tickets = Ticket::factory()
                ->count(3)
                ->create([
                    'user_id' => $user->id,
                ]);

            foreach ($tickets as $ticket) {

                // Create user messages
                TicketMessage::factory()
                    ->count(fake()->numberBetween(1, 3))
                    ->fromUser($user->id)
                    ->create([
                        'ticket_id' => $ticket->id,
                    ]);

                // Create admin replies if an admin exists
                if ($admins->isNotEmpty()) {
                    TicketMessage::factory()
                        ->count(fake()->numberBetween(1, 3))
                        ->fromAdmin($admins->random())
                        ->create([
                            'ticket_id' => $ticket->id,
                        ]);
                }

                // Create ticket status log
                TicketLog::factory()->create([
                    'ticket_id' => $ticket->id,
                    'current_status' => $ticket->status,
                ]);
            }
        }
    }
}

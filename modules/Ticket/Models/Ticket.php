<?php

namespace Modules\Ticket\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Ticket\Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Factories\Factory;


class Ticket extends Model
{
    use HasFactory;
    protected $guarded = [] ;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ticketMessages(): HasMany
    {
        return $this->hasMany(TicketMessage::class, 'ticket_id');
    }

    public function ticketLogs(): HasMany
    {
        return $this->hasMany(TicketLog::class, 'ticket_id');
    }

    protected static function newFactory(): Factory
    {
        return TicketFactory::new();
    }
}

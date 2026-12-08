<?php

namespace Modules\Ticket\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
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
}

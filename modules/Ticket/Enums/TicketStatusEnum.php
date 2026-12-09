<?php

namespace Modules\Ticket\Enums;

use App\Enums\EnumHelperTrait;

enum TicketStatusEnum
{
    use EnumHelperTrait;
    case IN_PROGRESS;
    case ANSWERED;
    case CLOSED;
}

<?php

namespace Modules\Admin\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Modules\Ticket\Services\TicketServiceInterface;

class TicketChart extends ChartWidget
{
    protected ?string $heading = 'Ticket Chart';
    protected ?string $maxHeight = '300px';
    protected function getData(): array
    {

        $tickets = app(TicketServiceInterface::class)->getTicketsCountByDate();

        return [
            'datasets' => [
                [
                    'label' => 'Tickets',
                    'data' => $tickets->pluck('count')->toArray(),
                ],
            ],
            'labels' => $tickets->pluck('date')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    public function getColumnSpan(): int | string | array
    {
        return 'full';
    }
}

<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class EnquiriesChart extends ChartWidget
{
    protected ?string $heading = 'Enquiries Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}

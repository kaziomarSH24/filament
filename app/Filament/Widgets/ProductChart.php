<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class ProductChart extends ChartWidget
{
    protected ?string $heading = 'Product Chart';
    protected static ?int $sort = 2;
    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Products Created',
                    'data' => [10, 25, 15, 40, 20, 50, 30],
                    'borderColor' => '#E2136E',
                    'backgroundColor' => '#E2136E50',
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}

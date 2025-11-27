<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        return [

            Stat::make('Total Products', Product::count())
                ->description('New products joined')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),


            Stat::make('Total Categories', Category::count())
                ->description('Active categories')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('info'),


            Stat::make('Revenue', '$12,400')
                ->description('3% increase')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->chart([15, 4, 10, 2, 12, 4, 12])
                ->color('warning'),
        ];
    }
}

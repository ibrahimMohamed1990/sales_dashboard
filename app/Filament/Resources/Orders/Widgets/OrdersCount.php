<?php

namespace App\Filament\Resources\Orders\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;

class OrdersCount extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
           Stat::make(
            'Orders',
            Order::count()
           ),
           Stat::make(
    'Revenue',
    '$'.Order::sum('total_amount')
)
        ];
    }
}

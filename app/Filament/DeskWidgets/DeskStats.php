<?php

namespace App\Filament\DeskWidgets;

use App\Models\DaySpend;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Today spend', (string) DaySpend::query()->count())
                ->description('Dayspend records')
                ->color('primary'),
        ];
    }
}

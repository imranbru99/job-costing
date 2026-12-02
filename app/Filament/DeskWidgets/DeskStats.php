<?php

namespace App\Filament\DeskWidgets;

use App\Models\JobCost;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Job cost', (string) JobCost::query()->count())
                ->description('Jobcosting records')
                ->color('primary'),
        ];
    }
}

<?php

namespace App\Filament\DeskWidgets;

use App\Models\CultureEntry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Craft', (string) CultureEntry::query()->count())
                ->description('Calligraphy Practice App records')
                ->color('primary'),
        ];
    }
}

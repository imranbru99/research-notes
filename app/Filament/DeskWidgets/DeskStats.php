<?php

namespace App\Filament\DeskWidgets;

use App\Models\ResearchNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Research', (string) ResearchNote::query()->count())
                ->description('Sourcenote records')
                ->color('primary'),
        ];
    }
}

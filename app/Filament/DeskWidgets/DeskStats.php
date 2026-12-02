<?php

namespace App\Filament\DeskWidgets;

use App\Models\ScoredLead;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Scores', (string) ScoredLead::query()->count())
                ->description('Scorelead records')
                ->color('primary'),
        ];
    }
}

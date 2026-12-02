<?php

namespace App\Filament\DeskWidgets;

use App\Models\SkillMark;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Skills', (string) SkillMark::query()->count())
                ->description('Skillline records')
                ->color('primary'),
        ];
    }
}

<?php

namespace App\Filament\DeskWidgets;

use App\Models\RecipeCostCalculatorRecord;
use App\Models\RecipeCostCalculatorParty;
use App\Models\RecipeCostCalculatorCash;
use App\Models\RecipeCostCalculatorCrew;
use App\Models\RecipeCostCalculatorSupply;
use App\Models\RecipeCostCalculatorDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Recipe Cost Calculator', (string) RecipeCostCalculatorRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Recipe Cost Calculator', (string) RecipeCostCalculatorParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Juniperworks', (string) RecipeCostCalculatorCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) RecipeCostCalculatorCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Recipe Cost Calculator', (string) RecipeCostCalculatorSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Juniperworks', (string) RecipeCostCalculatorDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}

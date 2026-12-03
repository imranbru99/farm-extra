<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmExtraRecord;
use App\Models\FarmExtraParty;
use App\Models\FarmExtraCash;
use App\Models\FarmExtraCrew;
use App\Models\FarmExtraSupply;
use App\Models\FarmExtraDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Extra', (string) FarmExtraRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Extra', (string) FarmExtraParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Atlaspoint', (string) FarmExtraCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) FarmExtraCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Extra', (string) FarmExtraSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Atlaspoint', (string) FarmExtraDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}

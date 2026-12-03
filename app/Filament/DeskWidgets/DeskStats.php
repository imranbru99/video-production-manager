<?php

namespace App\Filament\DeskWidgets;

use App\Models\VideoProductionManagerRecord;
use App\Models\VideoProductionManagerParty;
use App\Models\VideoProductionManagerCash;
use App\Models\VideoProductionManagerCrew;
use App\Models\VideoProductionManagerSupply;
use App\Models\VideoProductionManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Video Production Manager', (string) VideoProductionManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Video Production Manager', (string) VideoProductionManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldhall', (string) VideoProductionManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Nairobi', (string) VideoProductionManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Video Production Manager', (string) VideoProductionManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldhall', (string) VideoProductionManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KES') . ' · live diary rows')->color('primary'),
        ];
    }
}

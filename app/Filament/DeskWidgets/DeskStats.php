<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantDashboardRecord;
use App\Models\RestaurantDashboardParty;
use App\Models\RestaurantDashboardCash;
use App\Models\RestaurantDashboardCrew;
use App\Models\RestaurantDashboardSupply;
use App\Models\RestaurantDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant Dashboard', (string) RestaurantDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant Dashboard', (string) RestaurantDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Mapledesk', (string) RestaurantDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) RestaurantDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant Dashboard', (string) RestaurantDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Mapledesk', (string) RestaurantDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}

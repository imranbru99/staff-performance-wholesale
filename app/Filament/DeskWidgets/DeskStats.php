<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffPerformanceWholesaleRecord;
use App\Models\StaffPerformanceWholesaleParty;
use App\Models\StaffPerformanceWholesaleCash;
use App\Models\StaffPerformanceWholesaleCrew;
use App\Models\StaffPerformanceWholesaleSupply;
use App\Models\StaffPerformanceWholesaleDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Performance Wholesale', (string) StaffPerformanceWholesaleRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Performance Wholesale', (string) StaffPerformanceWholesaleParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Northdock', (string) StaffPerformanceWholesaleCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Rome', (string) StaffPerformanceWholesaleCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Performance Wholesale', (string) StaffPerformanceWholesaleSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northdock', (string) StaffPerformanceWholesaleDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}

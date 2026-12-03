<?php

namespace App\Filament\DeskWidgets;

use App\Models\SubcontractorTrackerRecord;
use App\Models\SubcontractorTrackerParty;
use App\Models\SubcontractorTrackerCash;
use App\Models\SubcontractorTrackerCrew;
use App\Models\SubcontractorTrackerSupply;
use App\Models\SubcontractorTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Subcontractor Tracker', (string) SubcontractorTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Subcontractor Tracker', (string) SubcontractorTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live party rows')->color('primary'),            Stat::make('Money · Swiftforge', (string) SubcontractorTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Jakarta', (string) SubcontractorTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Subcontractor Tracker', (string) SubcontractorTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swiftforge', (string) SubcontractorTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'IDR') . ' · live diary rows')->color('primary'),
        ];
    }
}

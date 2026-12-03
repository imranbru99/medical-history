<?php

namespace App\Filament\DeskWidgets;

use App\Models\MedicalHistoryRecord;
use App\Models\MedicalHistoryParty;
use App\Models\MedicalHistoryCash;
use App\Models\MedicalHistoryCrew;
use App\Models\MedicalHistorySupply;
use App\Models\MedicalHistoryDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Medical History', (string) MedicalHistoryRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Medical History', (string) MedicalHistoryParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbusyard', (string) MedicalHistoryCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) MedicalHistoryCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Medical History', (string) MedicalHistorySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbusyard', (string) MedicalHistoryDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}

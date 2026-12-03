<?php

namespace App\Filament\DeskWidgets;

use App\Models\AuditLogEducationRecord;
use App\Models\AuditLogEducationParty;
use App\Models\AuditLogEducationCash;
use App\Models\AuditLogEducationCrew;
use App\Models\AuditLogEducationSupply;
use App\Models\AuditLogEducationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Audit Log Education', (string) AuditLogEducationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Audit Log Education', (string) AuditLogEducationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Juniperroom', (string) AuditLogEducationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lisbon', (string) AuditLogEducationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Audit Log Education', (string) AuditLogEducationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Juniperroom', (string) AuditLogEducationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}

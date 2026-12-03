<?php

namespace App\Filament\DeskWidgets;

use App\Models\InvoiceTransportRecord;
use App\Models\InvoiceTransportParty;
use App\Models\InvoiceTransportCash;
use App\Models\InvoiceTransportCrew;
use App\Models\InvoiceTransportSupply;
use App\Models\InvoiceTransportDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Invoice Transport', (string) InvoiceTransportRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Invoice Transport', (string) InvoiceTransportParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live party rows')->color('primary'),            Stat::make('Money · Riverline', (string) InvoiceTransportCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dhaka', (string) InvoiceTransportCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Invoice Transport', (string) InvoiceTransportSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Riverline', (string) InvoiceTransportDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live diary rows')->color('primary'),
        ];
    }
}

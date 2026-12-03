<?php

namespace App\Filament\DeskWidgets;

use App\Models\HotelChainExtraRecord;
use App\Models\HotelChainExtraParty;
use App\Models\HotelChainExtraCash;
use App\Models\HotelChainExtraCrew;
use App\Models\HotelChainExtraSupply;
use App\Models\HotelChainExtraDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Hotel Chain Extra', (string) HotelChainExtraRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Hotel Chain Extra', (string) HotelChainExtraParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowhall', (string) HotelChainExtraCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) HotelChainExtraCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Hotel Chain Extra', (string) HotelChainExtraSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowhall', (string) HotelChainExtraDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}

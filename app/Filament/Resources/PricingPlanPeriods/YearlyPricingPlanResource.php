<?php

namespace App\Filament\Resources\PricingPlanPeriods;

use App\Filament\Resources\PricingPlanPeriods\Pages\ListYearlyPricingPlans;
use App\Filament\Resources\PricingPlanPeriods\Pages\EditYearlyPricingPlan;
use App\Filament\Resources\PricingPlanPeriods\Pages\ViewYearlyPricingPlan;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class YearlyPricingPlanResource extends PricingPlanPeriodResource
{
    protected static ?string $slug = 'yearly-pricing-plans';

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel =
        'Paket Harga Tahunan';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Paket Tahunan';

    protected static ?string $pluralModelLabel =
        'Paket Harga Tahunan';

    public static function getEloquentQuery(): Builder
    {
        return \App\Models\PricingPlanPeriod::query()
            ->where('period', 'yearly');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListYearlyPricingPlans::route('/'),
            'view' => ViewYearlyPricingPlan::route('/{record}'),
            'edit' => EditYearlyPricingPlan::route('/{record}/edit'),
        ];
    }
}
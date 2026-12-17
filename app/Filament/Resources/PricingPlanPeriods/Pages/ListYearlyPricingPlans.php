<?php

namespace App\Filament\Resources\PricingPlanPeriods\Pages;

use App\Filament\Resources\PricingPlanPeriods\YearlyPricingPlanResource;
use Filament\Resources\Pages\ListRecords;

class ListYearlyPricingPlans extends ListRecords
{
    protected static string $resource =
        YearlyPricingPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
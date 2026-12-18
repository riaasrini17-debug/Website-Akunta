<?php

namespace App\Filament\Resources\PricingPlanPeriods\Pages;

use App\Filament\Resources\PricingPlanPeriods\PricingPlanPeriodResource;
use Filament\Resources\Pages\ListRecords;

class ListPricingPlanPeriods extends ListRecords
{
    protected static string $resource =
        PricingPlanPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
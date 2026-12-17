<?php

namespace App\Filament\Resources\PricingPlanPeriods\Pages;

use App\Filament\Resources\PricingPlanPeriods\YearlyPricingPlanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewYearlyPricingPlan extends ViewRecord
{
    protected static string $resource =
        YearlyPricingPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
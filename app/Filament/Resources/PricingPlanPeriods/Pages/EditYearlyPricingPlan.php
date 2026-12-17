<?php

namespace App\Filament\Resources\PricingPlanPeriods\Pages;

use App\Filament\Resources\PricingPlanPeriods\YearlyPricingPlanResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditYearlyPricingPlan extends EditRecord
{
    protected static string $resource =
        YearlyPricingPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
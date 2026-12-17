<?php

namespace App\Filament\Resources\PricingPlanPeriods\Pages;

use App\Filament\Resources\PricingPlanPeriods\PricingPlanPeriodResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPricingPlanPeriod extends EditRecord
{
    protected static string $resource =
        PricingPlanPeriodResource::class;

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
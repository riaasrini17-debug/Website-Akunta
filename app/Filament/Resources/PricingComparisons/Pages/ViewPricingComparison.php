<?php

namespace App\Filament\Resources\PricingComparisons\Pages;

use App\Filament\Resources\PricingComparisons\PricingComparisonResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPricingComparison extends ViewRecord
{
    protected static string $resource = PricingComparisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

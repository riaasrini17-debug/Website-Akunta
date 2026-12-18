<?php

namespace App\Filament\Resources\PricingComparisons\Pages;

use App\Filament\Resources\PricingComparisons\PricingComparisonResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePricingComparison extends CreateRecord
{
    protected static string $resource =
        PricingComparisonResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
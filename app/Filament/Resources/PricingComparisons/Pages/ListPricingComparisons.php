<?php

namespace App\Filament\Resources\PricingComparisons\Pages;

use App\Filament\Resources\PricingComparisons\PricingComparisonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPricingComparisons extends ListRecords
{
    protected static string $resource = PricingComparisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\PricingComparisons\Pages;

use App\Filament\Resources\PricingComparisons\PricingComparisonResource;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPricingComparison extends EditRecord
{
    protected static string $resource =
        PricingComparisonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
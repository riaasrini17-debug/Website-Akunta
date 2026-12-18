<?php

namespace App\Filament\Resources\FeatureCategories\Pages;

use App\Filament\Resources\FeatureCategories\FeatureCategoryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFeatureCategory extends ViewRecord
{
    protected static string $resource = FeatureCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

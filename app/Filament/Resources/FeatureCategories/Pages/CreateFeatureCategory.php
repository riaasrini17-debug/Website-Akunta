<?php

namespace App\Filament\Resources\FeatureCategories\Pages;

use App\Filament\Resources\FeatureCategories\FeatureCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFeatureCategory extends CreateRecord
{
    protected static string $resource =
        FeatureCategoryResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
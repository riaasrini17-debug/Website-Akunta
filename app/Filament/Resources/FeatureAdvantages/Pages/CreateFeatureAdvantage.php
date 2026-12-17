<?php

namespace App\Filament\Resources\FeatureAdvantages\Pages;

use App\Filament\Resources\FeatureAdvantages\FeatureAdvantageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFeatureAdvantage extends CreateRecord
{
    protected static string $resource =
        FeatureAdvantageResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
<?php

namespace App\Filament\Resources\FeatureSettings\Pages;

use App\Filament\Resources\FeatureSettings\FeatureSettingResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFeatureSetting extends ViewRecord
{
    protected static string $resource = FeatureSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

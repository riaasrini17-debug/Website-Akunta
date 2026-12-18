<?php

namespace App\Filament\Resources\FeatureAdvantages\Pages;

use App\Filament\Resources\FeatureAdvantages\FeatureAdvantageResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFeatureAdvantage extends ViewRecord
{
    protected static string $resource = FeatureAdvantageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

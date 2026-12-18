<?php

namespace App\Filament\Resources\FeatureAdvantages\Pages;

use App\Filament\Resources\FeatureAdvantages\FeatureAdvantageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFeatureAdvantages extends ListRecords
{
    protected static string $resource = FeatureAdvantageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

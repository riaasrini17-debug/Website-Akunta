<?php

namespace App\Filament\Resources\FeatureAdvantages\Pages;

use App\Filament\Resources\FeatureAdvantages\FeatureAdvantageResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFeatureAdvantage extends EditRecord
{
    protected static string $resource =
        FeatureAdvantageResource::class;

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
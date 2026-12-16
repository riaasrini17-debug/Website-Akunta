<?php

namespace App\Filament\Resources\CompanyValues\Pages;

use App\Filament\Resources\CompanyValues\CompanyValueResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCompanyValue extends ViewRecord
{
    protected static string $resource = CompanyValueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

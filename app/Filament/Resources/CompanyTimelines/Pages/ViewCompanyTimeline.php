<?php

namespace App\Filament\Resources\CompanyTimelines\Pages;

use App\Filament\Resources\CompanyTimelines\CompanyTimelineResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCompanyTimeline extends ViewRecord
{
    protected static string $resource = CompanyTimelineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\CompanyTimelines\Pages;

use App\Filament\Resources\CompanyTimelines\CompanyTimelineResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompanyTimelines extends ListRecords
{
    protected static string $resource = CompanyTimelineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

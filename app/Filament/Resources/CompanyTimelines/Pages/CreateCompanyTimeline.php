<?php

namespace App\Filament\Resources\CompanyTimelines\Pages;

use App\Filament\Resources\CompanyTimelines\CompanyTimelineResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCompanyTimeline extends CreateRecord
{
    protected static string $resource = CompanyTimelineResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
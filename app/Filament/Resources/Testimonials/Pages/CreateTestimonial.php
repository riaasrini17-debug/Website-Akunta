<?php

namespace App\Filament\Resources\Testimonials\Pages;

use App\Filament\Resources\Testimonials\TestimonialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTestimonial extends CreateRecord
{
    protected static string $resource =
        TestimonialResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['image'] = $data['new_image'] ?? null;

        unset($data['new_image']);

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
<?php

namespace App\Filament\Resources\ProductFeatures\Pages;

use App\Filament\Resources\ProductFeatures\ProductFeatureResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditProductFeature extends EditRecord
{
    protected static string $resource =
        ProductFeatureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['image'] = filled($data['new_image'] ?? null)
            ? $data['new_image']
            : $this->record->image;

        $data['detail_image'] = filled($data['new_detail_image'] ?? null)
            ? $data['new_detail_image']
            : $this->record->detail_image;

        $data['featured_image'] = filled($data['new_featured_image'] ?? null)
            ? $data['new_featured_image']
            : $this->record->featured_image;

        $data['detail_sections'] = array_replace(
            $this->record->detail_sections ?? [],
            $data['detail_sections'] ?? []
        );

        unset(
            $data['new_image'],
            $data['new_detail_image'],
            $data['new_featured_image']
        );

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
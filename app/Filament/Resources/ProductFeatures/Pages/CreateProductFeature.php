<?php

namespace App\Filament\Resources\ProductFeatures\Pages;

use App\Filament\Resources\ProductFeatures\ProductFeatureResource;
use App\Models\ProductFeature;
use Filament\Resources\Pages\CreateRecord;

class CreateProductFeature extends CreateRecord
{
    protected static string $resource =
        ProductFeatureResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['image'] = $data['new_image'] ?? null;

        $data['detail_image'] =
            $data['new_detail_image'] ?? $data['image'];

        $data['featured_image'] =
            $data['new_featured_image'] ?? $data['image'];

        $data['featured_sort_order'] =
            $data['featured_sort_order']
            ?? (ProductFeature::max('featured_sort_order') + 1);

        $data['detail_sections'] = array_replace(
            [
                'bullets' => [],
                'modules' => [],
                'color' => 'orange',
                'catalog_class' => 'orange',
                'catalog_id' => $data['slug'],
            ],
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
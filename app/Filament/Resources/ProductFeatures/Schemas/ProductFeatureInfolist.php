<?php

namespace App\Filament\Resources\ProductFeatures\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProductFeatureInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('feature_category_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('slug'),
                TextEntry::make('description')
                    ->columnSpanFull(),
                TextEntry::make('icon'),
                TextEntry::make('icon_color'),
                TextEntry::make('icon_background'),
                ImageEntry::make('image')
                    ->placeholder('-'),
                TextEntry::make('featured_title')
                    ->placeholder('-'),
                TextEntry::make('featured_description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                ImageEntry::make('featured_image')
                    ->placeholder('-'),
                TextEntry::make('detail_title')
                    ->placeholder('-'),
                TextEntry::make('detail_description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                ImageEntry::make('detail_image')
                    ->placeholder('-'),
                TextEntry::make('sort_order')
                    ->numeric(),
                TextEntry::make('featured_sort_order')
                    ->numeric(),
                IconEntry::make('is_active')
                    ->boolean(),
                IconEntry::make('show_on_catalog')
                    ->boolean(),
                IconEntry::make('show_on_featured')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}

<?php

namespace App\Filament\Resources\PricingPlanPeriods\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PricingPlanPeriodInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('pricing_plan_id')
                    ->numeric(),
                TextEntry::make('period')
                    ->badge(),
                TextEntry::make('name'),
                TextEntry::make('description')
                    ->columnSpanFull(),
                TextEntry::make('price')
                    ->money()
                    ->placeholder('-'),
                IconEntry::make('is_custom_price')
                    ->boolean(),
                TextEntry::make('custom_price_text'),
                TextEntry::make('icon'),
                TextEntry::make('icon_color'),
                TextEntry::make('icon_background'),
                IconEntry::make('is_popular')
                    ->boolean(),
                TextEntry::make('popular_label'),
                TextEntry::make('button_text'),
                TextEntry::make('whatsapp_message')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('sort_order')
                    ->numeric(),
                IconEntry::make('is_active')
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

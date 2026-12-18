<?php

namespace App\Filament\Resources\CompanyTimelines\Schemas;

use App\Models\CompanyTimeline;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CompanyTimelineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('year')
                    ->label('Tahun')
                    ->numeric()
                    ->integer()
                    ->minValue(1900)
                    ->maxValue(9999)
                    ->required(),

                TextInput::make('title')
                    ->label('Judul Perjalanan')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                TextInput::make('sort_order')
                    ->label('Urutan')
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->default(fn () => CompanyTimeline::max('sort_order') + 1)
                    ->required(),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true)
                    ->helperText('Aktifkan untuk menampilkan data di website.'),

            ]);
    }
}
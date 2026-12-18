<?php

namespace App\Filament\Resources\FeatureAdvantages\Schemas;

use App\Models\FeatureAdvantage;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeatureAdvantageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Keunggulan')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Keunggulan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                Section::make('Pengaturan Ikon')
                    ->schema([

                        TextInput::make('icon')
                            ->label('Bootstrap Icon')
                            ->required()
                            ->default('bi-star-fill')
                            ->maxLength(100)
                            ->regex('/^bi-[a-z0-9-]+$/')
                            ->helperText('Contoh: bi-shield-check')
                            ->columnSpanFull(),

                        ColorPicker::make('icon_color')
                            ->label('Warna Ikon')
                            ->required()
                            ->default('#FF4B12')
                            ->regex('/^#[0-9A-Fa-f]{6}$/'),

                        ColorPicker::make('icon_background')
                            ->label('Warna Background Ikon')
                            ->required()
                            ->default('#FFF1E8')
                            ->regex('/^#[0-9A-Fa-f]{6}$/'),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Pengaturan Tampilan')
                    ->schema([

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required()
                            ->default(
                                fn () => FeatureAdvantage::max('sort_order') + 1
                            ),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->helperText(
                                'Tampilkan keunggulan ini pada website.'
                            ),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
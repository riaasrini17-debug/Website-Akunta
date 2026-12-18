<?php

namespace App\Filament\Resources\FeatureSettings\Schemas;

use App\Models\FeatureSetting;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class FeatureSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Pengaturan')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Pengaturan')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                function (
                                    Set $set,
                                    ?string $state,
                                    string $operation
                                ): void {
                                    if ($operation === 'create') {
                                        $set(
                                            'slug',
                                            Str::slug($state ?? '')
                                        );
                                    }
                                }
                            ),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/'),

                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Pengaturan Ikon')
                    ->schema([

                        TextInput::make('icon')
                            ->label('Bootstrap Icon')
                            ->required()
                            ->default('bi-gear-fill')
                            ->maxLength(100)
                            ->regex('/^bi-[a-z0-9-]+$/')
                            ->helperText('Contoh: bi-building')
                            ->columnSpanFull(),

                        ColorPicker::make('icon_color')
                            ->label('Warna Ikon')
                            ->required()
                            ->default('#2563EB'),

                        ColorPicker::make('icon_background')
                            ->label('Warna Background Ikon')
                            ->required()
                            ->default('#EFF6FF'),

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
                                fn () =>
                                    FeatureSetting::max('sort_order') + 1
                            ),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->helperText(
                                'Tampilkan pengaturan ini pada website.'
                            ),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
<?php

namespace App\Filament\Resources\PricingComparisons\Schemas;

use App\Models\PricingComparison;
use App\Models\PricingPlan;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PricingComparisonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Fitur')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Fitur')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                Section::make('Perbandingan Paket')
                    ->description(
                        'Tentukan ketersediaan fitur untuk setiap paket.'
                    )
                    ->schema([

                        Repeater::make('values')
                            ->label('Paket Harga')
                            ->relationship('values')

                            ->schema([

                                Select::make('pricing_plan_id')
                                    ->label('Nama Paket')
                                    ->options(
                                        fn () => PricingPlan::query()
                                            ->orderBy('sort_order')
                                            ->pluck('short_name', 'id')
                                            ->all()
                                    )
                                    ->required()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                Select::make('value_type')
                                    ->label('Ketersediaan')
                                    ->options([
                                        'available' => 'Tersedia',
                                        'unavailable' => 'Tidak Tersedia',
                                        'text' => 'Keterangan Khusus',
                                    ])
                                    ->default('available')
                                    ->required()
                                    ->live(),

                                TextInput::make('value_text')
                                    ->label('Keterangan')
                                    ->placeholder('Contoh: Maks. 5 pengguna')
                                    ->maxLength(255)
                                    ->visible(
                                        fn (Get $get): bool =>
                                            $get('value_type') === 'text'
                                    )
                                    ->required(
                                        fn (Get $get): bool =>
                                            $get('value_type') === 'text'
                                    )
                                    ->columnSpanFull(),

                            ])

                            ->columns(2)
                            ->defaultItems(0)
                            ->addActionLabel('Tambah Paket')
                            ->reorderable(false)
                            ->columnSpanFull(),

                    ])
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
                                    PricingComparison::max('sort_order') + 1
                            ),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->helperText(
                                'Tampilkan fitur pada tabel perbandingan website.'
                            ),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
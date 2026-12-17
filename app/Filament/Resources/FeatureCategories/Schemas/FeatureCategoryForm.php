<?php

namespace App\Filament\Resources\FeatureCategories\Schemas;

use App\Models\FeatureCategory;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Checkbox;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class FeatureCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Kategori')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Kategori')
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
                                        $set('slug', Str::slug($state ?? ''));
                                    }
                                }
                            ),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                            ->helperText(
                                'Identitas unik untuk filter kategori.'
                            ),

                        TextInput::make('icon')
                            ->label('Ikon')
                            ->required()
                            ->default('bi-grid')
                            ->maxLength(100)
                            ->regex('/^bi-[a-z0-9-]+$/')
                            ->helperText(
                                'Contoh: bi-wallet2, bi-bank, bi-cart.'
                            ),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->default(
                                fn () => FeatureCategory::max('sort_order') + 1
                            )
                            ->required(),

                        Checkbox::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->helperText(
                                'Tampilkan kategori pada halaman Produk & Fitur.'
                            )
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
<?php

namespace App\Filament\Resources\FaqCategories\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class FaqCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Kategori FAQ')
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
                                ) {
                                    if ($operation === 'create') {
                                        $set('slug', Str::slug($state ?? ''));
                                    }
                                }
                            ),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true),

                        TextInput::make('icon')
                            ->label('Ikon')
                            ->default('bi-question-circle')
                            ->helperText('Gunakan nama ikon Bootstrap Icons.'),

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->default(0),

                        Checkbox::make('is_active')
                            ->label('Aktifkan Kategori')
                            ->default(true),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
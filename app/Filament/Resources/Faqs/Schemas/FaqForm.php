<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi FAQ')
                    ->schema([

                        Select::make('faq_category_id')
                            ->label('Kategori FAQ')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->default(0),

                        TextInput::make('question')
                            ->label('Pertanyaan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('answer')
                            ->label('Jawaban')
                            ->required()
                            ->rows(5)
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Pengaturan Publikasi')
                    ->schema([

                        Checkbox::make('is_active')
                            ->label('Aktifkan FAQ')
                            ->default(true),

                        Checkbox::make('show_on_faq')
                            ->label('Tampilkan di Halaman FAQ')
                            ->default(true),

                        Checkbox::make('show_on_home')
                            ->label('Tampilkan di Home')
                            ->default(false),

                        Checkbox::make('show_on_pricing')
                            ->label('Tampilkan di Halaman Harga')
                            ->default(false),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
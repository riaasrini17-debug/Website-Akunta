<?php

namespace App\Filament\Resources\PricingPlanPeriods\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PricingPlanPeriodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Paket')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Paket')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Deskripsi Paket')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                Section::make('Pengaturan Harga')
                    ->schema([

                        Toggle::make('is_custom_price')
                            ->label('Harga Khusus / Hubungi Kami')
                            ->default(false)
                            ->live()
                            ->columnSpanFull(),

                        TextInput::make('price')
                            ->label('Nominal Harga')
                            ->prefix('Rp')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->required(
                                fn (Get $get): bool =>
                                    !$get('is_custom_price')
                            )
                            ->visible(
                                fn (Get $get): bool =>
                                    !$get('is_custom_price')
                            )
                            ->columnSpanFull(),

                        TextInput::make('custom_price_text')
                            ->label('Teks Harga Khusus')
                            ->default('Hubungi Kami')
                            ->required(
                                fn (Get $get): bool =>
                                    (bool) $get('is_custom_price')
                            )
                            ->visible(
                                fn (Get $get): bool =>
                                    (bool) $get('is_custom_price')
                            )
                            ->maxLength(255)
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                Section::make('Fasilitas Paket')
                    ->description(
                        'Kelola daftar fasilitas yang diperoleh pelanggan.'
                    )
                    ->schema([

                        Repeater::make('features')
                            ->label('Daftar Fasilitas')
                            ->simple(
                                TextInput::make('feature')
                                    ->required()
                                    ->maxLength(255)
                            )
                            ->defaultItems(0)
                            ->addActionLabel('Tambah Fasilitas')
                            ->reorderable()
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                Section::make('Pengaturan Ikon')
                    ->schema([

                        TextInput::make('icon')
                            ->label('Bootstrap Icon')
                            ->required()
                            ->regex('/^bi-[a-z0-9-]+$/')
                            ->helperText('Contoh: bi-shop')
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

                Section::make('Tombol Pembelian')
                    ->schema([

                        TextInput::make('button_text')
                            ->label('Teks Tombol')
                            ->required()
                            ->maxLength(255)
                            ->default('Pilih Paket')
                            ->columnSpanFull(),

                        Textarea::make('whatsapp_message')
                            ->label('Pesan WhatsApp')
                            ->rows(4)
                            ->required()
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                Section::make('Pengaturan Tampilan')
                    ->schema([

                        Toggle::make('is_popular')
                            ->label('Paket Populer')
                            ->default(false)
                            ->live(),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),

                        TextInput::make('popular_label')
                            ->label('Label Paket Populer')
                            ->default('Paling Populer')
                            ->maxLength(255)
                            ->visible(
                                fn (Get $get): bool =>
                                    (bool) $get('is_popular')
                            )
                            ->required(
                                fn (Get $get): bool =>
                                    (bool) $get('is_popular')
                            ),

                        TextInput::make('sort_order')
                            ->label('Urutan Paket')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
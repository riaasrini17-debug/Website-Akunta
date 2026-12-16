<?php

namespace App\Filament\Resources\Clients\Schemas;

use App\Models\Client;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Klien')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Klien')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('category')
                            ->label('Kategori Bisnis')
                            ->maxLength(255),

                        FileUpload::make('logo')
                            ->label('Logo Perusahaan')
                            ->image()
                            ->disk('public')
                            ->directory('clients')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->maxSize(5120)
                            ->imagePreviewHeight('150')
                            ->required(fn (string $operation): bool =>
                                $operation === 'create'
                            )
                            ->columnSpanFull()
                            ->helperText(
                                'Maksimal 5 MB. Saat edit, kosongkan jika tidak ingin mengganti logo lama.'
                            ),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Pengaturan Tampilan')
                    ->description(
                        'Tentukan halaman yang menampilkan logo klien.'
                    )
                    ->schema([

                        TextInput::make('sort_order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->default(fn () => Client::max('sort_order') + 1)
                            ->required()
                            ->columnSpanFull(),

                        Checkbox::make('show_on_home')
                            ->label('Tampilkan di Home')
                            ->default(true),

                        Checkbox::make('show_on_portfolio')
                            ->label('Tampilkan di Portofolio')
                            ->default(true),

                        Checkbox::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->helperText(
                                'Nonaktifkan untuk menyembunyikan klien dari seluruh website.'
                            )
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
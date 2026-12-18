<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengirim')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('email')
                            ->label('Email')
                            ->disabled()
                            ->dehydrated(false),

                        Select::make('business_type')
                            ->label('Bidang Perusahaan')
                            ->options([
                                'umkm' => 'UMKM',
                                'retail' => 'Retail',
                                'jasa' => 'Jasa & Profesional',
                                'lainnya' => 'Lainnya',
                            ])
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->disabled()
                            ->dehydrated(false),

                        Textarea::make('message')
                            ->label('Isi Pesan')
                            ->rows(5)
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Pengelolaan Pesan')
                    ->schema([
                        Select::make('status')
                            ->label('Status Pesan')
                            ->options([
                                'baru' => 'Baru',
                                'dibaca' => 'Dibaca',
                                'selesai' => 'Selesai',
                            ])
                            ->required()
                            ->native(false),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
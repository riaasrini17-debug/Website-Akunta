<?php

namespace App\Filament\Resources\DemoRequests\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class DemoRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Pemohon')
                    ->disabled(),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->disabled(),

                TextInput::make('company')
                    ->label('Bidang / Nama Perusahaan')
                    ->disabled(),

                TextInput::make('package')
                    ->label('Jenis Paket')
                    ->disabled(),

                TextInput::make('phone')
                    ->label('No. Telepon')
                    ->tel()
                    ->disabled(),

                Select::make('status')
                    ->label('Status Pengajuan')
                    ->options([
                        'Menunggu' => 'Menunggu',
                        'Diproses' => 'Diproses',
                        'Selesai' => 'Selesai',
                    ])
                    ->default('Menunggu')
                    ->required()
                    ->native(false),
            ])
            ->columns(2);
    }
}
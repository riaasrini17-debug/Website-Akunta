<?php

namespace App\Filament\Resources\Clients\Schemas;

use App\Models\Client;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ClientInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                ImageEntry::make('logo')
                    ->label('Logo Perusahaan')
                    ->getStateUsing(fn (Client $record) =>
                        str_starts_with($record->logo, 'assets/')
                            ? asset($record->logo)
                            : asset('storage/' . $record->logo)
                    )
                    ->imageHeight(120)
                    ->columnSpanFull(),

                TextEntry::make('name')
                    ->label('Nama Klien'),

                TextEntry::make('category')
                    ->label('Kategori')
                    ->placeholder('-'),

                TextEntry::make('sort_order')
                    ->label('Urutan Tampilan'),

                IconEntry::make('is_active')
                    ->label('Status Aktif')
                    ->boolean(),

                IconEntry::make('show_on_home')
                    ->label('Tampilkan di Home')
                    ->boolean(),

                IconEntry::make('show_on_portfolio')
                    ->label('Tampilkan di Portofolio')
                    ->boolean(),

                TextEntry::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime(),

                TextEntry::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime(),

            ]);
    }
}
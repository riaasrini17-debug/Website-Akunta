<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengirim')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama Lengkap'),

                        TextEntry::make('email')
                            ->label('Email')
                            ->copyable(),

                        TextEntry::make('phone')
                            ->label('Nomor Telepon')
                            ->copyable(),

                        TextEntry::make('business_type')
                            ->label('Bidang Perusahaan')
                            ->formatStateUsing(fn ($state) => match ($state) {
                                'umkm' => 'UMKM',
                                'retail' => 'Retail',
                                'jasa' => 'Jasa & Profesional',
                                'lainnya' => 'Lainnya',
                                default => '-',
                            })
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Isi Pesan')
                    ->schema([
                        TextEntry::make('message')
                            ->label('Pesan Pengunjung')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Informasi Pesan')
                    ->schema([
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn ($state) => ucfirst($state))
                            ->color(fn ($state) => match ($state) {
                                'baru' => 'warning',
                                'dibaca' => 'info',
                                'selesai' => 'success',
                                default => 'gray',
                            }),

                        TextEntry::make('created_at')
                            ->label('Tanggal Masuk')
                            ->dateTime('d M Y, H:i', timezone: 'Asia/Makassar'),

                        TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d M Y, H:i', timezone: 'Asia/Makassar'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Pengirim')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('business_type')
                    ->label('Bidang Perusahaan')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'umkm' => 'UMKM',
                        'retail' => 'Retail',
                        'jasa' => 'Jasa & Profesional',
                        'lainnya' => 'Lainnya',
                        default => '-',
                    })
                    ->placeholder('-'),

                TextColumn::make('phone')
                    ->label('No. Telepon')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('message')
                    ->label('Pesan')
                    ->limit(40)
                    ->searchable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => ucfirst($state))
                    ->color(fn ($state) => match ($state) {
                        'baru' => 'warning',
                        'dibaca' => 'info',
                        'selesai' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Tanggal Masuk')
                    ->dateTime('d M Y, H:i', timezone: 'Asia/Makassar')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pesan')
                    ->options([
                        'baru' => 'Baru',
                        'dibaca' => 'Dibaca',
                        'selesai' => 'Selesai',
                    ]),

                SelectFilter::make('business_type')
                    ->label('Bidang Perusahaan')
                    ->options([
                        'umkm' => 'UMKM',
                        'retail' => 'Retail',
                        'jasa' => 'Jasa & Profesional',
                        'lainnya' => 'Lainnya',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat'),

                EditAction::make()
                    ->label('Ubah Status'),

                DeleteAction::make()
                    ->label('Hapus'),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum ada pesan masuk')
            ->emptyStateDescription(
                'Pesan dari pengunjung website akan muncul di sini.'
            );
    }
}
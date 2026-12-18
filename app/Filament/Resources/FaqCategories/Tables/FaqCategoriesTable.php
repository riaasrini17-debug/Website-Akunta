<?php

namespace App\Filament\Resources\FaqCategories\Tables;

use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;

class FaqCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter()
                    ->width('70px'),

                ViewColumn::make('icon')
                    ->label('Ikon')
                    ->view('filament.tables.columns.feature-icon')
                    ->alignCenter(),

                TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->weight('bold')
                    ->color('primary')
                    ->searchable(),

                TextColumn::make('faqs_count')
                    ->counts('faqs')
                    ->label('Jumlah FAQ')
                    ->alignCenter(),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state) => $state ? 'Aktif' : 'Nonaktif'
                    )
                    ->color(
                        fn ($state) => $state ? 'success' : 'gray'
                    ),

            ])

            ->recordActions([

                ViewAction::make()
                    ->label('Lihat')
                    ->iconButton()
                    ->color('gray'),

                EditAction::make()
                    ->label('Edit')
                    ->iconButton()
                    ->color('primary'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->iconButton()
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription(
                        'Kategori akan dihapus, tetapi pertanyaan FAQ di dalamnya tetap tersimpan.'
                    ),

            ])

            ->defaultSort('sort_order', 'asc')

            ->reorderable('sort_order')

            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering) => $action
                    ->button()
                    ->label(
                        $isReordering
                            ? 'Selesai Atur Urutan'
                            : 'Atur Urutan'
                    )
                    ->icon('heroicon-o-arrows-up-down')
                    ->color('primary')
            )

            ->searchPlaceholder('Cari kategori...');
    }
}
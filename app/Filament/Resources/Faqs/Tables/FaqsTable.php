<?php

namespace App\Filament\Resources\Faqs\Tables;

use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class FaqsTable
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

                TextColumn::make('question')
                    ->label('Pertanyaan')
                    ->weight('bold')
                    ->color('primary')
                    ->limit(35)
                    ->tooltip(fn ($record) => $record->question)
                    ->searchable(),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('answer')
                    ->label('Jawaban')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->answer)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state) => $state ? 'Aktif' : 'Nonaktif'
                    )
                    ->color(
                        fn ($state) => $state ? 'success' : 'gray'
                    ),

                IconColumn::make('show_on_faq')
                    ->label('FAQ')
                    ->boolean()
                    ->alignCenter(),

                IconColumn::make('show_on_home')
                    ->label('Home')
                    ->boolean()
                    ->alignCenter(),

                IconColumn::make('show_on_pricing')
                    ->label('Harga')
                    ->boolean()
                    ->alignCenter(),

            ])

            ->filters([

                SelectFilter::make('category')
                    ->label('Kategori FAQ')
                    ->relationship('category', 'name'),

                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),

                TernaryFilter::make('show_on_home')
                    ->label('Tampil di Home'),

                TernaryFilter::make('show_on_pricing')
                    ->label('Tampil di Harga'),

                TernaryFilter::make('show_on_faq')
                    ->label('Tampil di FAQ'),

            ])

            ->recordActions([

                ViewAction::make()
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->iconButton(),

                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->color('primary')
                    ->iconButton(),

                DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->iconButton()
                    ->requiresConfirmation()
                    ->modalHeading('Hapus FAQ')
                    ->modalDescription(
                        'Apakah Anda yakin ingin menghapus pertanyaan ini?'
                    )
                    ->modalSubmitActionLabel('Ya, Hapus'),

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

            ->searchPlaceholder('Cari pertanyaan...')
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)
            ->emptyStateHeading('Belum Ada FAQ');
    }
}
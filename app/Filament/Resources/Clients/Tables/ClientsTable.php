<?php

namespace App\Filament\Resources\Clients\Tables;

use App\Models\Client;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ClientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order')
            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering) => $action
                    ->button()
                    ->label($isReordering ? 'Selesai' : 'Atur Urutan')
            )
            ->columns([

                TextColumn::make('sort_order')
                    ->label('No.')
                    ->sortable(),

                ImageColumn::make('logo')
                    ->label('Logo')
                    ->getStateUsing(fn (Client $record) => 
                        str_starts_with($record->logo, 'assets/')
                            ? asset($record->logo)
                            : asset('storage/' . $record->logo)
                    )
                    ->imageWidth(50)
                    ->imageHeight(50),

                TextColumn::make('name')
                    ->label('Nama Klien')
                    ->searchable(),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('show_on_home')
                    ->label('Home')
                    ->boolean(),

                IconColumn::make('show_on_portfolio')
                    ->label('Portofolio')
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),

                TernaryFilter::make('show_on_home')
                    ->label('Tampil di Home'),

                TernaryFilter::make('show_on_portfolio')
                    ->label('Tampil di Portofolio'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
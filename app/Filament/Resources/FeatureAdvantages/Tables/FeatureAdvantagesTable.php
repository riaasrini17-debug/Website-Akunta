<?php

namespace App\Filament\Resources\FeatureAdvantages\Tables;

use App\Models\FeatureAdvantage;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class FeatureAdvantagesTable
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

                TextColumn::make('icon')
                    ->label('Ikon')
                    ->formatStateUsing(
                        function ($state, FeatureAdvantage $record) {

                            $color = preg_match(
                                '/^#[0-9A-Fa-f]{6}$/',
                                $record->icon_color ?? ''
                            )
                                ? $record->icon_color
                                : '#FF4B12';

                            $background = preg_match(
                                '/^#[0-9A-Fa-f]{6}$/',
                                $record->icon_background ?? ''
                            )
                                ? $record->icon_background
                                : '#FFF1E8';

                            return new HtmlString(
                                '<span style="
                                    display:inline-flex;
                                    align-items:center;
                                    justify-content:center;
                                    width:40px;
                                    height:40px;
                                    border-radius:50%;
                                    background:' . e($background) . ';
                                    color:' . e($color) . ';
                                    font-size:20px;
                                ">
                                    <i class="bi ' . e($state) . '"></i>
                                </span>'
                            );
                        }
                    ),

                TextColumn::make('name')
                    ->label('Nama Keunggulan')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(55)
                    ->wrap()
                    ->searchable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

            ])

            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])

            ->recordActions([
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->paginated([5, 10, 25, 50])
            ->defaultPaginationPageOption(10);
    }
}
<?php

namespace App\Filament\Resources\ProductFeatures\Tables;

use App\Models\ProductFeature;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class ProductFeaturesTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->defaultSort('sort_order', 'asc')

            ->reorderable('sort_order')

            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering) => $action
                    ->button()
                    ->label(
                        $isReordering
                            ? 'Selesai'
                            : 'Atur Urutan'
                    )
            )

            ->columns([

                TextColumn::make('sort_order')
                    ->label('No.')
                    ->sortable(),

                TextColumn::make('icon')
                    ->label('Ikon')
                    ->formatStateUsing(
                        function ($state, ProductFeature $record) {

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

                ImageColumn::make('image')
                    ->label('Gambar')
                    ->state(function (ProductFeature $record) {

                        if (blank($record->image)) {
                            return null;
                        }

                        $image = $record->image;

                        if (str_starts_with($image, 'assets/')) {
                            return asset($image);
                        }

                        if (str_starts_with($image, 'storage/')) {
                            return asset($image);
                        }

                        return asset('storage/' . $image);
                    })
                    ->width(85)
                    ->height(55)
                    ->extraImgAttributes([
                        'style' => 'object-fit:contain;',
                    ]),

                TextColumn::make('name')
                    ->label('Nama Fitur')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->placeholder('Tanpa kategori')
                    ->searchable(),

                IconColumn::make('show_on_catalog')
                    ->label('Katalog')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('show_on_featured')
                    ->label('Unggulan')
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(45)
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

            ])

            ->filters([

                SelectFilter::make('feature_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),

                TernaryFilter::make('show_on_catalog')
                    ->label('Tampil di Katalog'),

                TernaryFilter::make('show_on_featured')
                    ->label('Tampil di Fitur Unggulan'),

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
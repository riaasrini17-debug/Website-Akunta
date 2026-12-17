<?php

namespace App\Filament\Resources\PricingPlanPeriods\Tables;

use App\Models\PricingPlanPeriod;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class PricingPlanPeriodsTable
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
                        function ($state, PricingPlanPeriod $record) {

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
                    ->label('Nama Paket')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('display_price')
                    ->label('Harga')
                    ->state(function (PricingPlanPeriod $record) {

                        if ($record->is_custom_price) {
                            return $record->custom_price_text;
                        }

                        if ($record->price === null) {
                            return 'Belum diatur';
                        }

                        return 'Rp ' . number_format(
                            $record->price, 0, ',', '.'
                        );
                    })
                    ->weight('medium'),

                TextColumn::make('features_count')
                    ->label('Fasilitas')
                    ->state(
                        fn (PricingPlanPeriod $record) =>
                            count($record->features ?? []) . ' fitur'
                    ),

                IconColumn::make('is_popular')
                    ->label('Populer')
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

            ])

            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),

                TernaryFilter::make('is_popular')
                    ->label('Paket Populer'),
            ])

            ->recordActions([
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton(),
            ])

            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(10);
    }
}
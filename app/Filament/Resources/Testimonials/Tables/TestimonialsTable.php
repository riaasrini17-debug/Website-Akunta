<?php

namespace App\Filament\Resources\Testimonials\Tables;

use App\Models\Testimonial;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class TestimonialsTable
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

                ImageColumn::make('image')
                    ->label('Foto')
                    ->state(function (Testimonial $record) {

                        if (!$record->image) {
                            return null;
                        }

                        return str_starts_with($record->image, 'assets/')
                            ? asset($record->image)
                            : asset('storage/' . $record->image);

                    })
                    ->circular()
                    ->imageSize(48),

                TextColumn::make('name')
                    ->label('Nama Klien')
                    ->description(
                        fn (Testimonial $record) => $record->role
                    )
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(
                        fn ($state) => new HtmlString(
                            '<span style="color:#F59E0B;font-size:18px;">'
                            . str_repeat('★', max(0, min(5, (int) $state)))
                            . str_repeat('☆', 5 - max(0, min(5, (int) $state)))
                            . '</span>'
                        )
                    ),

                TextColumn::make('text')
                    ->label('Testimoni')
                    ->limit(50)
                    ->wrap(),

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

                TernaryFilter::make('show_on_portfolio')
                    ->label('Tampil di Portofolio'),

            ])

            ->recordActions([
                ViewAction::make()->iconButton(),
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])

            ->paginated([5, 10, 25, 50])
            ->defaultPaginationPageOption(10);
    }
}
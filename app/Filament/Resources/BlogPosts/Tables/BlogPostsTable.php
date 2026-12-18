<?php

namespace App\Filament\Resources\BlogPosts\Tables;

use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class BlogPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            /* =========================
               TABLE COLUMNS
            ========================= */

            ->columns([

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter()
                    ->width('70px'),

                ViewColumn::make('image')
                    ->label('Gambar')
                    ->view('filament.tables.columns.blog-image')
                    ->alignCenter()
                    ->width('90px'),

                TextColumn::make('title')
                    ->label('Judul Artikel')
                    ->weight('bold')
                    ->color('primary')
                    ->limit(25)
                    ->tooltip(fn ($record) => $record->title)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'published' => 'Terbit',
                        'draft' => 'Draft',
                        'archived' => 'Diarsipkan',
                        default => ucfirst($state ?? ''),
                    })
                    ->color(fn ($state) => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),

                IconColumn::make('show_on_blog')
                    ->label('Blog')
                    ->boolean()
                    ->alignCenter(),

                IconColumn::make('show_on_home')
                    ->label('Home')
                    ->boolean()
                    ->alignCenter(),

                IconColumn::make('show_on_featured')
                    ->label('Unggulan')
                    ->boolean()
                    ->alignCenter(),

                IconColumn::make('is_editor_choice')
                    ->label('Pilihan Editor')
                    ->boolean()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('featured_sort_order')
                    ->label('Urutan Unggulan')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('author_name')
                    ->label('Penulis')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('published_at')
                    ->label('Tanggal Terbit')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('reading_time')
                    ->label('Durasi Baca')
                    ->suffix(' menit')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            /* =========================
               FILTERS
            ========================= */

            ->filters([

                SelectFilter::make('category')
                    ->label('Kategori Artikel')
                    ->relationship('category', 'name'),

                SelectFilter::make('status')
                    ->label('Status Publikasi')
                    ->options([
                        'published' => 'Terbit',
                        'draft' => 'Draft',
                    ]),

                TernaryFilter::make('show_on_home')
                    ->label('Tampil di Home')
                    ->trueLabel('Ditampilkan')
                    ->falseLabel('Disembunyikan'),

                TernaryFilter::make('show_on_blog')
                    ->label('Tampil di Blog')
                    ->trueLabel('Ditampilkan')
                    ->falseLabel('Disembunyikan'),

                TernaryFilter::make('show_on_featured')
                    ->label('Artikel Unggulan')
                    ->trueLabel('Ditampilkan')
                    ->falseLabel('Disembunyikan'),

            ])

            /* =========================
               CRUD ACTIONS
            ========================= */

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
                    ->modalHeading('Hapus Artikel')
                    ->modalDescription(
                        'Apakah Anda yakin ingin menghapus artikel ini?'
                    )
                    ->modalSubmitActionLabel('Ya, Hapus'),

            ])

            /* =========================
               TABLE SETTINGS
            ========================= */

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

            ->searchPlaceholder('Cari artikel...')
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)
            ->emptyStateHeading('Belum Ada Artikel')
            ->emptyStateDescription(
                'Tambahkan artikel untuk ditampilkan pada website Akunta.'
            );
    }
}
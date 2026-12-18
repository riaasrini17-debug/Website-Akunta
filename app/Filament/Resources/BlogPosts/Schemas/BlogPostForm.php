<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use App\Models\BlogPost;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Filament\Schemas\Components\View;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                /* =========================
                   INFORMASI ARTIKEL
                ========================= */

                Section::make('Informasi Artikel')
                    ->schema([

                        Select::make('blog_category_id')
                            ->label('Kategori Artikel')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->placeholder('Pilih kategori'),

                        TextInput::make('title')
                            ->label('Judul Artikel')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                function (
                                    Set $set,
                                    ?string $state,
                                    string $operation
                                ) {
                                    if ($operation === 'create') {
                                        $set('slug', Str::slug($state ?? ''));
                                    }
                                }
                            ),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText(
                                'Alamat URL artikel. Terisi otomatis saat membuat artikel baru.'
                            )
                            ->columnSpanFull(),

                        Textarea::make('excerpt')
                            ->label('Ringkasan Artikel')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                /* =========================
                   GAMBAR ARTIKEL
                ========================= */

                Section::make('Gambar Artikel')
                    ->schema([

                        View::make('filament.forms.blog-image-preview')
                            ->columnSpanFull(),

                        FileUpload::make('image')
                            ->label('Ganti Gambar Artikel')
                            ->image()
                            ->disk('public')
                            ->directory('blog')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'image/jpeg',
                                'image/png',
                                'image/webp',
                            ])
                            ->maxSize(5120)
                            ->imagePreviewHeight('250')
                            ->fetchFileInformation(false)
                            ->afterStateHydrated(
                                fn (FileUpload $component) => $component->state([])
                            )
                            ->saved(fn ($state) => filled($state))
                            ->preventFilePathTampering()
                            ->helperText(
                                'Kosongkan jika tidak ingin mengganti gambar. Maksimal 5 MB.'
                            )
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                /* =========================
                   ISI ARTIKEL
                ========================= */

                Section::make('Isi Artikel')
                    ->description(
                        'Tambahkan bagian artikel sesuai kebutuhan.'
                    )
                    ->schema([

                        Repeater::make('content')
                            ->label('Konten Artikel')
                            ->schema([

                                TextInput::make('heading')
                                    ->label('Judul Konten')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->helperText(
                                        'Tidak perlu mengetik nomor. Nomor akan tampil otomatis di website.'
                                    ),

                                Textarea::make('text')
                                    ->label('Deskripsi Konten')
                                    ->required()
                                    ->rows(5),

                            ])
                            ->columns(1)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Konten')
                            ->itemLabel(
                                fn (array $state): string =>
                                    $state['heading'] ?? 'Konten Baru'
                            )
                            ->reorderable()
                            ->collapsible()
                            ->columnSpanFull(),

                        Textarea::make('quote')
                            ->label('Kutipan Artikel')
                            ->rows(3)
                            ->helperText(
                                'Opsional. Kosongkan jika tidak ada kutipan.'
                            )
                            ->columnSpanFull(),

                        TagsInput::make('tags')
                            ->label('Tag Artikel')
                            ->placeholder('Tambahkan tag')
                            ->helperText(
                                'Ketik tag lalu tekan Enter.'
                            )
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                /* =========================
                   INFORMASI PENULIS
                ========================= */

                Section::make('Informasi Penulis')
                    ->schema([

                        TextInput::make('author_name')
                            ->label('Nama Penulis')
                            ->required()
                            ->default('Akunta Team')
                            ->maxLength(255),

                        TextInput::make('author_description')
                            ->label('Deskripsi Penulis')
                            ->required()
                            ->default('Tim konten dan edukasi Akunta')
                            ->maxLength(255),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                /* =========================
                   PUBLIKASI
                ========================= */

                Section::make('Pengaturan Publikasi')
                    ->schema([

                        Select::make('status')
                            ->label('Status Publikasi')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Terbit',
                            ])
                            ->required()
                            ->default('draft'),

                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->default(now())
                            ->seconds(false),

                        TextInput::make('reading_time')
                            ->label('Durasi Membaca')
                            ->numeric()
                            ->minValue(1)
                            ->required()
                            ->default(5)
                            ->suffix('menit'),

                        TextInput::make('sort_order')
                            ->label('Urutan Artikel')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->default(0),

                        Checkbox::make('show_on_blog')
                            ->label('Tampilkan di Halaman Blog')
                            ->default(true),

                        Checkbox::make('show_on_home')
                            ->label('Tampilkan di Home')
                            ->default(false),

                        Checkbox::make('show_on_featured')
                            ->label('Tampilkan sebagai Artikel Unggulan')
                            ->default(false)
                            ->live(),

                        Checkbox::make('is_editor_choice')
                            ->label('Tandai sebagai Pilihan Editor')
                            ->default(false),

                        TextInput::make('featured_sort_order')
                            ->label('Urutan Artikel Unggulan')
                            ->numeric()
                            ->minValue(0)
                            ->required()
                            ->default(0)
                            ->visible(
                                fn ($get) => $get('show_on_featured')
                            ),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
<?php

namespace App\Filament\Resources\ProductFeatures\Schemas;

use App\Models\ProductFeature;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductFeatureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Tabs::make('Pengelolaan Fitur')
                    ->tabs([

                        // =====================================
                        // TAB 1 - INFORMASI FITUR
                        // =====================================

                        Tab::make('Informasi Fitur')
                            ->icon('heroicon-o-information-circle')
                            ->schema([

                                Section::make('Informasi Utama')
                                    ->schema([

                                        TextInput::make('name')
                                            ->label('Nama Fitur')
                                            ->required()
                                            ->maxLength(255)
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(
                                                function (
                                                    Set $set,
                                                    ?string $state,
                                                    string $operation
                                                ): void {
                                                    if ($operation === 'create') {
                                                        $set(
                                                            'slug',
                                                            Str::slug($state ?? '')
                                                        );
                                                    }
                                                }
                                            ),

                                        Select::make('feature_category_id')
                                            ->label('Kategori Fitur')
                                            ->relationship('category', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->placeholder('Pilih kategori'),

                                        TextInput::make('slug')
                                            ->label('Slug')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(255)
                                            ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                                            ->helperText(
                                                'Identitas URL halaman detail fitur.'
                                            )
                                            ->columnSpanFull(),

                                        Textarea::make('description')
                                            ->label('Deskripsi Singkat')
                                            ->required()
                                            ->rows(4)
                                            ->columnSpanFull(),

                                    ])
                                    ->columns(2)
                                    ->columnSpanFull(),

                                Section::make('Ikon Fitur')
                                    ->schema([

                                        TextInput::make('icon')
                                            ->label('Bootstrap Icon')
                                            ->required()
                                            ->default('bi-grid')
                                            ->maxLength(100)
                                            ->regex('/^bi-[a-z0-9-]+$/')
                                            ->helperText(
                                                'Contoh: bi-house-door-fill'
                                            )
                                            ->columnSpanFull(),

                                        ColorPicker::make('icon_color')
                                            ->label('Warna Ikon')
                                            ->required()
                                            ->default('#FF4B12'),

                                        ColorPicker::make('icon_background')
                                            ->label('Warna Background Ikon')
                                            ->required()
                                            ->default('#FFF1E8'),

                                    ])
                                    ->columns(2)
                                    ->columnSpanFull(),

                                Section::make('Gambar Fitur')
                                    ->description(
                                        'Gambar yang tampil pada kartu katalog.'
                                    )
                                    ->schema([

                                        TextInput::make('image')
                                            ->label('Lokasi Gambar Saat Ini')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->columnSpanFull(),

                                        FileUpload::make('new_image')
                                            ->label('Ganti Gambar Fitur')
                                            ->image()
                                            ->disk('public')
                                            ->directory('product-features')
                                            ->visibility('public')
                                            ->acceptedFileTypes([
                                                'image/jpeg',
                                                'image/png',
                                                'image/webp',
                                            ])
                                            ->maxSize(5120)
                                            ->imagePreviewHeight('200')
                                            ->helperText(
                                                'Kosongkan jika tidak ingin mengganti gambar.'
                                            )
                                            ->columnSpanFull(),

                                    ])
                                    ->columnSpanFull(),

                            ]),

                        // =====================================
                        // TAB 2 - DETAIL FITUR
                        // =====================================

                        Tab::make('Detail Fitur')
                            ->icon('heroicon-o-document-text')
                            ->schema([

                                Section::make('Konten Halaman Detail')
                                    ->description(
                                        'Informasi yang tampil ketika pengunjung menekan Pelajari Lebih Lanjut.'
                                    )
                                    ->schema([

                                        TextInput::make('detail_title')
                                            ->label('Judul Detail')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpanFull(),

                                        Textarea::make('detail_description')
                                            ->label('Deskripsi Detail')
                                            ->required()
                                            ->rows(5)
                                            ->columnSpanFull(),

                                        TextInput::make('detail_image')
                                            ->label('Lokasi Gambar Saat Ini')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->columnSpanFull(),

                                        FileUpload::make('new_detail_image')
                                            ->label('Ganti Gambar Detail')
                                            ->image()
                                            ->disk('public')
                                            ->directory('product-feature-details')
                                            ->visibility('public')
                                            ->acceptedFileTypes([
                                                'image/jpeg',
                                                'image/png',
                                                'image/webp',
                                            ])
                                            ->maxSize(5120)
                                            ->imagePreviewHeight('200')
                                            ->helperText(
                                                'Kosongkan untuk mempertahankan gambar lama.'
                                            )
                                            ->columnSpanFull(),

                                    ])
                                    ->columnSpanFull(),

                                Section::make('Poin Keunggulan')
                                    ->description(
                                        'Tambah, hapus, atau atur urutan poin keunggulan fitur.'
                                    )
                                    ->schema([

                                        Repeater::make('detail_sections.bullets')
                                            ->label('Poin Keunggulan')
                                            ->simple(
                                                TextInput::make('point')
                                                    ->placeholder(
                                                        'Masukkan poin keunggulan'
                                                    )
                                                    ->required()
                                            )
                                            ->defaultItems(0)
                                            ->addActionLabel('Tambah Poin')
                                            ->reorderable()
                                            ->columnSpanFull(),

                                    ])
                                    ->columnSpanFull(),

                                Section::make('Subfitur / Modul')
                                    ->description(
                                        'Kelola kartu modul pada halaman detail fitur.'
                                    )
                                    ->schema([

                                        Repeater::make('detail_sections.modules')
                                            ->label('Daftar Subfitur')
                                            ->schema([

                                                TextInput::make('title')
                                                    ->label('Nama Subfitur')
                                                    ->required()
                                                    ->maxLength(255),

                                                TextInput::make('icon')
                                                    ->label('Bootstrap Icon')
                                                    ->required()
                                                    ->default('bi-grid')
                                                    ->regex('/^bi-[a-z0-9-]+$/'),

                                                Textarea::make('text')
                                                    ->label('Deskripsi Subfitur')
                                                    ->required()
                                                    ->rows(3)
                                                    ->columnSpanFull(),

                                            ])
                                            ->columns(2)
                                            ->defaultItems(0)
                                            ->addActionLabel('Tambah Subfitur')
                                            ->reorderable()
                                            ->collapsible()
                                            ->itemLabel(
                                                fn (array $state): ?string =>
                                                    $state['title'] ?? null
                                            )
                                            ->columnSpanFull(),

                                    ])
                                    ->columnSpanFull(),

                            ]),

                        // =====================================
                        // TAB 3 - PENGATURAN TAMPILAN
                        // =====================================

                        Tab::make('Pengaturan Tampilan')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([

                                Section::make('Status dan Urutan')
                                    ->schema([

                                        TextInput::make('sort_order')
                                            ->label('Urutan Katalog')
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1)
                                            ->required()
                                            ->default(
                                                fn () =>
                                                    ProductFeature::max('sort_order') + 1
                                            ),

                                        Toggle::make('is_active')
                                            ->label('Status Aktif')
                                            ->default(true)
                                            ->helperText(
                                                'Aktifkan fitur pada website.'
                                            ),

                                        Toggle::make('show_on_catalog')
                                            ->label('Tampilkan di Semua Fitur')
                                            ->default(true)
                                            ->helperText(
                                                'Tampilkan kartu pada katalog Produk & Fitur.'
                                            ),

                                        Toggle::make('show_on_featured')
                                            ->label('Tampilkan di Fitur Unggulan')
                                            ->default(false)
                                            ->live()
                                            ->helperText(
                                                'Aktifkan fitur pada slider unggulan.'
                                            ),

                                        Section::make('Konten Fitur Unggulan')
                                            ->description(
                                                'Atur konten yang ditampilkan pada slider website.'
                                            )
                                            ->visible(
                                                fn ($get): bool => (bool) $get('show_on_featured')
                                            )
                                            ->schema([

                                                Textarea::make('featured_title')
                                                    ->label('Judul Slider')
                                                    ->rows(2)
                                                    ->columnSpanFull(),

                                                Textarea::make('featured_description')
                                                    ->label('Deskripsi Slider')
                                                    ->rows(4)
                                                    ->columnSpanFull(),

                                                TextInput::make('featured_sort_order')
                                                    ->label('Urutan Slider')
                                                    ->numeric()
                                                    ->integer()
                                                    ->minValue(0)
                                                    ->default(
                                                        fn () => ProductFeature::max('featured_sort_order') + 1
                                                    ),

                                                TextInput::make('featured_image')
                                                    ->label('Lokasi Gambar Saat Ini')
                                                    ->disabled()
                                                    ->dehydrated(false)
                                                    ->columnSpanFull(),

                                                FileUpload::make('new_featured_image')
                                                    ->label('Ganti Gambar Slider')
                                                    ->image()
                                                    ->disk('public')
                                                    ->directory('product-feature-highlights')
                                                    ->visibility('public')
                                                    ->acceptedFileTypes([
                                                        'image/jpeg',
                                                        'image/png',
                                                        'image/webp',
                                                    ])
                                                    ->maxSize(5120)
                                                    ->imagePreviewHeight('200')
                                                    ->columnSpanFull(),

                                                Repeater::make('featured_points')
                                                    ->label('Poin Keunggulan')
                                                    ->simple(
                                                        TextInput::make('point')
                                                            ->required()
                                                    )
                                                    ->defaultItems(0)
                                                    ->addActionLabel('Tambah Poin')
                                                    ->reorderable()
                                                    ->columnSpanFull(),

                                            ])
                                            ->columns(2)
                                            ->columnSpanFull(),

                                    ])
                                    ->columns(2)
                                    ->columnSpanFull(),

                            ]),

                    ])
                    ->columnSpanFull(),

            ]);
    }
}
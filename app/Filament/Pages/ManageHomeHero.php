<?php

namespace App\Filament\Pages;

use App\Models\HomeHero;
use BackedEnum;
use UnitEnum;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\FileUpload;

class ManageHomeHero extends Page
{
    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup =
        'Content Management';

    protected static ?string $navigationLabel = 'Hero Section';

    protected static ?string $title = 'Hero Section Home';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.pages.manage-home-hero';

    public ?array $data = [];

    public function mount(): void
    {
        $hero = HomeHero::findOrFail(1);

        $this->form->fill(
            $hero->only([
                'eyebrow',
                'title_line_one',
                'title_line_two',
                'title_highlight',
                'description',
                'primary_button_text',
                'secondary_button_text',
                'image',
            ])
        );
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Konten Hero')
                    ->description(
                        'Kelola informasi utama pada halaman Home Akunta.'
                    )
                    ->schema([

                        TextInput::make('eyebrow')
                            ->label('Label Hero')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('title_line_one')
                            ->label('Judul Baris Pertama')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('title_line_two')
                            ->label('Judul Baris Kedua')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('title_highlight')
                            ->label('Judul Highlight')
                            ->helperText(
                                'Bagian judul yang menggunakan warna oranye.'
                            )
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Deskripsi Hero')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Tombol Hero')
                    ->description(
                        'Atur teks tombol yang ditampilkan pada Hero.'
                    )
                    ->schema([

                        TextInput::make('primary_button_text')
                            ->label('Tombol Utama')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('secondary_button_text')
                            ->label('Tombol Kedua')
                            ->required()
                            ->maxLength(255),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Gambar Hero')
                    ->description(
                        'Aset gambar yang digunakan pada halaman Home.'
                    )
                    ->schema([

                        FileUpload::make('image')
                        ->label('Gambar Hero')
                        ->image()
                        ->disk('public')
                        ->directory('home-hero')
                        ->visibility('public')
                        ->acceptedFileTypes([
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ])
                        ->maxSize(5120)
                        ->imagePreviewHeight('250')
                        ->columnSpanFull()
                        ->helperText(
                            'Kosongkan jika ingin mempertahankan gambar sebelumnya. Format JPG, PNG, atau WEBP. Maksimal 5 MB.'
                        ),

                    ])
                    ->columnSpanFull(),

            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $hero = HomeHero::findOrFail(1);

        // Pertahankan gambar sebelumnya jika tidak ada upload baru
        if (empty($data['image'])) {
            $data['image'] = $hero->image ?: 'assets/home-dasboard.webp';
        }

        // Simpan perubahan ke database
        $hero->update($data);

        Notification::make()
            ->title('Berhasil disimpan')
            ->body('Konten Hero Akunta berhasil diperbarui.')
            ->success()
            ->send();
    }
}
<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use App\Models\Testimonial;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Informasi Klien')
                    ->schema([

                        TextInput::make('name')
                            ->label('Nama Klien')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('role')
                            ->label('Jabatan dan Perusahaan')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: CEO, Kopi Senja'),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Foto Profil')
                    ->schema([

                        Text::make(function (?Testimonial $record) {

                            if (!$record?->image) {
                                return 'Belum ada foto profil.';
                            }

                            $url = str_starts_with(
                                $record->image, 'assets/'
                            )
                                ? asset($record->image)
                                : asset('storage/' . $record->image);

                            return new HtmlString(
                                '<img src="' . e($url) . '"
                                style="
                                    width:100px;
                                    height:100px;
                                    object-fit:cover;
                                    border-radius:50%;
                                ">'
                            );

                        })
                            ->visible(
                                fn (?Testimonial $record) =>
                                    filled($record?->image)
                            )
                            ->columnSpanFull(),

                        FileUpload::make('new_image')
                            ->label('Upload Foto Profil')
                            ->image()
                            ->disk('public')
                            ->directory('testimonials')
                            ->visibility('public')
                            ->imageEditor()
                            ->maxSize(2048)
                            ->helperText(
                                'Kosongkan jika tidak ingin mengganti foto lama.'
                            )
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                Section::make('Isi Testimoni')
                    ->schema([

                        Select::make('rating')
                            ->label('Rating Klien')
                            ->options([
                                1 => '★ — 1 Bintang',
                                2 => '★★ — 2 Bintang',
                                3 => '★★★ — 3 Bintang',
                                4 => '★★★★ — 4 Bintang',
                                5 => '★★★★★ — 5 Bintang',
                            ])
                            ->default(5)
                            ->required(),

                        Textarea::make('text')
                            ->label('Isi Testimoni')
                            ->required()
                            ->rows(5)
                            ->columnSpanFull(),

                    ])
                    ->columnSpanFull(),

                Section::make('Pengaturan Tampilan')
                    ->schema([

                        TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required()
                            ->default(
                                fn () => Testimonial::max('sort_order') + 1
                            ),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),

                        Toggle::make('show_on_portfolio')
                            ->label('Tampilkan di Portofolio')
                            ->default(true),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}
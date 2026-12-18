<?php

namespace App\Filament\Resources\ContactMessages\Pages;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use Filament\Resources\Pages\ListRecords;

class ListContactMessages extends ListRecords
{
    protected static string $resource = ContactMessageResource::class;

    protected static ?string $title = 'Pesan Masuk';

    public function getSubheading(): ?string
    {
        return 'Kelola pesan dan pertanyaan yang dikirim oleh pengunjung website Akunta.';
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
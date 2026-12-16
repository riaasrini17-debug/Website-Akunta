<?php

namespace Database\Seeders;

use App\Models\HomeHero;
use Illuminate\Database\Seeder;

class HomeHeroSeeder extends Seeder
{
    public function run(): void
    {
        HomeHero::firstOrCreate(
            ['id' => 1],
            [
                'eyebrow' => 'SOLUSI PEMBUKUAN UNTUK BISNIS ANDA',

                'title_line_one' => 'Kelola Keuangan',

                'title_line_two' => 'Bisnis dengan',

                'title_highlight' => 'Lebih Mudah',

                'description' => 'Akunta membantu Anda mengatur pembukuan bisnis secara praktis, cepat, dan akurat dalam satu platform.',

                'primary_button_text' => 'Coba Gratis',

                'secondary_button_text' => 'Hubungi Kami',

                'image' => 'assets/home-dasboard.webp',
            ]
        );
    }
}
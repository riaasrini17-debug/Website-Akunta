<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'name' => 'Luxe Fashion',
                'logo' => 'luxe (1).webp',
            ],
            [
                'name' => 'Karya Indah',
                'logo' => 'karya-indah.png',
            ],
            [
                'name' => 'Solusi Kreatif',
                'logo' => 'solusi-kreatif.png',
            ],
            [
                'name' => 'Maju Bersama',
                'logo' => 'maju-bersama.png',
            ],
            [
                'name' => 'Kopi Senja',
                'logo' => 'kopi-senja.webp',
            ],
            [
                'name' => 'Chuyu',
                'logo' => 'chuyu.webp',
            ],
            [
                'name' => 'Bali District',
                'logo' => 'bali.webp',
            ],
            [
                'name' => 'Oris Cake',
                'logo' => 'oris.png',
            ],
            [
                'name' => 'Get Up',
                'logo' => 'getup.jpg',
            ],
            [
                'name' => 'Roti Manis',
                'logo' => 'roti.png',
            ],
        ];

        foreach ($clients as $index => $client) {
            Client::firstOrCreate(
                [
                    'name' => $client['name'],
                ],
                [
                    'logo' => 'assets/logo/' . $client['logo'],
                    'category' => null,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'show_on_home' => true,
                    'show_on_portfolio' => true,
                ]
            );
        }
    }
}
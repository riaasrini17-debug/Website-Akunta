<?php

namespace Database\Seeders;

use App\Models\FeatureAdvantage;
use Illuminate\Database\Seeder;

class FeatureAdvantageSeeder extends Seeder
{
    public function run(): void
    {
        $advantages = [

            [
                'name' => 'Data Terintegrasi',
                'description' => 'Semua informasi bisnis tersimpan dalam satu sistem yang saling terhubung.',
                'icon' => 'bi-database-fill',
                'icon_color' => '#FF4B12',
                'icon_background' => '#FFF1E8',
                'sort_order' => 1,
                'is_active' => true,
            ],

            [
                'name' => 'Laporan Lebih Cepat',
                'description' => 'Hasilkan laporan bisnis secara praktis tanpa proses manual yang panjang.',
                'icon' => 'bi-lightning-charge-fill',
                'icon_color' => '#2563EB',
                'icon_background' => '#EFF6FF',
                'sort_order' => 2,
                'is_active' => true,
            ],

            [
                'name' => 'Aman & Terpercaya',
                'description' => 'Data bisnis Anda terlindungi dengan sistem keamanan yang lebih baik.',
                'icon' => 'bi-shield-check',
                'icon_color' => '#16A34A',
                'icon_background' => '#E8F8EF',
                'sort_order' => 3,
                'is_active' => true,
            ],

            [
                'name' => 'Dukungan Tim Profesional',
                'description' => 'Tim Akunta siap membantu Anda ketika membutuhkan dukungan.',
                'icon' => 'bi-headset',
                'icon_color' => '#9333EA',
                'icon_background' => '#F3E8FF',
                'sort_order' => 4,
                'is_active' => true,
            ],

        ];

        foreach ($advantages as $advantage) {
            FeatureAdvantage::firstOrCreate(
                ['name' => $advantage['name']],
                $advantage
            );
        }
    }
}
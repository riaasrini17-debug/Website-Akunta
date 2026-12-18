<?php

namespace Database\Seeders;

use App\Models\CompanyValue;
use Illuminate\Database\Seeder;

class CompanyValueSeeder extends Seeder
{
    public function run(): void
    {
        $values = [
            [
                'name' => 'Customer First',
                'description' => 'Kami selalu menempatkan kebutuhan pelanggan sebagai prioritas utama.',
                'icon' => 'bi-people',
                'icon_color' => '#FF4B12',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Innovation',
                'description' => 'Kami terus berinovasi menghadirkan solusi yang lebih baik.',
                'icon' => 'bi-lightbulb',
                'icon_color' => '#FF4B12',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Integrity',
                'description' => 'Kami menjunjung tinggi kejujuran dan tanggung jawab dalam setiap tindakan.',
                'icon' => 'bi-shield-check',
                'icon_color' => '#FF4B12',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Impact',
                'description' => 'Kami berkomitmen memberikan dampak positif bagi bisnis, masyarakat, dan ekosistem di Indonesia.',
                'icon' => 'bi-bar-chart',
                'icon_color' => '#FF4B12',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($values as $value) {
            CompanyValue::firstOrCreate(
                ['name' => $value['name']],
                $value
            );
        }
    }
}
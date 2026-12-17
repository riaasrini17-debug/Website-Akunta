<?php

namespace Database\Seeders;

use App\Models\FeatureCategory;
use Illuminate\Database\Seeder;

class FeatureCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Keuangan',
                'slug' => 'keuangan',
                'icon' => 'bi-wallet2',
            ],
            [
                'name' => 'Kas & Bank',
                'slug' => 'kas-bank',
                'icon' => 'bi-bank',
            ],
            [
                'name' => 'Persediaan',
                'slug' => 'persediaan',
                'icon' => 'bi-box-seam',
            ],
            [
                'name' => 'Pembelian',
                'slug' => 'pembelian',
                'icon' => 'bi-cart',
            ],
            [
                'name' => 'Penjualan',
                'slug' => 'penjualan',
                'icon' => 'bi-tag',
            ],
            [
                'name' => 'Aset Tetap',
                'slug' => 'aset-tetap',
                'icon' => 'bi-building',
            ],
            [
                'name' => 'Laporan',
                'slug' => 'laporan',
                'icon' => 'bi-bar-chart-fill',
            ],
        ];

        foreach ($categories as $index => $category) {
            FeatureCategory::firstOrCreate(
                [
                    'slug' => $category['slug'],
                ],
                [
                    'name' => $category['name'],
                    'icon' => $category['icon'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
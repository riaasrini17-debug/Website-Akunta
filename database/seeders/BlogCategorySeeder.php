<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Akuntansi',
                'slug' => 'akuntansi',
                'icon' => 'bi-calculator-fill',
                'sort_order' => 1,
            ],
            [
                'name' => 'Keuangan',
                'slug' => 'keuangan',
                'icon' => 'bi-wallet2',
                'sort_order' => 2,
            ],
            [
                'name' => 'Pajak',
                'slug' => 'pajak',
                'icon' => 'bi-receipt-cutoff',
                'sort_order' => 3,
            ],
            [
                'name' => 'Tips Bisnis',
                'slug' => 'tips-bisnis',
                'icon' => 'bi-star-fill',
                'sort_order' => 4,
            ],
            [
                'name' => 'Produk',
                'slug' => 'produk',
                'icon' => 'bi-box-seam-fill',
                'sort_order' => 5,
            ],
            [
                'name' => 'Panduan',
                'slug' => 'panduan',
                'icon' => 'bi-book-fill',
                'sort_order' => 6,
            ],
        ];

        foreach ($categories as $category) {

            BlogCategory::firstOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, [
                    'is_active' => true,
                ])
            );

        }
    }
}
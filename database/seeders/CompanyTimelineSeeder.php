<?php

namespace Database\Seeders;

use App\Models\CompanyTimeline;
use Illuminate\Database\Seeder;

class CompanyTimelineSeeder extends Seeder
{
    public function run(): void
    {
        $timelines = [
            [
                'year' => 2020,
                'title' => 'Awal Mula',
                'description' => 'Akunta didirikan dengan visi membantu bisnis Indonesia mengelola keuangan dengan lebih mudah.',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'year' => 2021,
                'title' => 'Meluncurkan Produk',
                'description' => 'Versi pertama Akunta resmi diluncurkan dan mulai digunakan oleh ratusan bisnis UMKM.',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'year' => 2023,
                'title' => 'Tumbuh Lebih Besar',
                'description' => 'Dipercaya oleh lebih dari 10.000 bisnis di seluruh Indonesia.',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'year' => 2024,
                'title' => 'Terus Melangkah',
                'description' => 'Terus mengembangkan inovasi baru untuk memberikan dampak lebih besar bagi ekosistem bisnis.',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($timelines as $timeline) {
            CompanyTimeline::firstOrCreate(
                [
                    'year' => $timeline['year'],
                    'title' => $timeline['title'],
                ],
                $timeline
            );
        }
    }
}
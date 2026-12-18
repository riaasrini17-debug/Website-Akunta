<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [

            [
                'name' => 'Andi Pratama',
                'role' => 'CEO, Kopi Senja',
                'image' => 'assets/testi/testi-andi.webp',
                'text' => 'Akunta sangat membantu kami dalam mengelola keuangan. Laporannya lengkap dan mudah dipahami.',
                'rating' => 5,
                'sort_order' => 1,
                'show_on_home' => false,
                'show_on_portfolio' => true,
                'is_active' => true,
            ],

            [
                'name' => 'Sari Melati',
                'role' => 'Founder, Bloom Studio',
                'image' => 'assets/testi/testi-sari.webp',
                'text' => 'Tampilannya simpel dan fiturnya lengkap. Proses pencatatan keuangan menjadi jauh lebih mudah dan efisien.',
                'rating' => 5,
                'sort_order' => 2,
                'show_on_home' => false,
                'show_on_portfolio' => true,
                'is_active' => true,
            ],

            [
                'name' => 'Budi Santoso',
                'role' => 'Owner, Santoso Teknik',
                'image' => 'assets/testi/testi-budi.webp',
                'text' => 'Tim support-nya responsif dan sangat membantu. Bisnis kami sekarang jauh lebih teratur dan efisien.',
                'rating' => 5,
                'sort_order' => 3,
                'show_on_home' => false,
                'show_on_portfolio' => true,
                'is_active' => true,
            ],

            [
                'name' => 'Dewi Ayu',
                'role' => 'Owner, Bali District',
                'image' => 'assets/testi/testi-ratna.png',
                'text' => 'Pengelolaan bisnis menjadi lebih mudah dan informasi keuangan kami sekarang lebih gampang dipahami.',
                'rating' => 5,
                'sort_order' => 4,
                'show_on_home' => false,
                'show_on_portfolio' => true,
                'is_active' => true,
            ],

        ];

        foreach ($testimonials as $testimonial) {

            Testimonial::firstOrCreate(
                [
                    'name' => $testimonial['name'],
                    'role' => $testimonial['role'],
                ],
                $testimonial
            );

        }
    }
}
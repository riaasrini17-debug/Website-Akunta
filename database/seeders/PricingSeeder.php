<?php

namespace Database\Seeders;

use App\Models\PricingPlan;
use App\Models\PricingPlanPeriod;
use App\Models\PricingComparison;
use App\Models\PricingComparisonValue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PricingSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // ==========================================
            // DATA PAKET HARGA
            // ==========================================

            $packages = [

                [
                    'name' => 'Paket UMKM',
                    'short_name' => 'UMKM',
                    'slug' => 'umkm',
                    'description' => 'Cocok untuk memulai bisnis Anda',
                    'icon' => 'bi-shop',
                    'icon_color' => '#FF4B12',
                    'icon_background' => '#FFF1E8',
                    'monthly' => 99000,
                    'yearly' => 950400,
                    'is_custom_price' => false,
                    'is_popular' => false,
                    'sort_order' => 1,
                    'features' => [
                        'Dashboard',
                        'Kas & Bank',
                        'Penjualan',
                        'Pembelian',
                        'Persediaan',
                        'Laporan Keuangan Dasar',
                        '1 Pengguna',
                    ],
                ],

                [
                    'name' => 'Paket Bisnis',
                    'short_name' => 'Bisnis',
                    'slug' => 'bisnis',
                    'description' => 'Pilihan terbaik untuk bisnis berkembang',
                    'icon' => 'bi-briefcase-fill',
                    'icon_color' => '#12347A',
                    'icon_background' => '#EFF6FF',
                    'monthly' => 299000,
                    'yearly' => 2880000,
                    'is_custom_price' => false,
                    'is_popular' => true,
                    'sort_order' => 2,
                    'features' => [
                        'Semua fitur UMKM',
                        'Laporan Keuangan Lengkap',
                        'Manajemen Pengguna',
                        'Manajemen Produk & Pelanggan',
                        'Integrasi Rekening Bank',
                        'Transaksi Berulang',
                        'Maksimal 5 Pengguna',
                    ],
                ],

                [
                    'name' => 'Paket Pro Bisnis',
                    'short_name' => 'Pro Bisnis',
                    'slug' => 'pro',
                    'description' => 'Untuk kebutuhan bisnis yang lebih kompleks',
                    'icon' => 'bi-buildings-fill',
                    'icon_color' => '#FF4B12',
                    'icon_background' => '#FFF1E8',
                    'monthly' => null,
                    'yearly' => null,
                    'is_custom_price' => true,
                    'is_popular' => false,
                    'sort_order' => 3,
                    'features' => [
                        'Semua fitur Bisnis',
                        'Pengguna tanpa batas',
                        'Multi-cabang',
                        'Integrasi sistem tambahan',
                        'Custom laporan',
                        'Prioritas dukungan',
                        'Solusi sesuai kebutuhan bisnis',
                    ],
                ],

            ];

            $plans = [];

            foreach ($packages as $package) {

                // Identitas utama paket

                $plan = PricingPlan::firstOrCreate(
                    [
                        'slug' => $package['slug'],
                    ],
                    [
                        'name' => $package['name'],
                        'short_name' => $package['short_name'],
                        'sort_order' => $package['sort_order'],
                        'is_active' => true,
                    ]
                );

                $plans[$package['slug']] = $plan;

                // Harga bulanan dan tahunan

                foreach (['monthly', 'yearly'] as $period) {

                    $periodLabel = $period === 'monthly'
                        ? 'Bulanan'
                        : 'Tahunan';

                    PricingPlanPeriod::firstOrCreate(
                        [
                            'pricing_plan_id' => $plan->id,
                            'period' => $period,
                        ],
                        [
                            'name' => $package['name'],
                            'description' => $package['description'],

                            'price' => $package[$period],

                            'is_custom_price' =>
                                $package['is_custom_price'],

                            'custom_price_text' => 'Hubungi Kami',

                            'icon' => $package['icon'],
                            'icon_color' => $package['icon_color'],
                            'icon_background' => $package['icon_background'],

                            'features' => $package['features'],

                            'is_popular' => $package['is_popular'],
                            'popular_label' => 'Paling Populer',

                            'button_text' =>
                                $package['is_custom_price']
                                    ? 'Hubungi Kami'
                                    : 'Pilih Paket',

                            'whatsapp_message' =>
                                'Halo Akunta, saya tertarik dengan ' .
                                $package['name'] . ' ' . $periodLabel .
                                '. Saya ingin mendapatkan informasi lebih lanjut mengenai paket ini.',

                            'sort_order' => $package['sort_order'],
                            'is_active' => true,
                        ]
                    );

                }
            }

            // ==========================================
            // PERBANDINGAN FITUR PAKET
            // ==========================================

            $comparisons = [

                [
                    'name' => 'Dashboard',
                    'umkm' => true,
                    'bisnis' => true,
                    'pro' => true,
                ],

                [
                    'name' => 'Kas & Bank',
                    'umkm' => true,
                    'bisnis' => true,
                    'pro' => true,
                ],

                [
                    'name' => 'Penjualan',
                    'umkm' => true,
                    'bisnis' => true,
                    'pro' => true,
                ],

                [
                    'name' => 'Pembelian',
                    'umkm' => true,
                    'bisnis' => true,
                    'pro' => true,
                ],

                [
                    'name' => 'Persediaan',
                    'umkm' => true,
                    'bisnis' => true,
                    'pro' => true,
                ],

                [
                    'name' => 'Buku Besar',
                    'umkm' => false,
                    'bisnis' => true,
                    'pro' => true,
                ],

                [
                    'name' => 'Laporan Keuangan',
                    'umkm' => false,
                    'bisnis' => true,
                    'pro' => true,
                ],

                [
                    'name' => 'Manajemen Pengguna',
                    'umkm' => '1 pengguna',
                    'bisnis' => 'Maks. 5 pengguna',
                    'pro' => 'Tanpa batas',
                ],

                [
                    'name' => 'Integrasi Rekening Bank',
                    'umkm' => false,
                    'bisnis' => true,
                    'pro' => true,
                ],

                [
                    'name' => 'Multi-cabang',
                    'umkm' => false,
                    'bisnis' => false,
                    'pro' => true,
                ],

                [
                    'name' => 'Custom Laporan',
                    'umkm' => false,
                    'bisnis' => false,
                    'pro' => true,
                ],

                [
                    'name' => 'Dedicated Account Manager',
                    'umkm' => false,
                    'bisnis' => false,
                    'pro' => true,
                ],

            ];

            foreach ($comparisons as $index => $item) {

                $comparison = PricingComparison::firstOrCreate(
                    [
                        'name' => $item['name'],
                    ],
                    [
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ]
                );

                foreach (['umkm', 'bisnis', 'pro'] as $slug) {

                    $value = $item[$slug];

                    $valueType = match (true) {
                        $value === true => 'available',
                        $value === false => 'unavailable',
                        default => 'text',
                    };

                    PricingComparisonValue::firstOrCreate(
                        [
                            'pricing_comparison_id' => $comparison->id,
                            'pricing_plan_id' => $plans[$slug]->id,
                        ],
                        [
                            'value_type' => $valueType,
                            'value_text' => is_string($value)
                                ? $value
                                : null,
                        ]
                    );
                }
            }

        });
    }
}
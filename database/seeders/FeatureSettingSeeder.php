<?php

namespace Database\Seeders;

use App\Models\FeatureSetting;
use Illuminate\Database\Seeder;

class FeatureSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [

            [
                'name' => 'Profil Perusahaan',
                'slug' => 'profil-perusahaan',
                'description' => 'Kelola informasi dan identitas perusahaan Anda.',
                'icon' => 'bi-building',
                'icon_color' => '#2563EB',
                'icon_background' => '#EFF6FF',
                'sort_order' => 1,
                'is_active' => true,
            ],

            [
                'name' => 'Preferensi',
                'slug' => 'preferensi',
                'description' => 'Atur preferensi sistem sesuai kebutuhan bisnis.',
                'icon' => 'bi-gear-fill',
                'icon_color' => '#2563EB',
                'icon_background' => '#EFF6FF',
                'sort_order' => 2,
                'is_active' => true,
            ],

            [
                'name' => 'Penomoran',
                'slug' => 'penomoran',
                'description' => 'Atur format penomoran dokumen secara otomatis.',
                'icon' => 'bi-file-earmark-text-fill',
                'icon_color' => '#2563EB',
                'icon_background' => '#EFF6FF',
                'sort_order' => 3,
                'is_active' => true,
            ],

            [
                'name' => 'Role & Permission',
                'slug' => 'role-permission',
                'description' => 'Kelola peran dan hak akses pengguna.',
                'icon' => 'bi-shield-check',
                'icon_color' => '#16A34A',
                'icon_background' => '#E8F8EF',
                'sort_order' => 4,
                'is_active' => true,
            ],

            [
                'name' => 'Format Laporan',
                'slug' => 'format-laporan',
                'description' => 'Sesuaikan format laporan dengan kebutuhan.',
                'icon' => 'bi-file-bar-graph-fill',
                'icon_color' => '#2563EB',
                'icon_background' => '#EFF6FF',
                'sort_order' => 5,
                'is_active' => true,
            ],

            [
                'name' => 'Pengguna',
                'slug' => 'pengguna',
                'description' => 'Kelola data pengguna dan akses sistem.',
                'icon' => 'bi-people-fill',
                'icon_color' => '#2563EB',
                'icon_background' => '#EFF6FF',
                'sort_order' => 6,
                'is_active' => true,
            ],

        ];

        foreach ($settings as $setting) {
            FeatureSetting::firstOrCreate(
                ['slug' => $setting['slug']],
                $setting
            );
        }
    }
}
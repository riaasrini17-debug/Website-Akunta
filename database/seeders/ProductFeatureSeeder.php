<?php

namespace Database\Seeders;

use App\Models\FeatureCategory;
use App\Models\ProductFeature;
use Illuminate\Database\Seeder;

class ProductFeatureSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================================
        // DATA SEMUA FITUR AKUNTA
        // ==========================================

        $features = [

            [
                'id' => 'dashboard',
                'slug' => 'dashboard',
                'title' => 'Dashboard',
                'icon' => 'bi-house-door-fill',
                'class' => 'orange',
                'category' => 'keuangan',
                'image' => 'ft-1.webp',
                'description' => 'Pantau ringkasan informasi penting bisnis dalam satu tampilan yang mudah dipahami.',
            ],

            [
                'id' => 'buku-besar',
                'slug' => 'buku-besar',
                'title' => 'Buku Besar',
                'icon' => 'bi-journal-bookmark-fill',
                'class' => 'blue',
                'category' => 'keuangan',
                'image' => 'ft-2.webp',
                'description' => 'Kelola akun perkiraan, jurnal umum, saldo akun, dan histori transaksi secara lebih lengkap.',
            ],

            [
                'id' => 'kas-bank',
                'slug' => 'kas-bank',
                'title' => 'Kas & Bank',
                'icon' => 'bi-wallet-fill',
                'class' => 'green',
                'category' => 'kas-bank',
                'image' => 'ft-3.webp',
                'description' => 'Kelola kas, rekening bank, penerimaan, pembayaran, transfer, dan rekonsiliasi bank.',
            ],

            [
                'id' => 'persediaan',
                'slug' => 'persediaan',
                'title' => 'Persediaan',
                'icon' => 'bi-box-seam-fill',
                'class' => 'yellow',
                'category' => 'persediaan',
                'image' => 'ft-4.webp',
                'description' => 'Pantau barang, gudang, mutasi stok, stok minimum, dan penyesuaian persediaan secara real-time.',
            ],

            [
                'id' => 'pembelian',
                'slug' => 'pembelian',
                'title' => 'Pembelian',
                'icon' => 'bi-cart-fill',
                'class' => 'purple',
                'category' => 'pembelian',
                'image' => 'ft-5.webp',
                'description' => 'Kelola pemasok, pesanan pembelian, penerimaan barang, faktur, pembayaran, dan retur.',
            ],

            [
                'id' => 'penjualan',
                'slug' => 'penjualan',
                'title' => 'Penjualan',
                'icon' => 'bi-tag-fill',
                'class' => 'red',
                'category' => 'penjualan',
                'image' => 'ft-6.webp',
                'description' => 'Kelola pelanggan, pesanan, pengiriman, faktur penjualan, penerimaan, dan retur penjualan.',
            ],

            [
                'id' => 'aset-tetap',
                'slug' => 'aset-tetap',
                'title' => 'Aset Tetap',
                'icon' => 'bi-building-fill',
                'class' => 'cyan',
                'category' => 'aset-tetap',
                'image' => 'ft-7.webp',
                'description' => 'Kelola data aset, kategori aset, nilai perolehan, penyusutan, dan perubahan aset.',
            ],

            [
                'id' => 'manajemen',
                'slug' => 'manajemen-perusahaan',
                'title' => 'Manajemen Perusahaan',
                'icon' => 'bi-people-fill',
                'class' => 'violet',
                'category' => 'lainnya',
                'image' => 'ft-8.webp',
                'description' => 'Kelola profil perusahaan, cabang, pengguna, tim, hak akses, dan pengaturan perusahaan.',
            ],

            [
                'id' => 'laporan',
                'slug' => 'laporan',
                'title' => 'Laporan',
                'icon' => 'bi-bar-chart-fill',
                'class' => 'green',
                'category' => 'laporan',
                'image' => 'ft-9.webp',
                'description' => 'Akses laporan keuangan, persediaan, utang, piutang, penjualan, aset, dan buku besar.',
            ],

        ];

        // ==========================================
        // DATA SLIDER FITUR UNGGULAN
        // ==========================================

        $highlightSlides = [

            'dashboard' => [
                'title' => "Dashboard Bisnis\ndalam Satu Tampilan",
                'description' => 'Pantau seluruh aktivitas bisnis Anda secara real-time dengan dashboard yang informatif, ringkas, dan mudah dipahami.',
                'bullets' => [
                    'Ringkasan keuangan real-time',
                    'Grafik dan laporan interaktif',
                    'Akses cepat ke fitur utama',
                    'Notifikasi aktivitas penting',
                ],
            ],

            'buku-besar' => [
                'title' => "Pencatatan Keuangan\nLebih Terstruktur",
                'description' => 'Kelola akun perkiraan, jurnal umum, saldo akun, dan histori transaksi secara lebih lengkap.',
                'bullets' => [
                    'Kelola akun perkiraan',
                    'Pencatatan jurnal umum',
                    'Pantau histori transaksi',
                    'Informasi saldo lebih terstruktur',
                ],
            ],

            'kas-bank' => [
                'title' => "Kelola Arus Kas\ndengan Lebih Mudah",
                'description' => 'Kelola kas, rekening bank, penerimaan, pembayaran, transfer, dan rekonsiliasi bank dalam satu sistem.',
                'bullets' => [
                    'Pantau kas dan rekening bank',
                    'Penerimaan dan pembayaran',
                    'Transfer antar rekening',
                    'Rekonsiliasi transaksi bank',
                ],
            ],

            'persediaan' => [
                'title' => "Pantau Persediaan\nSecara Real-time",
                'description' => 'Pantau barang, gudang, pergerakan stok, dan kebutuhan persediaan bisnis secara lebih mudah.',
                'bullets' => [
                    'Pantau stok barang',
                    'Kelola beberapa gudang',
                    'Pemindahan dan penyesuaian stok',
                    'Pantau stok minimum',
                ],
            ],

            'pembelian' => [
                'title' => "Kelola Pembelian\nLebih Terstruktur",
                'description' => 'Kelola pemasok, pesanan pembelian, penerimaan barang, faktur, pembayaran, dan retur.',
                'bullets' => [
                    'Kelola informasi pemasok',
                    'Pantau pesanan pembelian',
                    'Penerimaan barang',
                    'Faktur dan pembayaran',
                ],
            ],

            'penjualan' => [
                'title' => "Kelola Penjualan\ndalam Satu Sistem",
                'description' => 'Kelola pelanggan, pesanan, pengiriman, faktur, dan penerimaan pembayaran dengan lebih terstruktur.',
                'bullets' => [
                    'Kelola data pelanggan',
                    'Pantau pesanan penjualan',
                    'Pengiriman dan faktur',
                    'Pantau penerimaan pembayaran',
                ],
            ],

            'aset-tetap' => [
                'title' => "Kelola Aset Perusahaan\ndengan Lebih Rapi",
                'description' => 'Pantau aset tetap perusahaan mulai dari informasi aset, penyusutan, perubahan hingga lokasi aset.',
                'bullets' => [
                    'Kelola informasi aset',
                    'Pantau nilai dan penyusutan',
                    'Kelola lokasi aset',
                    'Catat perubahan aset',
                ],
            ],

            'laporan' => [
                'title' => "Laporan Bisnis\nLebih Lengkap",
                'description' => 'Akses berbagai laporan bisnis untuk membantu proses evaluasi dan pengambilan keputusan.',
                'bullets' => [
                    'Laporan keuangan',
                    'Laporan penjualan',
                    'Informasi utang dan piutang',
                    'Laporan persediaan',
                ],
            ],

        ];

        // ==========================================
        // DATA HALAMAN DETAIL FITUR
        // ==========================================

        $details = [

            // DASHBOARD

            'dashboard' => [

                'title' => 'Pantau Bisnis dalam Satu Tampilan',

                'description' => 'Pantau ringkasan informasi penting bisnis melalui dashboard yang informatif, ringkas, dan mudah dipahami.',

                'color' => 'orange',

                'bullets' => [
                    'Ringkasan keuangan real-time',
                    'Grafik dan laporan interaktif',
                    'Akses cepat ke fitur utama',
                    'Notifikasi aktivitas penting',
                ],

                'modules' => [
                    [
                        'icon' => 'bi-pie-chart-fill',
                        'title' => 'Ringkasan Bisnis',
                        'text' => 'Lihat informasi utama bisnis dalam satu tampilan.',
                    ],
                    [
                        'icon' => 'bi-bar-chart-fill',
                        'title' => 'Grafik Pendapatan',
                        'text' => 'Pantau perkembangan pendapatan secara visual.',
                    ],
                    [
                        'icon' => 'bi-receipt',
                        'title' => 'Transaksi Terbaru',
                        'text' => 'Lihat aktivitas transaksi terbaru dengan cepat.',
                    ],
                    [
                        'icon' => 'bi-bell-fill',
                        'title' => 'Notifikasi',
                        'text' => 'Dapatkan informasi aktivitas penting bisnis.',
                    ],
                ],

            ],

            // BUKU BESAR

            'buku-besar' => [

                'title' => 'Pencatatan Keuangan Lebih Terstruktur',

                'description' => 'Kelola akun, jurnal, dan histori transaksi bisnis secara lebih terstruktur dalam satu sistem.',

                'color' => 'blue',

                'bullets' => [
                    'Kelola akun perkiraan',
                    'Pencatatan jurnal umum',
                    'Pantau histori transaksi',
                    'Informasi saldo lebih terstruktur',
                ],

                'modules' => [
                    [
                        'icon' => 'bi-list-ul',
                        'title' => 'Akun Perkiraan',
                        'text' => 'Kelola daftar akun perusahaan.',
                    ],
                    [
                        'icon' => 'bi-journal-text',
                        'title' => 'Jurnal Umum',
                        'text' => 'Catat transaksi jurnal perusahaan.',
                    ],
                    [
                        'icon' => 'bi-clock-history',
                        'title' => 'Histori Akun',
                        'text' => 'Pantau riwayat transaksi setiap akun.',
                    ],
                    [
                        'icon' => 'bi-activity',
                        'title' => 'Aktivitas Jurnal',
                        'text' => 'Lihat aktivitas pencatatan jurnal.',
                    ],
                ],

            ],

            // KAS & BANK

            'kas-bank' => [

                'title' => 'Kelola Arus Kas dengan Lebih Mudah',

                'description' => 'Kelola transaksi kas dan rekening bank perusahaan secara lebih teratur dan terintegrasi.',

                'color' => 'green',

                'bullets' => [
                    'Pantau kas dan rekening bank',
                    'Catat penerimaan dan pembayaran',
                    'Transfer antar rekening',
                    'Rekonsiliasi transaksi bank',
                ],

                'modules' => [
                    [
                        'icon' => 'bi-arrow-up-right-circle',
                        'title' => 'Pembayaran',
                        'text' => 'Kelola transaksi pembayaran perusahaan.',
                    ],
                    [
                        'icon' => 'bi-arrow-down-left-circle',
                        'title' => 'Penerimaan',
                        'text' => 'Catat penerimaan dana bisnis.',
                    ],
                    [
                        'icon' => 'bi-arrow-left-right',
                        'title' => 'Transfer Bank',
                        'text' => 'Kelola transfer dana antar rekening.',
                    ],
                    [
                        'icon' => 'bi-clock-history',
                        'title' => 'Histori Bank',
                        'text' => 'Lihat riwayat transaksi rekening bank.',
                    ],
                    [
                        'icon' => 'bi-check-circle',
                        'title' => 'Rekonsiliasi Bank',
                        'text' => 'Cocokkan transaksi dengan data rekening.',
                    ],
                ],

            ],

            // PERSEDIAAN

            'persediaan' => [

                'title' => 'Pantau Persediaan Secara Real-time',

                'description' => 'Kelola barang, stok, gudang, dan pergerakan persediaan dalam satu sistem.',

                'color' => 'yellow',

                'bullets' => [
                    'Pantau stok barang',
                    'Kelola gudang',
                    'Catat pergerakan barang',
                    'Pantau stok minimum',
                ],

                'modules' => [
                    [
                        'icon' => 'bi-box',
                        'title' => 'Barang & Jasa',
                        'text' => 'Kelola data barang dan jasa perusahaan.',
                    ],
                    [
                        'icon' => 'bi-building',
                        'title' => 'Gudang',
                        'text' => 'Kelola lokasi penyimpanan persediaan.',
                    ],
                    [
                        'icon' => 'bi-arrow-left-right',
                        'title' => 'Pemindahan Barang',
                        'text' => 'Kelola perpindahan barang antar lokasi.',
                    ],
                    [
                        'icon' => 'bi-clipboard-check',
                        'title' => 'Stok Opname',
                        'text' => 'Lakukan pengecekan stok aktual.',
                    ],
                ],

            ],

            // PEMBELIAN

            'pembelian' => [

                'title' => 'Kelola Proses Pembelian Lebih Terstruktur',

                'description' => 'Kelola proses pembelian mulai dari pemasok, pesanan, penerimaan barang hingga pembayaran.',

                'color' => 'purple',

                'bullets' => [
                    'Kelola informasi pemasok',
                    'Pantau pesanan pembelian',
                    'Catat penerimaan barang',
                    'Kelola faktur dan pembayaran',
                ],

                'modules' => [
                    [
                        'icon' => 'bi-person-badge',
                        'title' => 'Pemasok',
                        'text' => 'Kelola informasi pemasok bisnis.',
                    ],
                    [
                        'icon' => 'bi-cart-check',
                        'title' => 'Pesanan Pembelian',
                        'text' => 'Kelola pesanan kepada pemasok.',
                    ],
                    [
                        'icon' => 'bi-box-arrow-in-down',
                        'title' => 'Penerimaan Barang',
                        'text' => 'Catat barang yang diterima perusahaan.',
                    ],
                    [
                        'icon' => 'bi-file-earmark-text',
                        'title' => 'Faktur Pembelian',
                        'text' => 'Kelola faktur transaksi pembelian.',
                    ],
                    [
                        'icon' => 'bi-credit-card',
                        'title' => 'Pembayaran',
                        'text' => 'Pantau pembayaran kepada pemasok.',
                    ],
                    [
                        'icon' => 'bi-arrow-return-left',
                        'title' => 'Retur Pembelian',
                        'text' => 'Kelola pengembalian barang pembelian.',
                    ],
                ],

            ],

            // PENJUALAN

            'penjualan' => [

                'title' => 'Kelola Penjualan dalam Satu Sistem',

                'description' => 'Kelola pelanggan, pesanan, pengiriman, faktur, dan penerimaan pembayaran dalam satu sistem.',

                'color' => 'red',

                'bullets' => [
                    'Kelola data pelanggan',
                    'Pantau pesanan penjualan',
                    'Kelola faktur',
                    'Pantau pembayaran pelanggan',
                ],

                'modules' => [
                    [
                        'icon' => 'bi-people',
                        'title' => 'Pelanggan',
                        'text' => 'Kelola informasi pelanggan.',
                    ],
                    [
                        'icon' => 'bi-cart-check',
                        'title' => 'Pesanan Penjualan',
                        'text' => 'Kelola pesanan dari pelanggan.',
                    ],
                    [
                        'icon' => 'bi-truck',
                        'title' => 'Pengiriman',
                        'text' => 'Pantau proses pengiriman pesanan.',
                    ],
                    [
                        'icon' => 'bi-receipt',
                        'title' => 'Faktur Penjualan',
                        'text' => 'Kelola faktur transaksi penjualan.',
                    ],
                    [
                        'icon' => 'bi-cash-coin',
                        'title' => 'Penerimaan',
                        'text' => 'Catat pembayaran dari pelanggan.',
                    ],
                    [
                        'icon' => 'bi-arrow-return-left',
                        'title' => 'Retur Penjualan',
                        'text' => 'Kelola retur transaksi penjualan.',
                    ],
                ],

            ],

            // ASET TETAP

            'aset-tetap' => [

                'title' => 'Kelola Aset Perusahaan dengan Lebih Rapi',

                'description' => 'Kelola aset tetap, nilai perolehan, penyusutan, perubahan, dan lokasi aset perusahaan.',

                'color' => 'blue',

                'bullets' => [
                    'Kelola informasi aset',
                    'Pantau nilai dan penyusutan',
                    'Kelola lokasi aset',
                    'Catat perubahan aset',
                ],

                'modules' => [
                    [
                        'icon' => 'bi-tags',
                        'title' => 'Kategori Aset',
                        'text' => 'Kelompokkan aset berdasarkan kategori.',
                    ],
                    [
                        'icon' => 'bi-building',
                        'title' => 'Aset Tetap',
                        'text' => 'Kelola seluruh data aset perusahaan.',
                    ],
                    [
                        'icon' => 'bi-graph-down',
                        'title' => 'Penyusutan',
                        'text' => 'Pantau nilai penyusutan aset.',
                    ],
                    [
                        'icon' => 'bi-geo-alt',
                        'title' => 'Lokasi Aset',
                        'text' => 'Pantau aset berdasarkan lokasi.',
                    ],
                ],

            ],

            // MANAJEMEN PERUSAHAAN

            'manajemen-perusahaan' => [

                'title' => 'Kelola Operasional Perusahaan Lebih Efisien',

                'description' => 'Kelola profil, pengguna, hak akses, serta berbagai kebutuhan administrasi perusahaan.',

                'color' => 'violet',

                'bullets' => [
                    'Kelola profil perusahaan',
                    'Kelola pengguna',
                    'Atur hak akses',
                    'Pengaturan bisnis lebih fleksibel',
                ],

                'modules' => [
                    [
                        'icon' => 'bi-building',
                        'title' => 'Profil Perusahaan',
                        'text' => 'Kelola informasi perusahaan.',
                    ],
                    [
                        'icon' => 'bi-people',
                        'title' => 'Pengguna',
                        'text' => 'Kelola pengguna sistem.',
                    ],
                    [
                        'icon' => 'bi-shield-check',
                        'title' => 'Hak Akses',
                        'text' => 'Atur role dan permission pengguna.',
                    ],
                    [
                        'icon' => 'bi-gear-fill',
                        'title' => 'Pengaturan',
                        'text' => 'Sesuaikan pengaturan bisnis.',
                    ],
                ],

            ],

            // LAPORAN

            'laporan' => [

                'title' => 'Informasi Bisnis dalam Laporan yang Lengkap',

                'description' => 'Akses berbagai laporan bisnis untuk membantu proses evaluasi dan pengambilan keputusan.',

                'color' => 'green',

                'bullets' => [
                    'Laporan keuangan terstruktur',
                    'Laporan penjualan',
                    'Informasi utang dan piutang',
                    'Laporan persediaan',
                ],

                'modules' => [
                    [
                        'icon' => 'bi-graph-up',
                        'title' => 'Laporan Keuangan',
                        'text' => 'Pantau kondisi keuangan perusahaan.',
                    ],
                    [
                        'icon' => 'bi-cart3',
                        'title' => 'Laporan Penjualan',
                        'text' => 'Evaluasi aktivitas penjualan.',
                    ],
                    [
                        'icon' => 'bi-wallet2',
                        'title' => 'Laporan Utang',
                        'text' => 'Pantau kewajiban bisnis.',
                    ],
                    [
                        'icon' => 'bi-cash-stack',
                        'title' => 'Laporan Piutang',
                        'text' => 'Pantau piutang pelanggan.',
                    ],
                    [
                        'icon' => 'bi-box-seam',
                        'title' => 'Laporan Persediaan',
                        'text' => 'Pantau kondisi persediaan.',
                    ],
                    [
                        'icon' => 'bi-journal-text',
                        'title' => 'Laporan Buku Besar',
                        'text' => 'Lihat informasi buku besar.',
                    ],
                ],

            ],

        ];

        // ==========================================
        // WARNA IKON
        // ==========================================

        $colors = [
            'orange' => ['#FF4B12', '#FFF1E8'],
            'blue' => ['#2563EB', '#EFF6FF'],
            'green' => ['#16A34A', '#E8F8EF'],
            'yellow' => ['#F59E0B', '#FFF4DC'],
            'purple' => ['#9333EA', '#F3E8FF'],
            'red' => ['#E11D48', '#FFE8EF'],
            'cyan' => ['#0284C7', '#E0F2FE'],
            'violet' => ['#7C3AED', '#EDE9FE'],
        ];

        // ==========================================
        // RELASI KATEGORI DAN URUTAN SLIDER
        // ==========================================

        $categories = FeatureCategory::pluck('id', 'slug');

        $slideOrder = array_flip(
            array_keys($highlightSlides)
        );

        // ==========================================
        // SIMPAN KE DATABASE
        // ==========================================

        foreach ($features as $index => $feature) {

            $slug = $feature['slug'];

            $detail = $details[$slug];

            $slide = $highlightSlides[$slug] ?? null;

            [$iconColor, $iconBackground] =
                $colors[$feature['class']];

            $image = 'assets/fitur-baru/' . $feature['image'];

            ProductFeature::firstOrCreate(

                [
                    'slug' => $slug,
                ],

                [

                    // Informasi katalog

                    'feature_category_id' =>
                        $categories->get($feature['category']),

                    'name' => $feature['title'],

                    'description' => $feature['description'],

                    'icon' => $feature['icon'],

                    'icon_color' => $iconColor,

                    'icon_background' => $iconBackground,

                    'image' => $image,

                    // Informasi slider unggulan

                    'featured_title' =>
                        $slide['title'] ?? null,

                    'featured_description' =>
                        $slide['description'] ?? null,

                    'featured_image' =>
                        $slide !== null ? $image : null,

                    'featured_points' =>
                        $slide['bullets'] ?? [],

                    // Informasi halaman detail

                    'detail_title' => $detail['title'],

                    'detail_description' =>
                        $detail['description'],

                    'detail_image' => $image,

                    'detail_sections' => [

                        'bullets' => $detail['bullets'],

                        'modules' => $detail['modules'],

                        'color' => $detail['color'],

                        'catalog_class' => $feature['class'],

                        'catalog_id' => $feature['id'],

                    ],

                    // Pengaturan tampilan

                    'sort_order' => $index + 1,

                    'featured_sort_order' =>
                        isset($slideOrder[$slug])
                            ? $slideOrder[$slug] + 1
                            : 0,

                    'is_active' => true,

                    'show_on_catalog' => true,

                    'show_on_featured' => $slide !== null,

                ]

            );

        }
    }
}
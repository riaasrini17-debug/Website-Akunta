<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [

            'akun' => [
                'name' => 'Akun & Langganan',
                'icon' => 'bi-person-circle',
            ],

            'fitur' => [
                'name' => 'Fitur & Penggunaan',
                'icon' => 'bi-grid',
            ],

            'pembayaran' => [
                'name' => 'Pembayaran',
                'icon' => 'bi-credit-card',
            ],

            'keamanan' => [
                'name' => 'Keamanan',
                'icon' => 'bi-shield-check',
            ],

            'lainnya' => [
                'name' => 'Lainnya',
                'icon' => 'bi-question-circle',
            ],

        ];

        $categoryIds = [];
        $order = 1;

        foreach ($categories as $slug => $category) {

            $record = FaqCategory::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $category['name'],
                    'icon' => $category['icon'],
                    'sort_order' => $order++,
                    'is_active' => true,
                ]
            );

            $categoryIds[$slug] = $record->id;
        }

        /* =========================
           DATA FAQ
        ========================= */

        $faqs = [

            /* AKUN & LANGGANAN */

            [
                'akun',
                'Bagaimana cara membuat akun di Akunta?',
                'Anda dapat membuat akun melalui proses pendaftaran Akunta dengan melengkapi informasi yang diperlukan, kemudian mengikuti langkah aktivasi akun.',
            ],

            [
                'akun',
                'Apakah Akunta bisa digunakan secara gratis?',
                'Akunta menyediakan pilihan layanan yang dapat disesuaikan dengan kebutuhan bisnis. Informasi mengenai paket dan masa percobaan dapat dilihat pada halaman Harga.',
            ],

            [
                'akun',
                'Bagaimana cara memilih paket Akunta?',
                'Anda dapat membandingkan fitur dan layanan pada setiap paket melalui halaman Harga, kemudian memilih paket yang paling sesuai dengan kebutuhan bisnis Anda.',
            ],

            [
                'akun',
                'Apakah paket Akunta bisa diubah?',
                'Perubahan paket dapat dilakukan sesuai dengan ketentuan layanan yang berlaku. Hubungi tim Akunta apabila Anda membutuhkan bantuan untuk menyesuaikan paket.',
            ],

            [
                'akun',
                'Apakah satu akun dapat digunakan untuk beberapa perusahaan?',
                'Penggunaan akun untuk beberapa perusahaan bergantung pada paket dan konfigurasi layanan yang digunakan.',
            ],

            /* FITUR & PENGGUNAAN */

            [
                'fitur',
                'Fitur apa saja yang tersedia di Akunta?',
                'Akunta menyediakan berbagai fitur seperti dashboard, buku besar, kas dan bank, persediaan, pembelian, penjualan, aset tetap, serta laporan bisnis.',
            ],

            [
                'fitur',
                'Bagaimana cara membuat invoice di Akunta?',
                'Invoice dapat dibuat melalui fitur penjualan dengan memasukkan informasi pelanggan, transaksi, nominal pembayaran, dan detail lain yang diperlukan.',
            ],

            [
                'fitur',
                'Apakah Akunta dapat digunakan untuk mengelola stok?',
                'Ya. Fitur persediaan membantu pengguna memantau stok barang, gudang, pemindahan barang, dan aktivitas persediaan lainnya.',
            ],

            [
                'fitur',
                'Apakah Akunta memiliki laporan keuangan?',
                'Ya. Akunta menyediakan berbagai laporan bisnis dan keuangan yang membantu pengguna memantau kondisi dan aktivitas perusahaan.',
            ],

            [
                'fitur',
                'Apakah data transaksi dapat dilihat kembali?',
                'Data transaksi yang telah dicatat dapat ditelusuri kembali melalui fitur dan laporan terkait sesuai dengan hak akses pengguna.',
            ],

            /* PEMBAYARAN */

            [
                'pembayaran',
                'Bagaimana cara melakukan pembayaran langganan?',
                'Pembayaran dilakukan berdasarkan paket layanan yang dipilih. Informasi pembayaran akan diberikan selama proses aktivasi atau perpanjangan layanan.',
            ],

            [
                'pembayaran',
                'Metode pembayaran apa saja yang diterima?',
                'Metode pembayaran mengikuti pilihan yang tersedia pada layanan Akunta. Untuk informasi terbaru, Anda dapat menghubungi tim kami.',
            ],

            [
                'pembayaran',
                'Apakah tersedia pembayaran bulanan dan tahunan?',
                'Pilihan periode pembayaran mengikuti paket yang tersedia. Informasi lengkap mengenai periode langganan dapat dilihat melalui halaman Harga.',
            ],

            [
                'pembayaran',
                'Bagaimana jika pembayaran saya belum terkonfirmasi?',
                'Pastikan informasi pembayaran telah sesuai. Jika pembayaran belum terkonfirmasi, hubungi tim Akunta dengan menyertakan informasi transaksi.',
            ],

            [
                'pembayaran',
                'Apakah saya mendapatkan bukti pembayaran?',
                'Informasi dan bukti pembayaran dapat diberikan sesuai dengan proses transaksi dan layanan yang digunakan.',
            ],

            [
                'pembayaran',
                'Apakah ada biaya tambahan selain biaya langganan?',
                'Informasi mengenai biaya tambahan dan ketentuan layanan dapat dikonfirmasi kepada tim Akunta sebelum memilih paket.',
            ],

            /* KEAMANAN */

            [
                'keamanan',
                'Apakah data bisnis saya aman di Akunta?',
                'Akunta dirancang dengan memperhatikan keamanan dan pengelolaan akses pengguna untuk membantu menjaga informasi bisnis.',
            ],

            [
                'keamanan',
                'Apakah Akunta bisa digunakan oleh lebih dari satu pengguna?',
                'Ya, akses beberapa pengguna dapat disesuaikan dengan paket dan kebutuhan bisnis Anda.',
            ],

            [
                'keamanan',
                'Apakah setiap pengguna dapat memiliki hak akses berbeda?',
                'Hak akses pengguna dapat disesuaikan agar setiap pengguna hanya dapat mengakses fitur dan informasi yang sesuai dengan perannya.',
            ],

            [
                'keamanan',
                'Bagaimana jika saya lupa password?',
                'Gunakan proses pemulihan akun yang tersedia atau hubungi tim Akunta apabila Anda membutuhkan bantuan lebih lanjut.',
            ],

            [
                'keamanan',
                'Apakah aktivitas pengguna dapat dipantau?',
                'Beberapa aktivitas dalam sistem dapat tercatat sehingga pengelolaan pengguna dan penggunaan sistem menjadi lebih terstruktur.',
            ],

            /* LAINNYA */

            [
                'lainnya',
                'Apa itu Akunta?',
                'Akunta adalah solusi digital yang membantu bisnis mengelola kebutuhan administrasi dan keuangan secara lebih terstruktur, praktis, dan efisien.',
            ],

            [
                'lainnya',
                'Bisnis seperti apa yang cocok menggunakan Akunta?',
                'Akunta dapat digunakan oleh berbagai jenis bisnis yang membutuhkan pengelolaan transaksi, keuangan, persediaan, dan laporan secara lebih terstruktur.',
            ],

            [
                'lainnya',
                'Apakah Akunta cocok untuk UMKM?',
                'Ya. Akunta dapat membantu UMKM mengelola aktivitas bisnis dan pencatatan secara lebih terorganisir.',
            ],

            [
                'lainnya',
                'Apakah tersedia bantuan untuk pengguna baru?',
                'Tim Akunta dapat membantu memberikan informasi dan arahan awal mengenai penggunaan layanan.',
            ],

            [
                'lainnya',
                'Bagaimana cara menghubungi tim Akunta?',
                'Anda dapat menghubungi tim Akunta melalui halaman Kontak, WhatsApp, telepon, atau email yang tersedia.',
            ],

            [
                'lainnya',
                'Apakah semua paket sudah termasuk dukungan teknis?',
                'Informasi mengenai cakupan dukungan teknis pada setiap paket dapat dikonfirmasi kepada tim Akunta.',
            ],

        ];

        /* =========================
           FAQ YANG TAMPIL DI HOME
        ========================= */

        $homeQuestions = [
            'Apa itu Akunta?',
            'Bagaimana cara membuat akun di Akunta?',
            'Apakah Akunta bisa digunakan secara gratis?',
            'Fitur apa saja yang tersedia di Akunta?',
            'Bagaimana cara membuat invoice di Akunta?',
        ];

        /* =========================
           FAQ YANG TAMPIL DI HARGA
        ========================= */

        $pricingQuestions = [
            'Apakah ada biaya tambahan selain biaya langganan?',
            'Apakah paket Akunta bisa diubah?',
            'Metode pembayaran apa saja yang diterima?',
            'Apakah semua paket sudah termasuk dukungan teknis?',
        ];

        /* =========================
           SIMPAN KE DATABASE
        ========================= */

        foreach ($faqs as $index => $faq) {

            [$category, $question, $answer] = $faq;

            Faq::firstOrCreate(
                ['question' => $question],
                [
                    'faq_category_id' => $categoryIds[$category],
                    'answer' => $answer,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'show_on_faq' => true,
                    'show_on_home' => in_array(
                        $question,
                        $homeQuestions,
                        true
                    ),
                    'show_on_pricing' => in_array(
                        $question,
                        $pricingQuestions,
                        true
                    ),
                ]
            );
        }
    }
}
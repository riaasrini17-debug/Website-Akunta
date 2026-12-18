<x-filament-widgets::widget>

    @php
        $data = $this->getOverviewData();

        $cards = [
            [
                'label' => 'Fitur Utama',
                'value' => $data['features'],
                'icon' => 'bi-layers',
                'description' => 'Fitur aktif halaman Home',
            ],
            [
                'label' => 'Produk & Fitur',
                'value' => $data['products'],
                'icon' => 'bi-box-seam',
                'description' => 'Produk dalam katalog',
            ],
            [
                'label' => 'Paket Harga',
                'value' => $data['pricing'],
                'icon' => 'bi-wallet2',
                'description' => 'Paket berlangganan aktif',
            ],
            [
                'label' => 'Total Klien',
                'value' => $data['clients'],
                'icon' => 'bi-buildings',
                'description' => 'Klien aktif Akunta',
            ],
        ];
    @endphp

    <div class="ak-dashboard">

        {{-- WELCOME --}}
        <div class="ak-dashboard-welcome">

            <div>
                <h2>Selamat datang, Admin Akunta!</h2>

                <p>
                    Kelola dan pantau informasi website Akunta
                    dalam satu tempat.
                </p>
            </div>

            <div class="ak-welcome-icon">
                <i class="bi bi-grid-1x2"></i>
            </div>

        </div>

        {{-- STATISTIK --}}
        <div class="ak-dashboard-grid">

            @foreach($cards as $card)

                <div class="ak-stat-card">

                    <div class="ak-stat-icon">
                        <i class="bi {{ $card['icon'] }}"></i>
                    </div>

                    <div class="ak-stat-label">
                        {{ $card['label'] }}
                    </div>

                    <div class="ak-stat-value">
                        {{ $card['value'] }}
                    </div>

                    <div class="ak-stat-description">
                        {{ $card['description'] }}
                    </div>

                </div>

            @endforeach

            {{-- FAQ --}}
            <div class="ak-stat-card ak-faq-card">

                <div class="ak-faq-header">

                    <div class="ak-stat-icon">
                        <i class="bi bi-question-circle"></i>
                    </div>

                    <div class="ak-stat-label">
                        Total FAQ
                    </div>

                </div>

                <div class="ak-stat-value">
                    {{ $data['faqs'] }}
                </div>

                <div class="ak-faq-divider"></div>

                <div class="ak-faq-grid">

                    <div class="ak-faq-stat">
                        <span>Halaman FAQ</span>
                        <strong>{{ $data['faqPage'] }}</strong>
                    </div>

                    <div class="ak-faq-stat">
                        <span>Home</span>
                        <strong>{{ $data['faqHome'] }}</strong>
                    </div>

                    <div class="ak-faq-stat">
                        <span>Harga</span>
                        <strong>{{ $data['faqPricing'] }}</strong>
                    </div>

                </div>

            </div>

        </div>

    </div>

</x-filament-widgets::widget>
@extends('layouts.app')

@section('title', 'Harga - Akunta')
@section('meta', 'Pilih paket Akunta yang sesuai dengan kebutuhan bisnis Anda dengan pilihan harga yang fleksibel dan transparan.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/harga.css') }}">
@endpush

@section('content')

@php
    $whatsappNumber = '6281234567890';

    

    

    $priceFaqs = [
        'Apakah ada biaya tambahan selain biaya langganan?',
        'Apakah bisa upgrade atau downgrade paket?',
        'Metode pembayaran apa saja yang tersedia?',
        'Apakah semua paket sudah termasuk dukungan teknis?',
    ];
@endphp


{{-- =====================================================
    HERO
===================================================== --}}
<section class="ak-pricing-hero">

    <div class="container">

        <div class="row align-items-center g-4 g-lg-5">

            <div class="col-lg-5">

                <div class="ak-pricing-hero-copy">

                    <span class="ak-pricing-eyebrow">
                        PAKET & HARGA
                    </span>

                    <h1>
                        Solusi Keuangan yang
                        Fleksibel untuk
                        <span>Setiap Tahap Bisnis Anda</span>
                    </h1>

                    <p>
                        Pilih paket yang sesuai dengan kebutuhan bisnis Anda.
                        Semua paket dirancang dengan harga yang transparan dan
                        fitur lengkap agar bisnis Anda dapat berkembang dengan
                        lebih mudah.
                    </p>

                    <div class="ak-pricing-benefits">

                        <span>
                            <b>✓</b>
                            Tanpa biaya tersembunyi
                        </span>

                        <span>
                            <b>✓</b>
                            Mulai kapan saja
                        </span>

                        <span>
                            <b>✓</b>
                            Dukungan tim profesional
                        </span>

                    </div>

                </div>

            </div>


            <div class="col-lg-7">

                <div class="ak-pricing-hero-visual">

                    <span class="ak-pricing-blob blob-one"></span>
                    <span class="ak-pricing-blob blob-two"></span>
                    <span class="ak-pricing-dots"></span>

                    <img
                        src="{{ asset('assets/fitur/fitur-statistik.png') }}"
                        alt="Dashboard Akunta"
                        class="ak-pricing-hero-image">

                    

                    <div class="ak-pricing-note">
                        Kelola bisnis<br>
                        lebih mudah<br>
                        dengan Akunta
                        <span>↘</span>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
    PACKAGE SECTION
===================================================== --}}
<section class="ak-pricing-section">

    <div class="container">

        <div class="ak-pricing-heading text-center">

            <span class="ak-pricing-eyebrow">
                PAKET & HARGA
            </span>

            <h2>
                Pilih Paket yang Sesuai untuk Bisnis Anda
            </h2>

            <p>
                Semua paket dirancang fleksibel dengan harga transparan
                dan fitur yang dapat mendukung pertumbuhan bisnis Anda.
            </p>

        </div>


        {{-- TOGGLE --}}
        <div class="ak-pricing-toggle">

            <button
                type="button"
                class="price-toggle active"
                data-type="monthly">

                Bulanan

            </button>

            <button
                type="button"
                class="price-toggle"
                data-type="yearly">

                Tahunan

            </button>

            @php
                $discounts = [];

                foreach ($packages->get('monthly', collect()) as $monthly) {

                    $yearly = $packages->get('yearly', collect())
                        ->firstWhere(
                            'pricing_plan_id',
                            $monthly->pricing_plan_id
                        );

                    if (
                        $yearly &&
                        !$monthly->is_custom_price &&
                        !$yearly->is_custom_price &&
                        $monthly->price > 0 &&
                        $yearly->price !== null
                    ) {
                        $discounts[] = (
                            1 - ($yearly->price / ($monthly->price * 12))
                        ) * 100;
                    }
                }

                $maxDiscount = floor(
                    round(max([0, ...$discounts]), 8)
                );
            @endphp

            @if ($maxDiscount > 0)

                <span class="discount-pill">
                    Hemat hingga {{ $maxDiscount }}%
                </span>

            @endif

        </div>


        {{-- PACKAGE CARDS --}}

        @foreach (['monthly' => 'bulan', 'yearly' => 'tahun'] as $period => $periodLabel)

            <div
                class="row g-4 ak-pricing-cards
                {{ $period === 'yearly' ? 'd-none' : '' }}"
                data-price-period="{{ $period }}">

                @forelse ($packages->get($period, collect()) as $package)

                    <div class="col-lg-4">

                        <article
                            class="ak-price-card
                            {{ $package->is_popular ? 'is-popular' : '' }}">

                            @if ($package->is_popular)

                                <div class="ak-popular-badge">
                                    ★ {{ $package->popular_label }}
                                </div>

                            @endif

                            <div class="ak-package-head">

                                <div
                                    class="ak-package-icon"
                                    style="
                                        color: {{ $package->icon_color }};
                                        background: {{ $package->icon_background }};
                                    ">

                                    <i class="bi {{ $package->icon }}"></i>

                                </div>

                                <div>

                                    <h3>
                                        {{ $package->name }}
                                    </h3>

                                    <p>
                                        {{ $package->description }}
                                    </p>

                                </div>

                            </div>

                            <div class="ak-package-price">

                                @if ($package->is_custom_price)

                                    <strong>
                                        {{ $package->custom_price_text }}
                                    </strong>

                                @elseif ($package->price !== null)

                                    <strong>
                                        Rp {{ number_format(
                                            $package->price, 0, ',', '.'
                                        ) }}
                                    </strong>

                                    <span>
                                        / <small>{{ $periodLabel }}</small>
                                    </span>

                                @else

                                    <strong>Hubungi Kami</strong>

                                @endif

                            </div>

                            <ul class="ak-package-list">

                                @foreach ($package->features ?? [] as $feature)

                                    <li>
                                        {{ $feature }}
                                    </li>

                                @endforeach

                            </ul>

                            @php
                                $waMessage = urlencode(
                                    $package->whatsapp_message
                                    ?: 'Halo Akunta, saya tertarik dengan ' .
                                    $package->name . ' ' .
                                    $periodLabel . '.'
                                );
                            @endphp

                            <a
                                href="https://wa.me/{{ $whatsappNumber }}?text={{ $waMessage }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="ak-package-button
                                {{ $package->is_popular ? 'button-filled' : '' }}">

                                <i class="bi bi-whatsapp"></i>

                                {{ $package->button_text }}

                            </a>

                        </article>

                    </div>

                @empty

                    <div class="col-12 text-center py-4">
                        Belum ada paket yang tersedia.
                    </div>

                @endforelse

            </div>

        @endforeach

    </div>

</section>



{{-- =====================================================
    COMPARISON
===================================================== --}}
<section class="ak-comparison-section">

    <div class="container">

        <div class="ak-comparison-header">

            <h2>
                Perbandingan Fitur Paket
            </h2>

            <a href="{{ url('/produk-fitur') }}">
                Lihat Detail Fitur →
            </a>

        </div>


        <div class="ak-comparison-table-wrap">

            <table class="ak-comparison-table">

                <thead>

                    <tr>

                        <th>Fitur</th>

                        @foreach ($comparisonPlans as $plan)

                            <th class="{{ $plan->slug === 'bisnis'
                                ? 'highlight-column' : '' }}">

                                {{ $plan->short_name }}

                            </th>

                        @endforeach

                    </tr>

                </thead>

                <tbody>

                    @forelse ($comparison as $row)

                        <tr>

                            <td>
                                {{ $row->name }}
                            </td>

                            @foreach ($comparisonPlans as $plan)

                                @php
                                    $value = $row->values
                                        ->firstWhere(
                                            'pricing_plan_id',
                                            $plan->id
                                        );
                                @endphp

                                <td class="{{ $plan->slug === 'bisnis'
                                    ? 'highlight-column' : '' }}">

                                    @if ($value?->value_type === 'available')

                                        <span class="compare-check">
                                            ✓
                                        </span>

                                    @elseif ($value?->value_type === 'text')

                                        {{ $value->value_text }}

                                    @else

                                        <span class="compare-empty">
                                            –
                                        </span>

                                    @endif

                                </td>

                            @endforeach

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ $comparisonPlans->count() + 1 }}">
                                Belum ada perbandingan fitur.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</section>



{{-- =====================================================
    PRICING FAQ
===================================================== --}}
<section class="ak-pricing-faq">

    <div class="container">

        <div class="row align-items-center g-4 g-lg-5">

            <div class="col-lg-5">

                <div class="ak-pricing-faq-copy">

                    <span class="ak-pricing-eyebrow">
                        PERTANYAAN SEPUTAR HARGA
                    </span>

                    <div class="ak-faq-copy-inner">

                        <div class="ak-faq-icon-box">
                            <span>?</span>
                        </div>

                        <h2>
                            Masih Punya Pertanyaan?
                        </h2>

                        <p>
                            Temukan jawaban seputar paket, harga, pembayaran,
                            dan penggunaan Akunta yang paling sering ditanyakan.
                        </p>

                    </div>

                </div>

            </div>


            <div class="col-lg-7">

                <div class="ak-price-faq-side">

                    <div class="ak-price-faq-top">
                        <a href="{{ url('/faq') }}">
                            Lihat Semua FAQ →
                        </a>
                    </div>

                    <div class="ak-price-faq-list">

                        @foreach($priceFaqs as $faq)

                            <a
                                href="{{ url('/faq') }}"
                                class="ak-price-faq-item">

                                <span>{{ $faq }}</span>
                                <b>+</b>

                            </a>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



@include('public.partials.cta')



<script>
document.addEventListener('DOMContentLoaded', function () {

    const buttons = document.querySelectorAll('.price-toggle');

    const packageGroups = document.querySelectorAll(
        '[data-price-period]'
    );

    buttons.forEach(function (button) {

        button.addEventListener('click', function () {

            buttons.forEach(function (btn) {
                btn.classList.remove('active');
            });

            button.classList.add('active');

            const selectedPeriod = button.dataset.type;

            packageGroups.forEach(function (group) {

                group.classList.toggle(
                    'd-none',
                    group.dataset.pricePeriod !== selectedPeriod
                );

            });

        });

    });

});
</script>

@endsection
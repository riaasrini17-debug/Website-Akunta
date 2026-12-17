@extends('layouts.app')

@section('title', 'Produk & Fitur - Akunta')

@section('meta',
    'Temukan fitur Akunta untuk membantu pengelolaan keuangan, penjualan,
    pembelian, persediaan, aset, laporan, dan operasional bisnis dalam satu platform.'
)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/fitur.css') }}">
@endpush


@section('content')

@php

        $imageUrl = static function ($path) {
        if (blank($path)) {
            return asset('assets/fitur-baru/ft-1.webp');
        }

        if (
            str_starts_with($path, 'assets/') ||
            str_starts_with($path, 'storage/')
        ) {
            return asset($path);
        }

        return asset('storage/' . $path);
    };

    $categories = collect([
        [
            'title' => 'Semua Fitur',
            'icon' => 'bi-grid-fill',
            'category' => 'semua',
        ],
    ])->concat(
        $categories->map(function ($category) {
            return [
                'title' => $category->name,
                'icon' => $category->icon,
                'category' => $category->slug,
            ];
        })
    )->values()->all();

    $features = $features->map(function ($feature) use ($imageUrl) {

        $sections = $feature->detail_sections ?? [];

        return [
            'id' => $sections['catalog_id'] ?? $feature->slug,
            'slug' => $feature->slug,
            'title' => $feature->name,
            'icon' => $feature->icon,
            'class' => $sections['catalog_class'] ?? 'orange',
            'category' => $feature->category?->slug ?? 'lainnya',
            'image' => $imageUrl($feature->image),
            'description' => $feature->description,
            'icon_color' => $feature->icon_color,
            'icon_background' => $feature->icon_background,
        ];

    })->values()->all();


    $settings = $settings->map(function ($setting) {

        return [
            'icon' => $setting->icon,
            'title' => $setting->name,
            'text' => $setting->description,
            'slug' => $setting->slug,
            'icon_color' => $setting->icon_color,
            'icon_background' => $setting->icon_background,
        ];

    })->values()->all();

    $advantages = $advantages->map(function ($advantage) {

        return [
            'icon' => $advantage->icon,
            'title' => $advantage->name,
            'text' => $advantage->description,
            'icon_color' => $advantage->icon_color,
            'icon_background' => $advantage->icon_background,
        ];

    })->values()->all();

@endphp


<div class="ak-feature-page">


{{-- =====================================================
    HERO
===================================================== --}}

<section class="ak-feature-hero">

    <div class="container">

        <div class="ak-feature-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>›</span>
            <strong>Produk & Fitur</strong>
        </div>


        <div class="row align-items-center gy-4 gx-lg-5">

            <div class="col-lg-5">

                <div class="ak-feature-hero-copy">

                    <span class="ak-feature-eyebrow">
                        PRODUK & FITUR
                    </span>

                    <h1>
                        Solusi Lengkap untuk
                        Mengelola Keuangan dan
                        <span>Operasional Bisnis</span>
                    </h1>

                    <p>
                        Dari pencatatan transaksi hingga laporan keuangan,
                        semua fitur Akunta dirancang untuk membantu bisnis Anda
                        bekerja lebih efisien, terintegrasi, dan berkembang
                        lebih cepat.
                    </p>


                    <div class="ak-feature-actions">

                        <button
                            type="button"
                            class="ak-feature-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#demoModal">

                            Coba Gratis Sekarang
                            <span>→</span>

                        </button>


                        <a
                            href="#semua-fitur"
                            class="ak-feature-secondary">

                            Lihat Semua Fitur

                        </a>

                    </div>

                </div>

            </div>


            <div class="col-lg-7">

                <div class="ak-feature-hero-media">

                    <span class="ak-feature-hero-blob blob-one"></span>
                    <span class="ak-feature-hero-blob blob-two"></span>
                    <span class="ak-feature-dots dots-one"></span>
                    <span class="ak-feature-dots dots-two"></span>


                    <img
                        src="{{ asset('assets/fitur-baru/hero-2.webp') }}"
                        alt="Dashboard Akunta"
                        class="ak-feature-hero-image"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async">

                    <div class="ak-feature-float-card float-one">

                        <span class="green">
                            <i class="bi bi-wallet-fill"></i>
                        </span>

                        <p>
                            Kas & Bank
                            <small>Pantau arus kas real-time</small>
                        </p>

                    </div>


                    <div class="ak-feature-float-card float-two">

                        <span class="orange">
                            <i class="bi bi-box-seam-fill"></i>
                        </span>

                        <p>
                            Persediaan
                            <small>Kelola stok dengan mudah</small>
                        </p>

                    </div>


                    <div class="ak-feature-float-card float-three">

                        <span class="blue">
                            <i class="bi bi-bar-chart-fill"></i>
                        </span>

                        <p>
                            Laporan
                            <small>Hasilkan laporan otomatis</small>
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>




@php
    
        $highlightSlides = $highlightSlides->map(
            function ($feature) use ($imageUrl) {

                return [
                    'name' => $feature->name,

                    'title' => $feature->featured_title
                        ?: $feature->name,

                    'description' => $feature->featured_description
                        ?: $feature->description,

                    'image' => $imageUrl(
                        $feature->featured_image ?: $feature->image
                    ),

                    'slug' => $feature->slug,

                    'bullets' => $feature->featured_points ?? [],

                    'url' => route('feature.detail', [
                        'slug' => $feature->slug,
                    ]),
                ];

            }
        )->values()->all();
    
@endphp

{{-- =====================================================
    FEATURED DASHBOARD
===================================================== --}}

{{-- =====================================================
    FEATURE HIGHLIGHT SLIDER
===================================================== --}}
@if(count($highlightSlides) > 0)

<section class="ak-feature-highlight" id="feature-highlight">

    <div class="container">

        <div
            class="row align-items-center gy-4 gx-lg-5 ak-highlight-transition"
            id="highlightSlideContent">

            {{-- IMAGE --}}
            <div class="col-lg-6">

                <div class="ak-highlight-media">

                    <span class="ak-highlight-blob"></span>

                    <img
                        id="highlightImage"
                        src="{{ $highlightSlides[0]['image'] }}"
                        alt="{{ $highlightSlides[0]['name'] }} Akunta"
                        loading="lazy"
                        decoding="async">

                </div>

            </div>


            {{-- CONTENT --}}
            <div class="col-lg-6">

                <div class="ak-highlight-copy">

                    <span class="ak-feature-eyebrow">
                        FITUR UNGGULAN
                    </span>


                    <h2 id="highlightTitle" style="white-space: pre-line;">
                        {{ $highlightSlides[0]['title'] }}
                    </h2>


                    <p id="highlightDescription">
                        {{ $highlightSlides[0]['description'] }}
                    </p>


                    <ul id="highlightBullets">

                        @foreach($highlightSlides[0]['bullets'] as $bullet)

                            <li>
                                {{ $bullet }}
                            </li>

                        @endforeach

                    </ul>


                    <a
                        id="highlightLink"
                        href="{{ route('feature.detail', [
                            'slug' => $highlightSlides[0]['slug']
                        ]) }}"
                        class="ak-highlight-button">

                        Pelajari Lebih Lanjut
                        <span>→</span>

                    </a>


                    {{-- SLIDER CONTROL --}}
                    <div class="ak-highlight-controls">

                        <button
                            type="button"
                            class="ak-highlight-arrow"
                            id="highlightPrev"
                            aria-label="Fitur sebelumnya">

                            <i class="bi bi-chevron-left"></i>

                        </button>


                        <div
                            class="ak-highlight-dots"
                            id="highlightDots">
                        </div>


                        <button
                            type="button"
                            class="ak-highlight-arrow"
                            id="highlightNext"
                            aria-label="Fitur berikutnya">

                            <i class="bi bi-chevron-right"></i>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
@endif




{{-- =====================================================
    ALL FEATURES
===================================================== --}}

<section
    class="ak-all-features"
    id="semua-fitur">

    <div class="container">

        <div class="ak-all-feature-heading">

            <span class="ak-feature-eyebrow">
                SEMUA FITUR AKUNTA
            </span>

            <h2>
                Solusi Lengkap untuk Setiap Kebutuhan Bisnis
            </h2>

            <p>
                Pilih fitur yang sesuai dengan kebutuhan bisnis Anda.
                Semua fitur terintegrasi dalam satu platform.
            </p>

        </div>

        {{-- =====================================================
            CATEGORY
        ===================================================== --}}

        <section class="ak-feature-category">

            <div class="container">

                <div class="ak-feature-category-box">

                    @foreach($categories as $index => $category)

                        <a
                                href="#"
                                class="ak-feature-category-item {{ $index === 0 ? 'active' : '' }}"
                                data-category="{{ $category['category'] }}">

                            <i class="bi {{ $category['icon'] }}"></i>

                            <span>
                                {{ $category['title'] }}
                            </span>

                        </a>

                    @endforeach

                </div>

            </div>

        </section>

        <div class="row g-3">

            @foreach($features as $feature)

                <div class="col-md-6 col-lg-4 ak-feature-filter-item"
                     data-category="{{ $feature['category'] }}">

                    <a
                        href="{{ route('feature.detail', ['slug' => $feature['slug']]) }}"
                        class="ak-feature-card-link-wrapper">

                        <article
                            class="ak-feature-card"
                            id="{{ $feature['id'] }}">

                            <div class="ak-feature-card-top">

                                <span
                                    class="ak-feature-card-icon {{ $feature['class'] }}"
                                    style="
                                        color: {{ $feature['icon_color'] }};
                                        background: {{ $feature['icon_background'] }};
                                    ">

                                    <i class="bi {{ $feature['icon'] }}"></i>

                                </span>

                                <div class="ak-feature-card-copy">

                                    <h3>
                                        {{ $feature['title'] }}
                                    </h3>

                                    <p>
                                        {{ $feature['description'] }}
                                    </p>

                                </div>

                            </div>


                            <div class="ak-feature-card-preview">

                                <img
                                    src="{{ $feature['image'] }}"
                                    alt="{{ $feature['title'] }} Akunta"
                                    loading="lazy"
                                    decoding="async">

                            </div>


                            <span class="ak-feature-card-link">

                                Pelajari Lebih Lanjut
                                <span>→</span>

                            </span>

                        </article>

                    </a>

                </div>

            @endforeach

        </div>

    </div>

</section>



{{-- =====================================================
    SETTINGS
===================================================== --}}

<section class="ak-feature-settings">

    <div class="container">

        <div class="ak-settings-wrap">

            <div class="ak-settings-heading">

                <span class="ak-feature-eyebrow">
                    PENGATURAN & AKSES
                </span>

                <h2>
                    Kelola Detail Bisnis dengan Lebih Fleksibel
                </h2>

                <p>
                    Atur preferensi, penomoran, hak akses, dan kebutuhan
                    administrasi lainnya sesuai kebutuhan perusahaan Anda.
                </p>

            </div>


            <div class="ak-settings-grid">

                @foreach($settings as $item)

                    <article class="ak-setting-card">

                        <span
                            class="ak-setting-icon"
                            style="
                                color: {{ $item['icon_color'] }};
                                background: {{ $item['icon_background'] }};
                            ">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </span>

                        <h3>
                            {{ $item['title'] }}
                        </h3>

                        <p>
                            {{ $item['text'] }}
                        </p>

                        

                    </article>

                @endforeach

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
    WHY AKUNTA
===================================================== --}}

<section class="ak-feature-advantages">

    <div class="container">

        <div class="ak-advantages-heading">

            <span class="ak-feature-eyebrow">
                MENGAPA MEMILIH AKUNTA
            </span>

            <h2>
                Lebih dari Sekadar Software Akuntansi
            </h2>

            <p>
                Kami berkomitmen untuk memberikan solusi terbaik
                bagi pengelolaan bisnis Anda.
            </p>

        </div>


        <div class="ak-advantages-grid">

            @foreach($advantages as $item)

                <article class="ak-advantage-card">

                    <span
                        class="ak-advantage-icon"
                        style="
                            color: {{ $item['icon_color'] }};
                            background: {{ $item['icon_background'] }};
                        ">
                        <i class="bi {{ $item['icon'] }}"></i>
                    </span>

                    <div>

                        <h3>
                            {{ $item['title'] }}
                        </h3>

                        <p>
                            {{ $item['text'] }}
                        </p>

                    </div>

                </article>

            @endforeach

        </div>

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const slides = {{ \Illuminate\Support\Js::from($highlightSlides) }};

if (slides.length > 0) {

/* PRELOAD SEMUA GAMBAR */
slides.forEach(function (slide) {

    const preloadImage = new Image();

    preloadImage.src = slide.image;


});


let currentSlide = 0;
let autoSlide;
let isAnimating = false;


    const slideContent =
        document.getElementById('highlightSlideContent');

    const image =
        document.getElementById('highlightImage');

    const title =
        document.getElementById('highlightTitle');

    const description =
        document.getElementById('highlightDescription');

    const bullets =
        document.getElementById('highlightBullets');

    const link =
        document.getElementById('highlightLink');

    const dotsContainer =
        document.getElementById('highlightDots');

    const prevButton =
        document.getElementById('highlightPrev');

    const nextButton =
        document.getElementById('highlightNext');


    /* =========================================
       CREATE DOTS
    ========================================= */

    slides.forEach((slide, index) => {

        const dot = document.createElement('button');

        dot.type = 'button';

        dot.className =
            'ak-highlight-dot' +
            (index === 0 ? ' active' : '');

        dot.setAttribute(
            'aria-label',
            'Tampilkan ' + slide.name
        );


        dot.addEventListener('click', function () {

            changeSlide(index);

            restartAutoSlide();

        });


        dotsContainer.appendChild(dot);

    });


    /* =========================================
       CHANGE SLIDE
    ========================================= */

    function changeSlide(index) {

        if (isAnimating) return;

        isAnimating = true;


        currentSlide = index;


        if (currentSlide < 0) {
            currentSlide = slides.length - 1;
        }


        if (currentSlide >= slides.length) {
            currentSlide = 0;
        }


        const slide = slides[currentSlide];


        /* FADE OUT */
        slideContent.classList.add('is-changing');


        setTimeout(function () {

            /* GANTI KONTEN */
            image.src = slide.image;
            image.alt = slide.name + ' Akunta';

            title.textContent  = slide.title;

            description.textContent =
                slide.description;


            bullets.innerHTML = '';


            slide.bullets.forEach(function (bullet) {

                const li =
                    document.createElement('li');

                li.textContent = bullet;

                bullets.appendChild(li);

            });


            link.href = slide.url;


            /* UPDATE DOT */
            document
                .querySelectorAll('.ak-highlight-dot')
                .forEach(function (dot, dotIndex) {

                    dot.classList.toggle(
                        'active',
                        dotIndex === currentSlide
                    );

                });


            /* FADE IN */
            requestAnimationFrame(function () {

                requestAnimationFrame(function () {

                    slideContent.classList.remove(
                        'is-changing'
                    );

                });

            });


            setTimeout(function () {

                isAnimating = false;

            }, 420);


        }, 300);

    }

    /* =========================================
       BUTTON
    ========================================= */

    prevButton.addEventListener('click', function () {

        changeSlide(currentSlide - 1);

        restartAutoSlide();

    });


    nextButton.addEventListener('click', function () {

        changeSlide(currentSlide + 1);

        restartAutoSlide();

    });


    /* =========================================
       AUTO SLIDE
    ========================================= */

    function startAutoSlide() {

        if (slides.length <= 1) {
            return;
        }

        autoSlide = setInterval(function () {

            changeSlide(currentSlide + 1);

        }, 3500);

    }


    function restartAutoSlide() {

        clearInterval(autoSlide);

        startAutoSlide();

    }


    startAutoSlide();


    /* PAUSE SAAT CURSOR DI SECTION */

    const highlightSection =
        document.getElementById('feature-highlight');


    highlightSection.addEventListener(
        'mouseenter',
        function () {

            clearInterval(autoSlide);

        }
    );


    highlightSection.addEventListener(
        'mouseleave',
        function () {

            restartAutoSlide();

        }
    );
}
    /* =========================================
    FILTER FEATURE CATEGORY
    ========================================= */

    const featureCategoryButtons =
        document.querySelectorAll('.ak-feature-category-item');

    const featureItems =
        document.querySelectorAll('.ak-feature-filter-item');


    featureCategoryButtons.forEach(function (button) {

        button.addEventListener('click', function (event) {

            event.preventDefault();

            const selectedCategory =
                button.dataset.category;


            /* ACTIVE BUTTON */
            featureCategoryButtons.forEach(function (item) {
                item.classList.remove('active');
            });

            button.classList.add('active');


            /* FILTER CARD */
            featureItems.forEach(function (item) {

                const featureCategory =
                    item.dataset.category;

                if (
                    selectedCategory === 'semua' ||
                    featureCategory === selectedCategory
                ) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }

            });

        });
});

});
</script>

@include('public.partials.cta')


</div>

@endsection
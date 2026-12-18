@extends('layouts.app')

@section('title', ' FAQ - Akunta')

@section('meta', 'Hubungi tim Akunta dan temukan jawaban atas pertanyaan umum seputar akun, fitur, pembayaran, keamanan, dan penggunaan Akunta.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faq.css') }}">
@endpush


@section('content')







{{-- =====================================================
    FAQ SECTION
===================================================== --}}

<section
    class="ak-contact-faq"
    id="faq">


    <span class="ak-faq-shape ak-faq-shape-left"></span>
    <span class="ak-faq-shape ak-faq-shape-right"></span>


    <div class="container">


        {{-- FAQ HEADER --}}
        <div class="ak-contact-faq-heading">


            <span class="ak-contact-faq-eyebrow">
                FAQ
            </span>


            <h2>
                Pertanyaan yang
                <span>Sering Diajukan</span>
            </h2>


            <p>
                Temukan jawaban untuk pertanyaan umum seputar Akunta.
                Jika Anda tidak menemukan jawaban yang dicari,
                silakan hubungi kami.
            </p>


        </div>



        {{-- =================================================
            SEARCH
        ================================================= --}}

        <div class="ak-contact-faq-search">


            <span class="ak-faq-search-icon">
                ⌕
            </span>


            <input
                type="search"
                id="faqSearch"
                placeholder="Cari pertanyaan di sini..."
                autocomplete="off"
                aria-label="Cari pertanyaan">


            <button
                type="button"
                id="faqSearchButton">

                Cari

            </button>


        </div>



        {{-- =================================================
            CATEGORY
        ================================================= --}}

        <div class="ak-contact-faq-category">

            <button
                type="button"
                class="active"
                data-category="semua">

                Semua
            </button>

            @foreach($faqCategories as $category)

                <button
                    type="button"
                    data-category="{{ $category->slug }}">

                    {{ $category->name }}
                </button>

            @endforeach

        </div>



        {{-- =================================================
            FAQ GRID
        ================================================= --}}

        <div
            class="row g-3 ak-contact-faq-grid"
            id="contactFaqAccordion">


            @foreach($faqs as $index => $faq)


                <div
                    class="col-lg-6 ak-contact-faq-column"
                    data-category="{{ $faq['category'] }}"
                    data-question="{{ strtolower($faq['question']) }}">


                    <div class="ak-contact-faq-item">


                        {{-- QUESTION --}}
                        <button
                            type="button"
                            class="ak-contact-faq-question"
                            aria-expanded="false">

                        
                            <span class="ak-contact-faq-question-text">

                                {{ $faq['question'] }}

                            </span>



                            <span class="ak-contact-faq-plus">

                                +

                            </span>


                        </button>



                        {{-- ANSWER --}}
                        <div class="ak-contact-faq-answer">


                            <p>

                                {{ $faq['answer'] }}

                            </p>


                        </div>


                    </div>


                </div>


            @endforeach


        </div>



        {{-- SEARCH EMPTY --}}
        <div
            class="ak-contact-faq-empty"
            id="faqEmpty"
            @if(count($faqs) > 0) hidden @endif>


            <strong>
                Pertanyaan tidak ditemukan.
            </strong>


            <p>
                Coba gunakan kata kunci lain atau hubungi tim Akunta.
            </p>


        </div>


    </div>

</section>



{{-- =====================================================
    BOTTOM HELP CTA
===================================================== --}}

<section class="ak-contact-bottom-cta">


    <div class="container">


        <div class="ak-contact-bottom-box">


            <div>


                <h2>
                    Masih punya pertanyaan?
                </h2>


                <p>
                    Tim kami siap membantu Anda menemukan
                    solusi terbaik untuk bisnis Anda.
                </p>


            </div>



           <a href="{{ route('contact') }}">

                Hubungi Kami

                <span>→</span>

            </a>


        </div>


    </div>


</section>



{{-- =====================================================
    SCRIPT
===================================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {


    /* =====================================================
       FAQ ELEMENT
    ===================================================== */

    const faqItems =
        document.querySelectorAll('.ak-contact-faq-item');

    const faqColumns =
        document.querySelectorAll('.ak-contact-faq-column');

    const categoryButtons =
        document.querySelectorAll('.ak-contact-faq-category button');

    const searchInput =
        document.getElementById('faqSearch');

    const searchButton =
        document.getElementById('faqSearchButton');

    const emptyState =
        document.getElementById('faqEmpty');


    let activeCategory = 'semua';



    /* =====================================================
       ACCORDION
    ===================================================== */

    faqItems.forEach(function (item) {

        const button =
            item.querySelector('.ak-contact-faq-question');


        button.addEventListener('click', function () {

            const isActive =
                item.classList.contains('active');


            /* Tutup FAQ lain */

            faqItems.forEach(function (faq) {

                faq.classList.remove('active');

                const faqButton =
                    faq.querySelector('.ak-contact-faq-question');

                faqButton.setAttribute(
                    'aria-expanded',
                    'false'
                );

            });



            /* Buka FAQ yang dipilih */

            if (!isActive) {

                item.classList.add('active');

                button.setAttribute(
                    'aria-expanded',
                    'true'
                );

            }

        });

    });



    /* =====================================================
       FILTER FAQ
    ===================================================== */

    function filterFaq() {

        const keyword =
            searchInput.value
                .toLowerCase()
                .trim();


        let visibleCount = 0;


        faqColumns.forEach(function (column) {

            const question =
                column.dataset.question;

            const category =
                column.dataset.category;


            const categoryMatch =
                activeCategory === 'semua' ||
                category === activeCategory;


            const searchMatch =
                question.includes(keyword);


            if (categoryMatch && searchMatch) {

                column.style.display = '';

                visibleCount++;

            } else {

                column.style.display = 'none';

            }

        });


        emptyState.hidden =
            visibleCount !== 0;

    }



    /* =====================================================
       CATEGORY BUTTON
    ===================================================== */

    categoryButtons.forEach(function (button) {

        button.addEventListener('click', function () {


            activeCategory =
                button.dataset.category;


            categoryButtons.forEach(function (btn) {

                btn.classList.remove('active');

            });


            button.classList.add('active');


            filterFaq();

        });

    });



    /* =====================================================
       SEARCH INPUT
    ===================================================== */

    searchInput.addEventListener(
        'input',
        filterFaq
    );


    searchButton.addEventListener(
        'click',
        filterFaq
    );



    /* ENTER SEARCH */

    searchInput.addEventListener(
        'keydown',
        function (event) {

            if (event.key === 'Enter') {

                event.preventDefault();

                filterFaq();

            }

        }
    );


});
</script>




@endsection
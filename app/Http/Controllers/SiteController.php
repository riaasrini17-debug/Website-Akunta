<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feature;
use App\Models\CompanyValue;
use App\Models\HomeHero;
use App\Models\CompanyTimeline;
use App\Models\Client;
use App\Models\FeatureCategory;
use App\Models\ProductFeature;
use App\Models\FeatureSetting;
use App\Models\FeatureAdvantage;
use App\Models\PricingPlan;
use App\Models\PricingPlanPeriod;
use App\Models\PricingComparison;
use App\Models\Testimonial;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\ContactMessage;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\User;
use App\Models\DemoRequest;

class SiteController extends Controller
{
    public function home()
    {
        $homeFeatures = Feature::query()
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $homeHero = HomeHero::query()->first();

        $homeClients = Client::query()
            ->where('is_active', true)
            ->where('show_on_home', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $articles = $this->publishedBlogs()
            ->where('show_on_home', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(3)
            ->get()
            ->map(fn ($post) => $this->formatBlog($post))
            ->all();

        $homeFaqs = $this->activeFaqs()
            ->where('show_on_home', true)
            ->get();

        return view('public.home', compact(
            'homeFeatures',
            'homeHero',
            'homeClients',
            'articles',
            'homeFaqs'
        ));
    }

    public function about()
    {
        $companyValues = CompanyValue::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $companyTimelines = CompanyTimeline::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('public.about', compact(
            'companyValues',
            'companyTimelines'
        ));
    }

    /* =====================================================
   PRODUK & FITUR
===================================================== */

public function features()
{
    $categories = FeatureCategory::query()
        ->where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    $features = ProductFeature::query()
        ->with('category')
        ->where('is_active', true)
        ->where('show_on_catalog', true)
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    $highlightSlides = ProductFeature::query()
        ->where('is_active', true)
        ->where('show_on_featured', true)
        ->orderBy('featured_sort_order', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    $settings = FeatureSetting::query()
        ->where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'asc')
        ->get();

        $advantages = FeatureAdvantage::query()
        ->where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->orderBy('id', 'asc')
        ->get();

    return view('public.features', compact(
        'categories',
        'features',
        'highlightSlides',
        'settings',
        'advantages'
    ));
}


    /* =====================================================
    FEATURE DETAIL
    ===================================================== */

    public function featureDetail($slug)
    {
        $product = ProductFeature::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $feature = $this->formatFeatureDetail($product);

        $relatedFeatures = ProductFeature::query()
            ->where('is_active', true)
            ->where('show_on_catalog', true)
            ->where('id', '!=', $product->id)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->limit(4)
            ->get()
            ->mapWithKeys(function (ProductFeature $item) {
                return [
                    $item->slug => $this->formatFeatureDetail($item),
                ];
            })
            ->all();

        return view('public.feature-detail', [
            'feature' => $feature,
            'relatedFeatures' => $relatedFeatures,
            'slug' => $slug,
        ]);
    }


    /* =====================================================
    FORMAT DATA DETAIL FITUR
    ===================================================== */

    private function formatFeatureDetail(
        ProductFeature $product
    ): array {
        $sections = $product->detail_sections ?? [];

        return [
            'name' => $product->name,

            'title' => $product->detail_title
                ?: $product->name,

            'description' => $product->detail_description
                ?: $product->description,

            'image' => $product->detail_image
                ?: $product->image,

            'icon' => $product->icon,

            'color' => $sections['color'] ?? 'orange',

            'bullets' => $sections['bullets'] ?? [],

            'modules' => $sections['modules'] ?? [],

            'slug' => $product->slug,
        ];
    }


    public function pricing()
    {
        $packages = PricingPlanPeriod::query()
            ->with('plan')
            ->where('is_active', true)
            ->whereHas('plan', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('period');

        $comparisonPlans = PricingPlan::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $comparison = PricingComparison::query()
            ->with('values')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $priceFaqs = $this->activeFaqs()
            ->where('show_on_pricing', true)
            ->pluck('question');

        return view('public.pricing', compact(
            'packages',
            'comparisonPlans',
            'comparison',
            'priceFaqs'
        ));
    }

    public function portfolio()
    {
        $clients = Client::query()
            ->where('is_active', true)
            ->where('show_on_portfolio', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();
        
        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->where('show_on_portfolio', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('public.portfolio', compact(
            'clients',
            'testimonials'
        ));
    }

    public function blog()
    {
        $categories = BlogCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($item) => [
                'name' => $item->name,
                'icon' => $item->icon,
            ])
            ->prepend([
                'name' => 'Semua',
                'icon' => 'bi-grid-fill',
            ])
            ->values()
            ->all();

        $featuredPosts = $this->publishedBlogs()
            ->where('show_on_featured', true)
            ->orderBy('featured_sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($post) => $this->formatBlog($post))
            ->values()
            ->all();

        $featured = $featuredPosts[0] ?? null;

        $blogs = $this->publishedBlogs()
            ->where('show_on_blog', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn ($post) => $this->formatBlog($post))
            ->values()
            ->all();

        return view('public.blog', compact(
            'categories',
            'featuredPosts',
            'featured',
            'blogs'
        ));
    }

    public function blogDetail($slug)
    {
        $post = $this->publishedBlogs()
            ->where('slug', $slug)
            ->firstOrFail();

        $article = $this->formatBlog($post);

        $relatedArticles = $this->publishedBlogs()
            ->where('show_on_blog', true)
            ->where('id', '!=', $post->id)
            ->orderBy('sort_order')
            ->limit(3)
            ->get()
            ->map(fn ($item) => $this->formatBlog($item))
            ->all();

        return view('public.blog-detail', compact(
            'article',
            'slug',
            'relatedArticles'
        ));
    }

    private function publishedBlogs()
    {
        return BlogPost::query()
            ->with('category')
            ->published()
            ->where(function ($query) {
                $query->whereNull('blog_category_id')
                    ->orWhereHas('category', function ($category) {
                        $category->where('is_active', true);
                    });
            });
    }

    private function formatBlog(BlogPost $post): array
    {
        return [
            'title' => $post->title,
            'slug' => $post->slug,
            'category' => $post->category?->name ?? 'Umum',
            'image' => $post->image_url,
            'excerpt' => $post->excerpt,
            'date' => $post->published_at?->format('d M Y') ?? '',
            'content' => $post->content ?? [],
            'quote' => $post->quote,
            'tags' => $post->tags ?? [],
            'author_name' => $post->author_name,
            'author_description' => $post->author_description,
            'reading_time' => $post->reading_time,
            'read' => $post->reading_time . ' menit baca',
            'is_editor_choice' => $post->is_editor_choice,
        ];
    }


    /* =====================================================
   FAQ
===================================================== */

    public function faq()
    {
        $faqCategories = FaqCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $faqs = $this->activeFaqs()
            ->where('show_on_faq', true)
            ->get()
            ->map(fn ($faq) => [
                'category' => $faq->category->slug,
                'question' => $faq->question,
                'answer' => $faq->answer,
            ])
            ->all();

        return view('public.faq', compact(
            'faqCategories',
            'faqs'
        ));
    }

    private function activeFaqs()
    {
        return Faq::query()
            ->with('category')
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('sort_order')
            ->orderBy('id');
    }


    public function contact()
    {
        return view('public.contact');
    }


    /* =====================================================
       CONTACT
    ===================================================== */

    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'business_type' => 'nullable|in:umkm,retail,jasa,lainnya',
            'phone' => 'required|string|max:30',
            'message' => 'required|string|max:1500',
        ]);

        $data['status'] = 'baru';

        $contactMessage = ContactMessage::create($data);

        $admin = User::where('email', 'admin@akunta.id')->first();

        if ($admin) {
            Notification::make()
                ->title('Pesan Baru Masuk!')
                ->body('Ada pesan baru dari pengunjung website Akunta.')
                ->icon('heroicon-o-envelope')
                ->iconColor('warning')
                ->actions([
                    Action::make('lihat')
                        ->label('Lihat Pesan')
                        ->url(ContactMessageResource::getUrl(
                            'view',
                            ['record' => $contactMessage],
                            panel: 'admin'
                        ))
                        ->markAsRead(),
                ])
                ->sendToDatabase($admin);
        }

        return back()->with(
            'success',
            'Pesan berhasil dikirim. Tim kami akan segera menghubungi Anda.'
        );
    }


    /* =====================================================
       DEMO
    ===================================================== */

    public function demoSubmit(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'company' => 'required|string|max:120',
            'package' => 'required|string|max:60',
            'phone' => 'required|string|max:30',
        ]);

        $data['status'] = 'Menunggu';

        $demo = DemoRequest::create($data);

        // Mengambil akun admin Akunta
        $admin = \App\Models\User::where(
            'email',
            'admin@akunta.id'
        )->first();

        // Mengirim notifikasi pengajuan demo baru
        if ($admin) {
            \Filament\Notifications\Notification::make()
                ->title('Pengajuan Demo Baru')
                ->body(
                    $demo->name .
                    ' mengajukan Coba Gratis Akunta untuk paket ' .
                    $demo->package . '.'
                )
                ->icon('heroicon-o-clipboard-document-list')
                ->iconColor('warning')
                ->actions([
                    \Filament\Actions\Action::make('view')
                        ->label('Lihat Pengajuan')
                        ->url(
                            \App\Filament\Resources\DemoRequests\DemoRequestResource::getUrl(
                                'view',
                                ['record' => $demo],
                                panel: 'admin'
                            )
                        )
                        ->markAsRead(),
                ])
                ->sendToDatabase($admin);
        }

        return back()->with(
            'success',
            'Pengajuan demo berhasil dikirim. Tim kami akan segera menghubungi Anda.'
        );
    }
}
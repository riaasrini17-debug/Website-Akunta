<?php

namespace App\Filament\Widgets;

use App\Models\Feature;
use App\Models\ProductFeature;
use App\Models\PricingPlan;
use App\Models\Client;
use App\Models\Faq;
use Filament\Widgets\Widget;

class DashboardOverview extends Widget
{
    protected string $view = 'filament.widgets.dashboard-overview';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    public function getOverviewData(): array
    {
        $activeFaqs = Faq::query()
            ->where('is_active', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            });

        return [
            'features' => Feature::where('is_active', true)->count(),

            'products' => ProductFeature::where('is_active', true)
                ->where('show_on_catalog', true)
                ->count(),

            'pricing' => PricingPlan::where('is_active', true)->count(),

            'clients' => Client::where('is_active', true)->count(),

            'faqs' => Faq::count(),

            'faqPage' => (clone $activeFaqs)
                ->where('show_on_faq', true)
                ->count(),

            'faqHome' => (clone $activeFaqs)
                ->where('show_on_home', true)
                ->count(),

            'faqPricing' => (clone $activeFaqs)
                ->where('show_on_pricing', true)
                ->count(),
        ];
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingPlanPeriod extends Model
{
    protected $fillable = [
        'pricing_plan_id',
        'period',
        'name',
        'description',
        'price',
        'is_custom_price',
        'custom_price_text',
        'icon',
        'icon_color',
        'icon_background',
        'features',
        'is_popular',
        'popular_label',
        'button_text',
        'whatsapp_message',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'price' => 'integer',
        'features' => 'array',
        'is_custom_price' => 'boolean',
        'is_popular' => 'boolean',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(
            PricingPlan::class,
            'pricing_plan_id'
        );
    }
}
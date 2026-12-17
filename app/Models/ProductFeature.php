<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductFeature extends Model
{
    protected $fillable = [
        'feature_category_id',
        'name',
        'slug',
        'description',
        'icon',
        'icon_color',
        'icon_background',
        'image',

        'featured_title',
        'featured_description',
        'featured_image',
        'featured_points',

        'detail_title',
        'detail_description',
        'detail_image',
        'detail_sections',

        'sort_order',
        'featured_sort_order',
        'is_active',
        'show_on_catalog',
        'show_on_featured',
    ];

    protected $casts = [
        'featured_points' => 'array',
        'detail_sections' => 'array',

        'sort_order' => 'integer',
        'featured_sort_order' => 'integer',

        'is_active' => 'boolean',
        'show_on_catalog' => 'boolean',
        'show_on_featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            FeatureCategory::class,
            'feature_category_id'
        );
    }
}
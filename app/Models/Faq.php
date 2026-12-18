<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    protected $fillable = [
        'faq_category_id',
        'question',
        'answer',
        'sort_order',
        'is_active',
        'show_on_faq',
        'show_on_home',
        'show_on_pricing',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'show_on_faq' => 'boolean',
        'show_on_home' => 'boolean',
        'show_on_pricing' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            FaqCategory::class,
            'faq_category_id'
        );
    }
}
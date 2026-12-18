<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingComparisonValue extends Model
{
    protected $fillable = [
        'pricing_comparison_id',
        'pricing_plan_id',
        'value_type',
        'value_text',
    ];

    public function comparison(): BelongsTo
    {
        return $this->belongsTo(
            PricingComparison::class,
            'pricing_comparison_id'
        );
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(
            PricingPlan::class,
            'pricing_plan_id'
        );
    }
}
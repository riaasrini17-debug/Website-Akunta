<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PricingPlan extends Model
{
    protected $fillable = [
        'name',
        'short_name',
        'slug',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function periods(): HasMany
    {
        return $this->hasMany(PricingPlanPeriod::class);
    }

    public function comparisonValues(): HasMany
    {
        return $this->hasMany(PricingComparisonValue::class);
    }
}
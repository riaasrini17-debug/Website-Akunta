<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyTimeline extends Model
{
    protected $fillable = [
        'year',
        'title',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'year' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
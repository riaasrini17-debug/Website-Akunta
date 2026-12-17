<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name',
        'role',
        'image',
        'text',
        'rating',
        'sort_order',
        'show_on_home',
        'show_on_portfolio',
        'is_active',
    ];

    protected $casts = [
        'rating' => 'integer',
        'sort_order' => 'integer',
        'show_on_home' => 'boolean',
        'show_on_portfolio' => 'boolean',
        'is_active' => 'boolean',
    ];
}
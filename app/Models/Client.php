<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'category',
        'sort_order',
        'is_active',
        'show_on_home',
        'show_on_portfolio',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'show_on_home' => 'boolean',
        'show_on_portfolio' => 'boolean',
    ];
}
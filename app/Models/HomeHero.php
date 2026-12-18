<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeHero extends Model
{
    protected $fillable = [
        'eyebrow',
        'title_line_one',
        'title_line_two',
        'title_highlight',
        'description',
        'primary_button_text',
        'secondary_button_text',
        'image',
    ];
}
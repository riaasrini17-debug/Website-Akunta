<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class BlogPost extends Model
{
    protected $fillable = [
        'blog_category_id',
        'title',
        'slug',
        'image',
        'excerpt',
        'content',
        'quote',
        'tags',
        'author_name',
        'author_description',
        'published_at',
        'reading_time',
        'status',
        'is_editor_choice',
        'show_on_featured',
        'show_on_blog',
        'show_on_home',
        'featured_sort_order',
        'sort_order',
    ];

    protected $casts = [
        'content' => 'array',
        'tags' => 'array',
        'published_at' => 'datetime',
        'reading_time' => 'integer',
        'is_editor_choice' => 'boolean',
        'show_on_featured' => 'boolean',
        'show_on_blog' => 'boolean',
        'show_on_home' => 'boolean',
        'featured_sort_order' => 'integer',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            BlogCategory::class,
            'blog_category_id'
        );
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return asset('assets/blog-hero.webp');
        }

        return str_starts_with($this->image, 'assets/')
            ? asset($this->image)
            : asset('storage/' . $this->image);
    }
}
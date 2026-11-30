<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'title',
        'slug',
        'blog_category_id',
        'category',
        'excerpt',
        'content',
        'featured_image',
        'author_name',
        'published_at',
        'is_published',
        'views_count',
    ];

    protected $casts = [
        'title' => 'array',
        'category' => 'array',
        'excerpt' => 'array',
        'content' => 'array',
        'blog_category_id' => 'integer',
        'published_at' => 'datetime',
        'is_published' => 'boolean',
        'views_count' => 'integer',
    ];

    public function blogCategory()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderBy('published_at', 'desc');
    }
}

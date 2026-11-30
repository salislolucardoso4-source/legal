<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PracticeArea extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'icon',
        'featured_image',
        'excerpt',
        'content',
        'key_features',
        'sort_order',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'title' => 'array',
        'category' => 'array',
        'excerpt' => 'array',
        'content' => 'array',
        'key_features' => 'array',
        'sort_order' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_active', true)->where('is_featured', true)->orderBy('sort_order', 'asc');
    }
}

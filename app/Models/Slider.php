<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'badge_text',
        'title',
        'subtitle',
        'description',
        'bg_image',
        'cta_button_text',
        'cta_button_url',
        'secondary_button_text',
        'secondary_button_url',
        'layer_alignment',
        'layer_animation',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'badge_text' => 'array',
        'title' => 'array',
        'subtitle' => 'array',
        'description' => 'array',
        'cta_button_text' => 'array',
        'secondary_button_text' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }
}

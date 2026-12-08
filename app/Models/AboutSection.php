<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    use HasTranslations;

    protected $fillable = [
        'section_tag',
        'title',
        'description',
        'image_path',
        'badge_title',
        'badge_subtitle',
        'feature_1_title',
        'feature_1_desc',
        'feature_2_title',
        'feature_2_desc',
        'feature_3_title',
        'feature_3_desc',
        'feature_4_title',
        'feature_4_desc',
        'primary_btn_text',
        'primary_btn_url',
        'secondary_btn_text',
        'secondary_btn_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'section_tag' => 'array',
        'title' => 'array',
        'description' => 'array',
        'badge_title' => 'array',
        'badge_subtitle' => 'array',
        'feature_1_title' => 'array',
        'feature_1_desc' => 'array',
        'feature_2_title' => 'array',
        'feature_2_desc' => 'array',
        'feature_3_title' => 'array',
        'feature_3_desc' => 'array',
        'feature_4_title' => 'array',
        'feature_4_desc' => 'array',
        'primary_btn_text' => 'array',
        'secondary_btn_text' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}

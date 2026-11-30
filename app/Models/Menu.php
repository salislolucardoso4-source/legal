<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'parent_id',
        'title',
        'type', // 'page' or 'custom'
        'page_id',
        'custom_url',
        'location', // 'header' or 'footer'
        'target', // '_self' or '_blank'
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'title' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function allChildren()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('sort_order', 'asc');
    }

    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id');
    }

    public function getUrlAttribute(): string
    {
        if ($this->type === 'page' && $this->page) {
            return route('public.page', ['slug' => $this->page->slug]);
        }

        if (!empty($this->custom_url)) {
            if (str_starts_with($this->custom_url, 'http://') || str_starts_with($this->custom_url, 'https://') || str_starts_with($this->custom_url, '#')) {
                return $this->custom_url;
            }
            return url($this->custom_url);
        }

        return '#';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function scopeHeader($query)
    {
        return $query->where('location', 'header')->whereNull('parent_id')->with(['children', 'page']);
    }

    public function scopeFooter($query)
    {
        return $query->where('location', 'footer')->whereNull('parent_id')->with(['children', 'page']);
    }
}

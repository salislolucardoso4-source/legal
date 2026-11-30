<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'name',
        'title_prefix',
        'title_suffix',
        'role',
        'bio',
        'specialization',
        'photo',
        'email',
        'phone',
        'linkedin_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'role' => 'array',
        'bio' => 'array',
        'specialization' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function getFullNameAttribute(): string
    {
        $parts = [];
        if ($this->title_prefix) {
            $parts[] = $this->title_prefix;
        }
        $parts[] = $this->name;
        if ($this->title_suffix) {
            $parts[] = $this->title_suffix;
        }
        return implode(' ', $parts);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }
}

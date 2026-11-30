<?php

namespace App\Models;

use App\Traits\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    /**
     * Helper to get a setting value with fallback
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if (!$setting) {
            return $default;
        }

        $val = $setting->value;
        if (is_array($val)) {
            $locale = app()->getLocale();
            if (isset($val[$locale]) && !empty($val[$locale])) {
                return $val[$locale];
            }
            if (isset($val['en']) && !empty($val['en'])) {
                return $val['en'];
            }
            if (isset($val['value']) && !empty($val['value'])) {
                return $val['value'];
            }
            foreach (['id', 'pt', 'tet'] as $l) {
                if (!empty($val[$l])) return $val[$l];
            }
            return $default;
        }

        return $val ?? $default;
    }

    /**
     * Helper to set or update a setting
     */
    public static function set(string $key, $value, string $group = 'general')
    {
        return static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }
}

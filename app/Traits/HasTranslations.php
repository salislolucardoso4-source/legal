<?php

namespace App\Traits;

trait HasTranslations
{
    /**
     * Get translated attribute value based on requested locale or current app locale.
     *
     * @param string $attribute
     * @param string|null $locale
     * @return mixed
     */
    public function trans(string $attribute, ?string $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');

        $value = $this->getAttribute($attribute);

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            }
        }

        if (is_array($value)) {
            if (isset($value[$locale]) && !empty($value[$locale])) {
                return is_array($value[$locale]) ? json_encode($value[$locale]) : (string) $value[$locale];
            }

            if (isset($value[$fallback]) && !empty($value[$fallback])) {
                return is_array($value[$fallback]) ? json_encode($value[$fallback]) : (string) $value[$fallback];
            }

            if (isset($value['value'])) {
                return is_array($value['value']) ? json_encode($value['value']) : (string) $value['value'];
            }

            foreach (['en', 'id', 'pt', 'tet'] as $lang) {
                if (!empty($value[$lang])) {
                    return is_array($value[$lang]) ? json_encode($value[$lang]) : (string) $value[$lang];
                }
            }

            // If it's a list or other array, return first string or empty
            foreach ($value as $item) {
                if (is_string($item) && !empty($item)) {
                    return $item;
                }
            }

            return '';
        }

        return is_string($value) || is_numeric($value) ? (string) $value : '';
    }

    /**
     * Get array of all translations for a given attribute.
     *
     * @param string $attribute
     * @return array
     */
    public function getTranslations(string $attribute): array
    {
        $value = $this->getAttribute($attribute);

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        return is_array($value) ? $value : [];
    }

    /**
     * Alias for trans() to match standard Spatie-like naming convention.
     */
    public function getTranslation(string $attribute, ?string $locale = null)
    {
        return $this->trans($attribute, $locale);
    }
}

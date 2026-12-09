<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (!function_exists('media_url')) {
    /**
     * Resolve uploaded media or external URLs reliably across local (XAMPP/Laragon)
     * and shared hosting (cPanel public_html) environments without requiring symlinks.
     */
    function media_url(?string $path, string $default = ''): string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return $default;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        $clean = ltrim(str_replace('\\', '/', $path), '/');

        // Strip leading "storage/" if saved from older uploads
        if (str_starts_with($clean, 'storage/')) {
            $clean = substr($clean, 8);
        }

        // If user entered a bare filename (e.g. "genny_logo_transparent.png"), resolve inside uploads/settings/
        if (!str_contains($clean, '/')) {
            $clean = 'uploads/settings/' . $clean;
        }

        return url('/media/' . $clean);
    }
}

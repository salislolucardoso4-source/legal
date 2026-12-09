<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_logo_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:3072'],
            'site_favicon_file' => ['nullable', 'file', 'mimes:ico,png,svg,webp,jpg,jpeg', 'max:1024'],
        ]);

        $input = $request->except([
            '_token',
            '_method',
            'site_logo_file',
            'remove_site_logo',
            'site_favicon_file',
            'remove_site_favicon',
        ]);

        foreach ($input as $key => $val) {
            $group = str_starts_with($key, 'social_') ? 'social' : (str_starts_with($key, 'google_') ? 'translation' : 'general');
            Setting::set($key, $val, $group);
        }

        // Handle Website Logo upload / removal
        if ($request->boolean('remove_site_logo')) {
            Setting::set('site_logo', ['value' => ''], 'general');
        } elseif ($request->hasFile('site_logo_file')) {
            $relativePath = $this->storeMediaFile($request->file('site_logo_file'), 'uploads/settings', 'logo');
            Setting::set('site_logo', ['value' => $relativePath], 'general');
        }

        // Handle Favicon upload / removal
        if ($request->boolean('remove_site_favicon')) {
            Setting::set('site_favicon', ['value' => ''], 'general');
        } elseif ($request->hasFile('site_favicon_file')) {
            $relativePath = $this->storeMediaFile($request->file('site_favicon_file'), 'uploads/settings', 'favicon');
            Setting::set('site_favicon', ['value' => $relativePath], 'general');
        }

        return redirect()->route('admin.settings.index')->with('success', 'Firm settings updated successfully.');
    }

    protected function storeMediaFile($file, string $folder, string $prefix): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = $prefix . '_' . time() . '.' . $ext;
        $relativePath = $folder . '/' . $filename;

        // Primary: store in storage/app/public (always writable on cPanel/VPS/local)
        Storage::disk('public')->putFileAs($folder, $file, $filename);

        // Secondary mirror: also copy to public/uploads if writable
        try {
            $publicDir = public_path($folder);
            if (!is_dir($publicDir)) {
                @mkdir($publicDir, 0755, true);
            }
            $storedFull = Storage::disk('public')->path($relativePath);
            if (is_dir($publicDir) && is_writable($publicDir) && is_file($storedFull)) {
                @copy($storedFull, $publicDir . DIRECTORY_SEPARATOR . $filename);
            }
        } catch (\Throwable $e) {
            // /media/{path} route serves cleanly from storage/app/public
        }

        return $relativePath;
    }
}

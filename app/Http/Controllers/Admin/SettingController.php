<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\Request;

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

        $dir = public_path('uploads/settings');

        // Handle Website Logo upload / removal
        if ($request->boolean('remove_site_logo')) {
            Setting::set('site_logo', ['value' => ''], 'general');
        } elseif ($request->hasFile('site_logo_file')) {
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('site_logo_file');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            Setting::set('site_logo', ['value' => 'uploads/settings/' . $filename], 'general');
        }

        // Handle Favicon upload / removal
        if ($request->boolean('remove_site_favicon')) {
            Setting::set('site_favicon', ['value' => ''], 'general');
        } elseif ($request->hasFile('site_favicon_file')) {
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('site_favicon_file');
            $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            Setting::set('site_favicon', ['value' => 'uploads/settings/' . $filename], 'general');
        }

        return redirect()->route('admin.settings.index')->with('success', 'Firm settings updated successfully.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LanguageService;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function __construct(
        protected LanguageService $languageService
    ) {}

    public static function availableFlags(): array
    {
        return [
            'gb' => 'United Kingdom (GB) — English',
            'id' => 'Indonesia (ID) — Bahasa Indonesia',
            'pt' => 'Portugal (PT) — Português',
            'tl' => 'Timor-Leste (TL) — Tetun',
            'us' => 'United States (US) — English',
            'au' => 'Australia (AU) — English',
            'br' => 'Brazil (BR) — Português',
            'fr' => 'France (FR) — Français',
            'de' => 'Germany (DE) — Deutsch',
            'es' => 'Spain (ES) — Español',
            'nl' => 'Netherlands (NL) — Nederlands',
            'it' => 'Italy (IT) — Italiano',
            'cn' => 'China (CN) — 中文',
            'jp' => 'Japan (JP) — 日本語',
            'kr' => 'South Korea (KR) — 한국어',
            'my' => 'Malaysia (MY) — Bahasa Melayu',
            'sg' => 'Singapore (SG) — Singapore',
        ];
    }

    public function index()
    {
        $languages = $this->languageService->getPaginated(15);
        return view('admin.languages.index', compact('languages'));
    }

    public function create()
    {
        $availableFlags = self::availableFlags();
        return view('admin.languages.create', compact('availableFlags'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10', 'alpha_dash', 'unique:languages,code'],
            'name' => ['required', 'string', 'max:100'],
            'native_name' => ['nullable', 'string', 'max:100'],
            'flag_code' => ['required', 'string', 'max:10'],
            'flag_image' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_default'] = $request->boolean('is_default', false);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $this->languageService->create($data);

        return redirect()->route('admin.languages.index')->with('success', 'Language created and added to Flag Dropdown.');
    }

    public function edit(int $id)
    {
        $language = $this->languageService->getById($id);
        $availableFlags = self::availableFlags();
        return view('admin.languages.edit', compact('language', 'availableFlags'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:10', 'alpha_dash', 'unique:languages,code,' . $id],
            'name' => ['required', 'string', 'max:100'],
            'native_name' => ['nullable', 'string', 'max:100'],
            'flag_code' => ['required', 'string', 'max:10'],
            'flag_image' => ['nullable', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_default'] = $request->boolean('is_default', false);
        $data['is_active'] = $request->boolean('is_active', false);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $this->languageService->update($id, $data);

        return redirect()->route('admin.languages.index')->with('success', 'Language updated successfully.');
    }

    public function destroy(int $id)
    {
        if (!$this->languageService->delete($id)) {
            return redirect()->route('admin.languages.index')->with('error', 'Cannot delete the default language. Set another language as default first.');
        }

        return redirect()->route('admin.languages.index')->with('success', 'Language deleted successfully.');
    }
}

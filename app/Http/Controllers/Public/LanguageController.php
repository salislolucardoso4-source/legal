<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\LanguageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function __construct(
        protected LanguageService $languageService
    ) {}

    public function switch(string $locale, Request $request)
    {
        $supportedLocales = ['en', 'id', 'pt', 'tet'];

        try {
            if (Schema::hasTable('languages')) {
                $dbCodes = $this->languageService->getActiveCodes();
                if (!empty($dbCodes)) {
                    $supportedLocales = $dbCodes;
                }
            }
        } catch (\Throwable $e) {
            // Use fallback locales
        }

        if (in_array($locale, $supportedLocales)) {
            Session::put('locale', $locale);
            App::setLocale($locale);
        }

        return redirect()->back();
    }
}

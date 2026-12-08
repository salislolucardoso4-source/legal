<?php

namespace App\Http\Middleware;

use App\Services\LanguageService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    protected array $fallbackLocales = ['en', 'id', 'pt', 'tet'];

    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = $this->fallbackLocales;
        $defaultLocale = config('app.locale', 'en');

        try {
            if (Schema::hasTable('languages')) {
                $langService = app(LanguageService::class);
                $dbCodes = $langService->getActiveCodes();
                if (!empty($dbCodes)) {
                    $supportedLocales = $dbCodes;
                    $defaultLocale = $langService->getDefaultCode();
                }
            }
        } catch (\Throwable $e) {
            // Fallback silently to default locales
        }

        if ($request->has('lang') && in_array($request->query('lang'), $supportedLocales)) {
            $locale = $request->query('lang');
            Session::put('locale', $locale);
        } elseif (Session::has('locale') && in_array(Session::get('locale'), $supportedLocales)) {
            $locale = Session::get('locale');
        } else {
            $locale = $defaultLocale;
            Session::put('locale', $locale);
        }

        App::setLocale($locale);

        return $next($request);
    }
}

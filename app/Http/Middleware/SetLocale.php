<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Supported application locales
     */
    protected array $supportedLocales = ['en', 'id', 'pt', 'tet'];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Check if language passed in URL query e.g. ?lang=id
        if ($request->has('lang') && in_array($request->query('lang'), $this->supportedLocales)) {
            $locale = $request->query('lang');
            Session::put('locale', $locale);
        }
        // 2. Check session
        elseif (Session::has('locale') && in_array(Session::get('locale'), $this->supportedLocales)) {
            $locale = Session::get('locale');
        }
        // 3. Fallback to default
        else {
            $locale = config('app.locale', 'en');
            Session::put('locale', $locale);
        }

        App::setLocale($locale);

        return $next($request);
    }
}

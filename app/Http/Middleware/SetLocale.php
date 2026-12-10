<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * The URL decides the language, never a cookie: /en/... is English,
     * everything else is Greek. This keeps every language version
     * independently crawlable (Googlebot carries no session).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $name = (string) $request->route()?->getName();
        $isEnglish = str_starts_with($name, 'en.')
            || $request->segment(1) === 'en'
            || ($request->is('api/*') && $request->header('X-Locale') === 'en');

        App::setLocale($isEnglish ? 'en' : config('site.default_locale', 'el'));

        return $next($request);
    }
}

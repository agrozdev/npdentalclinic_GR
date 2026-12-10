<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('lr')) {
    /**
     * Locale-aware route(). On an English (/en/...) page it resolves to the
     * 'en.'-prefixed counterpart of the route when one exists; otherwise it
     * falls through to plain route(). Use it everywhere in public views.
     */
    function lr(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        if (app()->getLocale() === 'en' && ! str_starts_with($name, 'en.')) {
            $localized = 'en.'.$name;
            if (Route::has($localized)) {
                return route($localized, $parameters, $absolute);
            }
        }

        return route($name, $parameters, $absolute);
    }
}

if (! function_exists('localized_url')) {
    /**
     * Absolute URL of the given public route in another locale ('el' or
     * 'en'), with the same parameters - or null when the page has no
     * counterpart. Shared by hreflang tags, the language switcher and
     * the sitemap so all three always agree.
     */
    function localized_url(?\Illuminate\Routing\Route $route, string $locale, ?array $params = null): ?string
    {
        $name = $route?->getName();
        if (! $name) {
            return null;
        }

        $base = str_starts_with($name, 'en.') ? substr($name, 3) : $name;
        if (! Route::has($base) || ! Route::has('en.'.$base)) {
            return null;
        }

        $params ??= $route->parameters();

        // Blog posts only get an alternate when the post exists in that locale.
        if ($base === 'blog.show' && isset($params['slug'])
            && ! \App\Support\BlogRepository::find($params['slug'], $locale)) {
            return null;
        }

        $url = route($locale === 'en' ? 'en.'.$base : $base, $params);

        // route('home') has no trailing slash; keep "/" to match the canonical.
        if (parse_url($url, PHP_URL_PATH) === null) {
            $url .= '/';
        }

        return $url;
    }
}

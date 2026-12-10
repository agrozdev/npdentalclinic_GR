<?php

namespace App\Support;

/**
 * Blog posts per locale. Each post:
 *   slug, title, excerpt, image (public/images/...), author, date (Y-m-d),
 *   reading_time (min), view (blade view under blog/posts/), and optionally
 *   'translation' => slug of the same article in the other locale.
 *
 * The .co.uk articles were NOT copied: they are written for UK patients
 * (GBP prices, UK flights) and would also be cross-domain duplicates.
 * While a locale has no posts, the blog is hidden from nav/footer/sitemap
 * and /blog returns 404.
 */
class BlogRepository
{
    public static function posts(): array
    {
        return [
            'el' => [
                // Greek articles go here (written for patients from Greece).
            ],
            'en' => [
                // English articles go here.
            ],
        ];
    }

    public static function all(?string $locale = null): array
    {
        $locale ??= app()->getLocale();

        return self::posts()[$locale] ?? [];
    }

    public static function find(string $slug, ?string $locale = null): ?array
    {
        foreach (self::all($locale) as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    public static function related(string $slug, int $limit = 2): array
    {
        return array_slice(
            array_values(array_filter(self::all(), fn ($p) => $p['slug'] !== $slug)),
            0,
            $limit
        );
    }

    public static function hasPosts(?string $locale = null): bool
    {
        return count(self::all($locale)) > 0;
    }
}

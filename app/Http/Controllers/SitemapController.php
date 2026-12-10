<?php

namespace App\Http\Controllers;

use App\Support\BlogRepository;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

/**
 * XML sitemap with both language versions of every page and their
 * hreflang alternates (xhtml:link), generated from the route table.
 */
class SitemapController extends Controller
{
    private const PAGES = [
        'home' => ['weekly', '1.0'],
        'services.implants' => ['monthly', '0.9'],
        'services.aligners' => ['monthly', '0.9'],
        'about' => ['monthly', '0.8'],
        'contact' => ['monthly', '0.7'],
        'legal.privacy' => ['yearly', '0.2'],
        'legal.cookie' => ['yearly', '0.2'],
        'legal.terms' => ['yearly', '0.2'],
    ];

    public function __invoke(): Response
    {
        $entries = [];

        foreach (self::PAGES as $name => [$freq, $priority]) {
            $entries[] = $this->pair($name, [], $freq, $priority);
        }

        if (BlogRepository::hasPosts('el') || BlogRepository::hasPosts('en')) {
            $entries[] = $this->pair('blog.index', [], 'weekly', '0.6');
        }

        foreach (['el', 'en'] as $locale) {
            foreach (BlogRepository::all($locale) as $post) {
                $urls = [$locale => $this->url('blog.show', $locale, ['slug' => $post['slug']])];
                if (! empty($post['translation'])) {
                    $other = $locale === 'el' ? 'en' : 'el';
                    $urls[$other] = $this->url('blog.show', $other, ['slug' => $post['translation']]);
                }
                // Each post is listed once, from its own locale's side.
                $entries[] = ['loc' => $urls[$locale], 'alternates' => count($urls) > 1 ? $urls : [], 'freq' => 'monthly', 'priority' => '0.6', 'lastmod' => $post['date']];
            }
        }

        $xml = view('sitemap', ['entries' => array_merge(...array_map(fn ($e) => isset($e['loc']) ? [$e] : $e, $entries))])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /** Both locale URLs of one page, each listing the pair as alternates. */
    private function pair(string $name, array $params, string $freq, string $priority): array
    {
        $urls = ['el' => $this->url($name, 'el', $params), 'en' => $this->url($name, 'en', $params)];

        return array_map(fn ($loc) => ['loc' => $loc, 'alternates' => $urls, 'freq' => $freq, 'priority' => $priority, 'lastmod' => null], array_values($urls));
    }

    private function url(string $name, string $locale, array $params): string
    {
        $url = route($locale === 'en' ? 'en.'.$name : $name, $params);

        return parse_url($url, PHP_URL_PATH) === null ? $url.'/' : $url;
    }
}

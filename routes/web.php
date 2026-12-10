<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Every public page is defined once in this closure and registered TWICE:
// bare URLs = Greek (default, original route names) and a real /en prefix
// = English ('en.'-prefixed route names). Each language therefore has its
// own crawlable URL, linked with hreflang in partials/head.blade.php.
//
// A leading optional {locale?} parameter is NOT used on purpose: it does
// not match reliably when omitted ("/about" 404s while "/en/about" works).
// Use lr() (app/Support/helpers.php) instead of route() in views - it
// resolves to the 'en.' route automatically on English pages.
$publicRoutes = function () {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('about', [PageController::class, 'about'])->name('about');

    Route::prefix('services')->name('services.')->group(function () {
        Route::get('dental-implants', [PageController::class, 'implants'])->name('implants');
        Route::get('dental-aligners', [PageController::class, 'aligners'])->name('aligners');
    });

    Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

    Route::get('contact', [ContactController::class, 'show'])->name('contact');
    Route::post('contact', [ContactController::class, 'submit'])->name('contact.submit');

    Route::get('cookie-policy', [PageController::class, 'cookiePolicy'])->name('legal.cookie');
    Route::get('privacy-policy', [PageController::class, 'privacyPolicy'])->name('legal.privacy');
    Route::get('terms-of-use', [PageController::class, 'termsOfUse'])->name('legal.terms');
};

// Greek (default): bare URLs.
$publicRoutes();

// English: /en/... URLs, 'en.'-prefixed names.
Route::prefix('en')->name('en.')->group($publicRoutes);

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('robots.txt', fn () => response(
    "User-agent: *\nAllow: /\nDisallow: /backoffice\n\nSitemap: ".url('sitemap.xml')."\n",
    200,
    ['Content-Type' => 'text/plain; charset=UTF-8']
))->name('robots');

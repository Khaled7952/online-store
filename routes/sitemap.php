<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response;
use App\Models\Product;
use App\Models\Category;
use App\Models\Page;

function sitemapXmlForLocale(string $locale): string
{
    $base = rtrim(config('app.url'), '/');
    $localePrefix = $locale === 'ar' ? '' : "/{$locale}";

    $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset/>');
    $xml->addAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

    $add = function (string $loc, string $priority, ?string $lastmod = null) use ($xml) {
        $u = $xml->addChild('url');
        $u->addChild('loc', htmlspecialchars($loc, ENT_QUOTES));
        $u->addChild('lastmod', $lastmod ?: now()->toAtomString());
        $u->addChild('priority', $priority);
    };

    $add("{$base}{$localePrefix}", '1.00');
    $add("{$base}{$localePrefix}/shop", '0.90');
    $add("{$base}{$localePrefix}/brands", '0.80');
    $add("{$base}{$localePrefix}/categories", '0.80');
    $add("{$base}{$localePrefix}/branches", '0.60');
    $add("{$base}{$localePrefix}/contacts", '0.60');

    Product::query()->active()->select('slug', 'updated_at')->chunk(500, function ($chunk) use ($add, $base, $localePrefix) {
        foreach ($chunk as $p) {
            $add("{$base}{$localePrefix}/products/show/{$p->slug}", '0.90', optional($p->updated_at)->toAtomString());
        }
    });

    Category::query()->active()->select('slug', 'updated_at')->chunk(500, function ($chunk) use ($add, $base, $localePrefix) {
        foreach ($chunk as $c) {
            $add("{$base}{$localePrefix}/categories/{$c->slug}/products", '0.80', optional($c->updated_at)->toAtomString());
        }
    });

    Page::query()->active()->select('slug', 'updated_at')->chunk(500, function ($chunk) use ($add, $base, $localePrefix) {
        foreach ($chunk as $page) {
            $add("{$base}{$localePrefix}/page/{$page->slug}", '0.70', optional($page->updated_at)->toAtomString());
        }
    });

    return $xml->asXML();
}


Route::get('/sitemap-ar.xml', function () {
    $xml = Cache::remember('sitemap-ar.xml', now()->addHours(12), fn () => sitemapXmlForLocale('ar'));
    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
});

Route::get('/sitemap-en.xml', function () {
    $xml = Cache::remember('sitemap-en.xml', now()->addHours(12), fn () => sitemapXmlForLocale('en'));
    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
});




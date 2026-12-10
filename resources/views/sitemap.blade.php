{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($entries as $e)
    <url>
        <loc>{{ $e['loc'] }}</loc>
@foreach ($e['alternates'] as $lang => $href)
        <xhtml:link rel="alternate" hreflang="{{ $lang }}" href="{{ $href }}"/>
@endforeach
@if (isset($e['alternates']['el']))
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ $e['alternates']['el'] }}"/>
@endif
@if ($e['lastmod'])
        <lastmod>{{ $e['lastmod'] }}</lastmod>
@endif
        <changefreq>{{ $e['freq'] }}</changefreq>
        <priority>{{ $e['priority'] }}</priority>
    </url>
@endforeach
</urlset>

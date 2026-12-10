@php
    $brand = config('site.brand');
    // Don't append the brand twice when the page title already contains it.
    $titleText = isset($title) ? (str_contains($title, $brand) ? $title : $title.' | '.$brand) : $brand.' — '.__('home.meta_description');
    $descText = $description ?? __('home.meta_description');
    $ogImage = isset($ogImage) ? asset($ogImage) : asset('images/npdental-hero-image.jpg');
@endphp
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

@php
    $tracking = config('site.tracking');
    $route = request()->route();
    $elUrl = localized_url($route, 'el');
    $enUrl = localized_url($route, 'en');
    $canonical = (app()->getLocale() === 'en' ? $enUrl : $elUrl) ?? url()->current();
@endphp
@if (! empty($tracking['ga4']))
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $tracking['ga4'] }}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '{{ $tracking['ga4'] }}');
  @if (! empty($tracking['google_ads']))
  gtag('config', '{{ $tracking['google_ads'] }}');
  @endif
</script>
@endif
<meta name="description" content="{{ $descText }}">
<meta name="author" content="{{ $brand }}">
@if (! empty($tracking['gsc_verification']))
<meta name="google-site-verification" content="{{ $tracking['gsc_verification'] }}" />
@endif

<link rel="canonical" href="{{ $canonical }}">
@if ($elUrl)
<link rel="alternate" hreflang="el" href="{{ $elUrl }}">
@endif
@if ($enUrl)
<link rel="alternate" hreflang="en" href="{{ $enUrl }}">
@endif
@if ($elUrl)
<link rel="alternate" hreflang="x-default" href="{{ $elUrl }}">
@endif


<meta property="og:type" content="website">
<meta property="og:title" content="{{ $titleText }}">
<meta property="og:description" content="{{ $descText }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_GB' : 'el_GR' }}">
<meta property="og:site_name" content="{{ $brand }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $titleText }}">
<meta name="twitter:description" content="{{ $descText }}">
<meta name="twitter:image" content="{{ $ogImage }}">

<title>{{ $titleText }}</title>

<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/slicknav.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}">
<link href="{{ asset('css/all.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/animate.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('css/twentytwenty.css') }}">
<link href="{{ asset('css/custom.css') }}" rel="stylesheet" media="screen">
<link href="{{ asset('css/dental-site.css') }}" rel="stylesheet" media="screen">

@include('partials.schema')

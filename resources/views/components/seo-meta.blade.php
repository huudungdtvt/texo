{{-- Thẻ SEO cơ bản --}}
<title>{{ $seo['title'] }}</title>
<meta name="description" content="{{ $seo['description'] }}">
@if(!empty($seo['keywords']))
<meta name="keywords" content="{{ $seo['keywords'] }}">
@endif
<meta name="robots" content="{{ $seo['robots'] }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">

{{-- Open Graph --}}
<meta property="og:title" content="{{ $seo['og']['title'] }}">
<meta property="og:description" content="{{ $seo['og']['description'] }}">
<meta property="og:type" content="{{ $seo['og']['type'] }}">
<meta property="og:url" content="{{ $seo['og']['url'] }}">
<meta property="og:site_name" content="{{ $seo['og']['site_name'] }}">
<meta property="og:locale" content="{{ $seo['og']['locale'] }}">
@if(!empty($seo['og']['image']))
<meta property="og:image" content="{{ $seo['og']['image'] }}">
@endif

{{-- Twitter Card --}}
<meta name="twitter:card" content="{{ $seo['twitter']['card'] }}">
<meta name="twitter:title" content="{{ $seo['og']['title'] }}">
<meta name="twitter:description" content="{{ $seo['og']['description'] }}">
@if(!empty($seo['og']['image']))
<meta name="twitter:image" content="{{ $seo['og']['image'] }}">
@endif

{{-- JSON-LD schema.org --}}
@foreach($seo['json_ld'] as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach

{{-- Google Analytics (GA4) --}}
@if(!empty($seo['ga_id']))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $seo['ga_id'] }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '{{ $seo['ga_id'] }}');
</script>
@endif

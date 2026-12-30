@props(['seo'])
<title>{{ $seo['title'] }}</title>
<meta name="description" content="{{ $seo['description'] }}" />
@if(!empty($seo['keywords']))
  <meta name="keywords" content="{{ $seo['keywords'] }}" />
@endif
<meta name="robots" content="{{ $seo['robots'] }}" />
<link rel="canonical" href="{{ $seo['canonical'] }}" />
@if(config('seo.verification.google'))
  <meta name="google-site-verification" content="{{ config('seo.verification.google') }}" />
@endif
@if(config('seo.verification.bing'))
  <meta name="msvalidate.01" content="{{ config('seo.verification.bing') }}" />
@endif
<meta name="theme-color" content="#eeeae3" />
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48" />
<link rel="icon" href="{{ asset('favicon-32x32.png') }}" type="image/png" sizes="32x32" />
<link rel="icon" href="{{ asset('favicon-48x48.png') }}" type="image/png" sizes="48x48" />
<link rel="icon" href="{{ asset('favicon-96x96.png') }}" type="image/png" sizes="96x96" />
<link rel="icon" href="{{ asset('favicon-192x192.png') }}" type="image/png" sizes="192x192" />
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml" />
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" sizes="180x180" />
<link rel="manifest" href="{{ asset('site.webmanifest') }}" />

@props(['pageKey' => 'home', 'seo' => null, 'showCta' => true])
@php
    $resolvedSeo = $seo ?? app(\App\Services\SeoService::class)->build([
        'path' => '/'.ltrim(request()->path(), '/'),
    ]);
    $ga4Id = config('seo.analytics.ga4_id');
@endphp
<!DOCTYPE html>
<html lang="en-IN">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <x-seo.meta :seo="$resolvedSeo" />
    <x-seo.social :seo="$resolvedSeo" />
    <link
      rel="preload"
      href="{{ asset('assets/fonts/bricolage-grotesque/bricolage-grotesque-latin-var.woff2') }}"
      as="font"
      type="font/woff2"
      crossorigin
    />
    <link
      rel="preload"
      href="{{ asset('assets/fonts/hanken-grotesk/hanken-grotesk-latin.woff2') }}"
      as="font"
      type="font/woff2"
      crossorigin
    />
    <link
      rel="preload"
      href="{{ asset('assets/fonts/instrument-serif/instrument-serif-italic-latin.woff2') }}"
      as="font"
      type="font/woff2"
      crossorigin
    />
    <x-seo.structured-data :seo="$resolvedSeo" />
    @if($ga4Id)
      <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4Id }}"></script>
      <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($ga4Id), { anonymize_ip: true });
      </script>
    @endif
    <script>
      /* before first paint: mark JS on, so the loader and shutters only exist when motion can run them */
      document.documentElement.classList.add('js');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body>
    <a class="skip" href="#main">Skip to content</a>

    <x-loader />
    <x-header :pageKey="$pageKey" />

    <main id="main" class="page" data-page="{{ $pageKey }}" tabindex="-1">
      @yield('content')
    </main>

    <x-footer :showCta="$showCta" />
    <x-menu-drawer :pageKey="$pageKey" />
    <x-reel-modal />
    <x-curtain />
    <x-cursor />

    <div class="grain" aria-hidden="true"></div>

    <noscript>
      <p style="padding: 24px">Duno builds custom websites, web applications, and software in Srinagar, Kashmir. JavaScript enhances interactive animations.</p>
    </noscript>
  </body>
</html>

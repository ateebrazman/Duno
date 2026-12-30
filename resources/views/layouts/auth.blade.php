@props(['title' => 'Studio Console Sign In — Duno'])
<!DOCTYPE html>
<html lang="en-IN">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="robots" content="noindex, nofollow" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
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
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
  </head>
  <body class="auth-body">
    <main class="auth-wrap">
      <header class="auth-top">
        <a class="adm-brand" href="{{ route('home') }}">
          <x-logo />
          <span class="adm-badge">Console</span>
        </a>
        <x-button :href="route('home')" variant="ghost" icon="left">Back to website</x-button>
      </header>

      @yield('content')

      <footer class="auth-foot">
        <span>Duno Software &amp; Web Engineering Studio · Srinagar, Kashmir</span>
        <span>Protected admin console · <em>noindex</em></span>
      </footer>
    </main>
  </body>
</html>

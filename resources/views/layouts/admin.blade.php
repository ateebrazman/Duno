@props(['title' => 'Studio Console — Duno', 'pageKey' => 'dashboard'])
@php
    $unreadEnquiries = \App\Models\Enquiry::query()->where('status', 'new')->count();
    $admLinks = [
        ['key' => 'dashboard', 'label' => 'Overview', 'route' => 'admin.dashboard'],
        ['key' => 'projects', 'label' => 'Projects', 'route' => 'admin.projects.index'],
        ['key' => 'packages', 'label' => 'Packages', 'route' => 'admin.packages.index'],
        ['key' => 'posts', 'label' => 'Insights', 'route' => 'admin.posts.index'],
        ['key' => 'services', 'label' => 'Services', 'route' => 'admin.services.index'],
        ['key' => 'enquiries', 'label' => 'Enquiries', 'route' => 'admin.enquiries.index', 'badge' => $unreadEnquiries],
    ];
@endphp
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
  <body class="adm-body">
    <header class="adm-hdr">
      <div class="adm-hdr__in">
        <a class="adm-brand" href="{{ route('admin.dashboard') }}">
          <x-logo />
          <span class="adm-badge">Console</span>
        </a>

        <nav class="adm-nav" aria-label="Studio CMS">
          @foreach($admLinks as $link)
            <a
              href="{{ route($link['route']) }}"
              class="adm-nav__link{{ $pageKey === $link['key'] ? ' is-active' : '' }}"
            >
              <span>{{ $link['label'] }}</span>
              @if(!empty($link['badge']))
                <span class="adm-nav__count">{{ $link['badge'] }}</span>
              @endif
            </a>
          @endforeach
        </nav>

        <div class="adm-hdr__actions">
          <x-button :href="route('home')" variant="ghost" icon="arrow-ur" target="_blank">Live Site</x-button>
          <form method="post" action="{{ route('logout', [], false) }}">
            @csrf
            <x-button type="submit" variant="solid" icon="right">Sign out</x-button>
          </form>
          <button
            type="button"
            class="adm-hdr__burger"
            aria-label="Toggle studio menu"
            aria-expanded="false"
            data-adm-burger
          >
            <span></span>
            <span></span>
          </button>
        </div>
      </div>

      <nav class="adm-mobile-nav" data-adm-mobile-nav aria-label="Mobile Studio CMS">
        @foreach($admLinks as $link)
          <a
            href="{{ route($link['route']) }}"
            class="{{ $pageKey === $link['key'] ? 'is-active' : '' }}"
          >{{ $link['label'] }}@if(!empty($link['badge'])) ({{ $link['badge'] }})@endif</a>
        @endforeach
        <a href="{{ route('home') }}" target="_blank" rel="noreferrer">View Live Site</a>
        <form method="post" action="{{ route('logout', [], false) }}" style="margin-top: 6px;">
          @csrf
          <button type="submit" class="adm-btn-sm adm-btn-sm--cobalt" style="width: 100%; justify-content: center;">Sign out</button>
        </form>
      </nav>
    </header>

    <main class="adm-main">
      @if(session('status'))
        <div class="adm-toast" role="status" data-toast>
          <span class="adm-toast__msg">
            <span class="adm-toast__dot" aria-hidden="true"></span>
            {{ session('status') }}
          </span>
          <button type="button" class="adm-toast__close" aria-label="Dismiss message" data-toast-close>
            <x-icon name="close" :size="16" />
          </button>
        </div>
      @endif

      @if($errors->any())
        <div class="adm-toast" role="alert" style="background: #9f1212;" data-toast>
          <span class="adm-toast__msg">Please review the highlighted fields before saving.</span>
          <button type="button" class="adm-toast__close" aria-label="Dismiss error" data-toast-close>
            <x-icon name="close" :size="16" />
          </button>
        </div>
      @endif

      @yield('content')
    </main>

    <dialog id="adm-confirm-dialog" class="adm-dialog">
      <div class="adm-dialog__in">
        <h3 data-confirm-title>Confirm removal</h3>
        <p data-confirm-body>Are you sure you want to remove this entry?</p>
        <div class="adm-dialog__actions">
          <button type="button" class="adm-btn-sm" data-confirm-cancel>Cancel</button>
          <button type="button" class="adm-btn-sm adm-btn-sm--danger" data-confirm-ok>Remove</button>
        </div>
      </div>
    </dialog>
  </body>
</html>

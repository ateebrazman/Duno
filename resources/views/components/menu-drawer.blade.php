@props(['pageKey' => 'home'])
@php
    $activeNavId = match ($pageKey) {
        'project' => 'work',
        'post' => 'journal',
        default => $pageKey,
    };
@endphp
<div class="menu" role="dialog" aria-modal="true" aria-label="Menu" hidden>
  <div class="menu__top">
    <x-logo />
    <button class="menu__close" type="button" aria-label="Close menu">
      <x-icon name="close" :size="22" />
    </button>
  </div>

  <div class="menu__body">
    <nav class="menu__nav" aria-label="Menu">
      @foreach($navItems as $index => $item)
        <a
          class="menu__link{{ $activeNavId === $item['id'] ? ' is-active' : '' }}"
          href="{{ route($item['route']) }}"
          data-nav-id="{{ $item['id'] }}"
          data-preview-index="{{ $index % count($menuProjects) }}"
        >
          <span><em>0{{ $index + 1 }}</em>{{ $item['label'] }}</span>
        </a>
      @endforeach
    </nav>

    <div class="menu__preview" aria-hidden="true">
      @foreach($menuProjects as $index => $project)
        <img
          src="{{ asset('assets/images/'.$project['image']) }}"
          alt=""
          width="1600"
          height="1200"
          loading="lazy"
          decoding="async"
          draggable="false"
          class="{{ $index === 0 ? 'is-on' : '' }}"
        />
      @endforeach
    </div>
  </div>

  <div class="menu__foot">
    @if($studio['email'])
      <a href="mailto:{{ $studio['email'] }}">{{ $studio['email'] }}</a>
    @else
      <a href="{{ route('contact') }}">Start a project — {{ $studio['location'] }}</a>
    @endif
    <div class="menu__socials">
      @if(count($studio['socials']) > 0)
        @foreach($studio['socials'] as $social)
          <a href="{{ $social['url'] }}" target="_blank" rel="noreferrer">{{ $social['label'] }}</a>
        @endforeach
      @else
        <a href="{{ route('services') }}">Capabilities</a>
        <a href="{{ route('work') }}">Case studies</a>
      @endif
    </div>
  </div>
</div>

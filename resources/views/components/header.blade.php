@props(['pageKey' => 'home'])
@php
    $activeNavId = match ($pageKey) {
        'project' => 'work',
        'post' => 'journal',
        default => $pageKey,
    };
@endphp
<header class="hdr">
  <div class="hdr__in">
    <x-logo />
    <nav class="nav" aria-label="Main">
      @foreach($navItems as $item)
        <a
          class="nav__link{{ $activeNavId === $item['id'] ? ' is-active' : '' }}"
          href="{{ route($item['route']) }}"
          data-nav-id="{{ $item['id'] }}"
          @if($activeNavId === $item['id']) aria-current="page" @endif
        >
          <span class="nav__roll">
            <span>{{ $item['label'] }}</span>
            <span aria-hidden="true">{{ $item['label'] }}</span>
          </span>
        </a>
      @endforeach
      <span class="nav__bar" aria-hidden="true"></span>
    </nav>
    <div class="hdr__cta">
      <x-button :href="route('contact')" variant="ghost" icon="arrow-ur">Start a project</x-button>
    </div>
    <button
      class="hdr__menu"
      type="button"
      aria-label="Open menu"
      aria-haspopup="dialog"
    >
      <span></span>
      <span></span>
    </button>
  </div>
</header>

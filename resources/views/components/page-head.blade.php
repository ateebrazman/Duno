@props([
    'eyebrow',
    'lead' => null,
])
<header class="phead wrap">
  <x-eyebrow>{{ $eyebrow }}</x-eyebrow>
  <div class="phead__row">
    <h1 class="phead__title">{{ $title ?? $slot }}</h1>
    @if($lead || isset($aside))
      <div class="phead__aside">
        @if($lead)
          <p class="phead__lead">{{ $lead }}</p>
        @endif
        {{ $aside ?? '' }}
      </div>
    @endif
  </div>
  @isset($extra)
    <div class="phead__extra">{{ $extra }}</div>
  @endisset
</header>

@props([
    'src',
    'alt' => '',
    'w' => 1600,
    'h' => 1200,
    'class' => '',
    'pill' => null,
    'eager' => false,
])
<div {{ $attributes->merge(['class' => trim('reveal '.$class)]) }}>
  <div class="reveal__drift">
    <img
      src="{{ asset('assets/images/'.$src) }}"
      alt="{{ $alt }}"
      width="{{ $w }}"
      height="{{ $h }}"
      loading="{{ $eager ? 'eager' : 'lazy' }}"
      decoding="async"
      draggable="false"
    />
  </div>
  <span class="reveal__shutter" aria-hidden="true"></span>
  @if($pill)
    <span class="reveal__pill"><span class="reveal__dot"></span>{{ $pill }}</span>
  @endif
</div>

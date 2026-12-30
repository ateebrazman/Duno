@props([
    'items',
    'tone' => 'ink',
    'size' => 'big',
])
@php
    $sparkSize = $size === 'big' ? 46 : 22;
@endphp
<div {{ $attributes->merge(['class' => "marquee marquee--{$tone} marquee--{$size}"]) }} aria-label="{{ implode(', ', $items) }}" role="img">
  <div class="marquee__track" aria-hidden="true">
    @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
      @foreach($items as $index => $item)
        <span class="marquee__item">
          <span class="{{ $index % 2 ? 'marquee__word marquee__word--outline' : 'marquee__word' }}">{{ $item }}</span>
          <span class="marquee__spark" aria-hidden="true">
            <x-icon name="spark" :size="$sparkSize" />
          </span>
        </span>
      @endforeach
    @endfor
  </div>
</div>

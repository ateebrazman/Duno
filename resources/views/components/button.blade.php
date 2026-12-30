@props([
    'href' => null,
    'variant' => 'solid',
    'icon' => 'arrow',
    'type' => 'button',
    'disabled' => false,
    'cursor' => null,
])
@php
    $classes = "btn btn--{$variant}";
@endphp
@if($href)
<a {{ $attributes->merge(['class' => $classes, 'href' => $href]) }}@if($cursor) data-cursor="{{ $cursor }}"@endif>
  <span class="btn__inner" data-mag-inner>
    <span class="btn__roll">
      <span>{{ $slot }}</span>
      <span aria-hidden="true">{{ $slot }}</span>
    </span>
    @if($icon)
      <span class="btn__ico" data-icon="{{ $icon }}">
        <x-icon :name="$icon" :size="16" />
      </span>
    @endif
  </span>
</a>
@else
<button {{ $attributes->merge(['class' => $classes, 'type' => $type]) }}@if($disabled) disabled @endif @if($cursor) data-cursor="{{ $cursor }}"@endif>
  <span class="btn__inner" data-mag-inner>
    <span class="btn__roll">
      <span>{{ $slot }}</span>
      <span aria-hidden="true">{{ $slot }}</span>
    </span>
    @if($icon)
      <span class="btn__ico" data-icon="{{ $icon }}">
        <x-icon :name="$icon" :size="16" />
      </span>
    @endif
  </span>
</button>
@endif

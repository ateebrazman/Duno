@props(['light' => false])
<p {{ $attributes->merge(['class' => 'eyebrow'.($light ? ' eyebrow--light' : '')]) }}>
  <span class="eyebrow__bar" aria-hidden="true"></span>
  {{ $slot }}
</p>

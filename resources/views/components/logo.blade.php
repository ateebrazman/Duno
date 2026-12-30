<a {{ $attributes->merge(['class' => 'logo']) }} href="{{ route('home') }}" aria-label="{{ $studio['name'] }}, home">
  <svg class="logo__mark" viewBox="0 0 40 40" aria-hidden="true">
    <path d="M9 31V9h8.5c5.8 0 9.5 3.6 10.1 8.6" />
    <path d="M9 31h8.5c5.1 0 8.5-2.6 9.7-6.8" />
    <path class="logo__trail" d="M21 20h12M31 31h2" />
  </svg>
  <span class="logo__word">{{ $studio['name'] }}<span class="logo__dot">.</span></span>
</a>

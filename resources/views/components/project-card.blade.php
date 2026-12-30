@props([
    'project',
    'index',
    'tall' => false,
    'eager' => false,
])
<a
  class="pcard{{ $tall ? ' pcard--tall' : '' }}"
  href="{{ route('work.show', $project['slug']) }}"
  data-cursor="View"
  data-flip-id="{{ $project['slug'] }}"
>
  <div class="pcard__pic">
    <img
      src="{{ asset('assets/images/'.$project['image']) }}"
      alt="{{ $project['alt'] ?? $project['title'].', '.$project['kind'] }}"
      width="1600"
      height="1200"
      loading="{{ $eager ? 'eager' : 'lazy' }}"
      @if($eager) fetchpriority="high" @endif
      decoding="async"
      draggable="false"
    />
    <span class="pcard__tag">{{ $project['kind'] }}</span>
    <span class="pcard__go" aria-hidden="true">
      <x-icon name="arrow-ur" :size="18" />
    </span>
  </div>
  <div class="pcard__meta">
    <span class="pcard__no">0{{ $index + 1 }}</span>
    <h3>{{ $project['title'] }}</h3>
    <span class="pcard__year">{{ $project['year'] }}</span>
  </div>
</a>

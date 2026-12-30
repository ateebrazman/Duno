@props([
    'post',
    'big' => false,
])
<a
  class="post-card{{ $big ? ' post-card--big' : '' }}"
  href="{{ route('journal.show', $post['slug']) }}"
  data-cursor="Read"
>
  <div class="post-card__pic">
    <img
      src="{{ asset('assets/images/'.$post['image']) }}"
      alt="{{ $post['alt'] ?? $post['title'] }}"
      width="1600"
      height="1200"
      loading="{{ $big ? 'eager' : 'lazy' }}"
      @if($big) fetchpriority="high" @endif
      decoding="async"
      draggable="false"
    />
  </div>
  <div class="post-card__meta">
    <span class="chip">{{ $post['tag'] }}</span>
    <span>{{ $post['formatted_date'] }} · {{ $post['read'] }} min read</span>
  </div>
  <h3>{{ $post['title'] }}</h3>
  @if($big)
    <p>{{ $post['excerpt'] }}</p>
  @endif
  <span class="post-card__more">
    Read article <x-icon name="arrow" :size="15" />
  </span>
</a>

<section class="latest wrap" aria-labelledby="latest-title">
  <div class="latest__head">
    <div>
      <x-eyebrow>Engineering insights</x-eyebrow>
      <h2 id="latest-title" class="latest__title">
        Notes from <em>the build.</em>
      </h2>
    </div>
    <x-button :href="route('journal')" variant="ghost">All articles</x-button>
  </div>

  <div class="latest__grid">
    @foreach($latestPosts as $post)
      <x-post-card :post="$post" />
    @endforeach
  </div>
</section>

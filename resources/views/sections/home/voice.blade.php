<section class="voice" data-tone="dark" aria-label="Duno engineering standard">
  <div class="wrap voice__in">
    <span class="voice__mark" aria-hidden="true">
      <x-icon name="spark" :size="48" />
    </span>
    <blockquote>
      <p class="voice__quote">{{ $testimonial['text'] }}</p>
      <footer>
        <span class="voice__ini" aria-hidden="true">{{ $testimonial['initials'] }}</span>
        <span><b>{{ $testimonial['who'] }}</b>{{ $testimonial['role'] }}</span>
      </footer>
    </blockquote>
  </div>

  <x-marquee :items="$clients" tone="cobalt" size="small" />
</section>

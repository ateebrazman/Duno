<section class="deal" data-tone="dark" aria-labelledby="deal-title">
  <div class="deal__stage">
    <div class="deal__head wrap">
      <div>
        <x-eyebrow :light="true">What we build</x-eyebrow>
        <h2 id="deal-title" class="deal__title">
          Custom software <br />built to <em>scale.</em>
        </h2>
      </div>
      <div class="deal__aside">
        <p>Websites, business systems, e-commerce storefronts, and automation pipelines engineered by one cohesive team.</p>
        <x-button :href="route('services')" variant="light">All services</x-button>
      </div>
    </div>

    <div class="deal__row wrap">
      @foreach($services as $service)
        <a
          class="deal__card"
          href="{{ route('services.show', $service['slug']) }}"
          data-cursor="Explore"
          data-track-service="{{ $service['slug'] }}"
        >
          <div class="deal__body">
            <div class="deal__top">
              <span class="deal__no">{{ $service['no'] }}</span>
              <span class="deal__go">
                <x-icon name="arrow-ur" :size="16" />
              </span>
            </div>
            <h3>{{ $service['title'] }}</h3>
            <p>{{ $service['short'] }}</p>
            <div class="deal__img">
              <img
                src="{{ asset('assets/images/'.$service['image']) }}"
                alt="{{ $service['alt'] ?? $service['title'].' by Duno in Kashmir' }}"
                width="1194"
                height="1600"
                loading="lazy"
                decoding="async"
                draggable="false"
              />
            </div>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

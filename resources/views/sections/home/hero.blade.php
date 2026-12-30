<section class="hero" aria-label="Introduction">
  <div class="hero__stage">
    <div class="hero__media">
      <div class="hero__zoom">
        <div class="hero__inner">
          <img
            class="hero__img"
            src="{{ asset('assets/images/hero-still.webp') }}"
            alt="Duno software engineering showcase featuring StayOS Hotel PMS, BeetFlow CRM, and Driyum Laravel 13 commerce"
            width="2400"
            height="1350"
            loading="eager"
            fetchpriority="high"
            decoding="async"
            draggable="false"
          />
          <canvas class="hero__canvas" aria-hidden="true"></canvas>
        </div>
      </div>
      <span class="hero__shade" aria-hidden="true"></span>
    </div>

    <div class="hero__copy">
      <x-eyebrow>Web &amp; Software Company · Srinagar, Kashmir</x-eyebrow>
      <h1 class="hero__title">
        <span class="hero__line hero__line--1">Websites &amp;</span>
        <span class="hero__line hero__line--2">Software in</span>
        <span class="hero__line hero__line--3"><em>Kashmir</em><i class="dot">.</i></span>
      </h1>
      <p class="hero__sub">
        {{ $studio['name'] }} is a Srinagar-based software development company engineering custom websites, web applications, SaaS platforms, CRM tools, and e-commerce stores across Kashmir and India.
      </p>
      <div class="hero__actions">
        <x-button :href="route('contact')" icon="arrow-ur" cursor="Start" data-track-cta="hero_start">Start Your Project</x-button>
        <x-button :href="route('work')" variant="ghost" cursor="Explore">Explore Our Work</x-button>
        <button class="play" type="button" data-open-reel data-cursor="Play" aria-label="Play product showcase reel">
          <span class="play__disc">
            <x-icon name="play" :size="16" />
          </span>
          <span>Product reel</span>
        </button>
      </div>
    </div>

    <div class="hero__slot" aria-hidden="true"></div>

    <div class="hero__over" aria-hidden="true">
      <p class="hero__over-t">
        <span class="ol"><span>Engineered in Srinagar.</span></span>
        <span class="ol"><span><em>Built for the world.</em></span></span>
      </p>
    </div>

    <div class="hero__hud" aria-hidden="true">
      <span class="hero__rec"></span>
      DUNO 26 <span class="hero__tc">00:00:00:00</span>
    </div>

    <div class="hero__rail" aria-hidden="true">
      <span>01</span>
      <i><b class="hero__rail-fill"></b></i>
      <span>04</span>
    </div>

    <button class="hero__cue" type="button" aria-label="Scroll to explore">
      <span class="hero__cue-line"></span>
      Scroll to explore
    </button>
  </div>

  <div class="hero__dark" data-tone="dark" aria-hidden="true"></div>
</section>

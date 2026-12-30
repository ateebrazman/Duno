<section class="intro wrap" aria-labelledby="intro-title">
  <x-reveal-image
    src="duno-software-development-studio-kashmir.webp"
    alt="Architectural monolith with cobalt portal symbolizing Duno custom software engineering in Srinagar, Kashmir"
    :w="1600"
    :h="1200"
    class="intro__media"
    pill="Srinagar · Kashmir"
  />

  <div class="intro__copy">
    <x-eyebrow>About Duno · Kashmir Valley</x-eyebrow>
    <h2 id="intro-title" class="intro__statement">
      Engineered in Kashmir. <br />Built for the <em>world.</em>
    </h2>
    <p class="intro__body">
      Based in Srinagar, Jammu and Kashmir, Duno partners with ambitious businesses across Kashmir Valley and globally to replace slow generic templates with fast custom websites, Laravel web applications, hotel management systems, e-commerce stores, and workflow automation.
    </p>
    <div class="intro__stats">
      @foreach($stats as $stat)
        <div class="intro__stat">
          <strong><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span>{{ $stat['suffix'] }}</strong>
          <span>{{ $stat['label'] }}</span>
        </div>
      @endforeach
    </div>
    <x-button :href="route('about')" variant="ghost">About {{ $studio['name'] }}</x-button>
  </div>

  <span class="intro__spark" aria-hidden="true">
    <x-icon name="spark" :size="64" />
  </span>
</section>

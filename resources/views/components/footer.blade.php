@props(['showCta' => true])
@php
    $studioTime = now($studio['timeZone'])->format('H:i');
@endphp
<footer class="ftr" data-tone="dark">
  @if($showCta)
    <section class="cta" aria-labelledby="cta-title">
      <div class="cta__panel">
        <span class="cta__glow" aria-hidden="true"></span>
        <div class="cta__copy">
          <h2 id="cta-title" class="cta__title">Let’s build something <em>extraordinary.</em></h2>
          <p>Need a business website, custom web app, hotel PMS, or e-commerce store in Kashmir? Request a project quotation tailored to your workflows.</p>
        </div>
        <x-button :href="route('contact')" icon="arrow-ur" cursor="Start" data-track-cta="footer_quote">Get a Project Quote</x-button>
      </div>
    </section>
  @endif

  <div class="ftr__grid">
    <div class="ftr__col ftr__col--lead">
      <x-logo />
      <p>Srinagar, Jammu &amp; Kashmir software engineering company building custom websites, SaaS platforms, e-commerce storefronts, and automation systems.</p>
    </div>

    <nav class="ftr__col" aria-label="Primary pages">
      <h3>Company</h3>
      @foreach($navItems as $item)
        <a href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
      @endforeach
      <a href="{{ route('solutions') }}">Industry Solutions</a>
    </nav>

    <div class="ftr__col">
      <h3>Capabilities</h3>
      <a href="{{ route('services.show', 'website-development') }}">Website Development</a>
      <a href="{{ route('services.show', 'software-development') }}">Custom Software &amp; CRM</a>
      <a href="{{ route('services.show', 'web-application-development') }}">Web Apps &amp; SaaS</a>
      <a href="{{ route('services.show', 'ecommerce-development') }}">E-Commerce Stores</a>
      <a href="{{ route('services.show', 'ui-ux-design') }}">UI/UX &amp; 3D Design</a>
    </div>

    <div class="ftr__col">
      <h3>Srinagar &amp; Kashmir</h3>
      @if($studio['email'])
        <a href="mailto:{{ $studio['email'] }}" data-track-contact="email">{{ $studio['email'] }}</a>
      @else
        <a href="{{ route('contact') }}">Request project quote</a>
      @endif
      @if($studio['phone'])
        <a href="tel:{{ preg_replace('/\s+/', '', $studio['phone']) }}" data-track-contact="phone">{{ $studio['phone'] }}</a>
      @endif
      @if($studio['whatsapp'])
        <a href="{{ $studio['whatsapp'] }}" target="_blank" rel="noreferrer" data-track-contact="whatsapp">WhatsApp consultation</a>
      @endif
      <p class="ftr__clock">
        <span class="ftr__live" aria-hidden="true"></span>
        {{ $studio['city'] }}, J&amp;K <span data-studio-hm data-tz="{{ $studio['timeZone'] }}">{{ $studioTime }}</span> IST
      </p>
    </div>
  </div>

  <div class="ftr__bottom">
    <p class="ftr__giant" aria-hidden="true">{{ $studio['name'] }}</p>
    <div class="ftr__bar">
      <span>© {{ date('Y') }} {{ $studio['name'] }} · {{ $studio['city'] }}, {{ $studio['region'] }}</span>
      <div class="ftr__legal">
        @if(count($studio['socials']) > 0)
          <div class="ftr__socials">
            @foreach($studio['socials'] as $social)
              <a
                href="{{ $social['url'] }}"
                target="_blank"
                rel="noreferrer"
                aria-label="{{ $social['label'] }}"
                class="ftr__social"
              >
                <x-icon :name="$social['id']" :size="18" />
              </a>
            @endforeach
          </div>
        @endif
        <a href="{{ route('legal.privacy') }}">Privacy</a>
        <a href="{{ route('legal.terms') }}">Terms</a>
        <a href="{{ route('sitemap') }}">Sitemap</a>
      </div>
      <button type="button" class="ftr__top">
        Back to top <x-icon name="arrow" :size="14" class="rot-up" />
      </button>
    </div>
  </div>
</footer>

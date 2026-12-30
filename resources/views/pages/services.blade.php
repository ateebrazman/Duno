@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  <x-page-head
    eyebrow="Services · Srinagar, Kashmir"
    lead="Custom website development, Laravel business software, SaaS platforms, e-commerce stores, and UI/UX engineering tailored to your operations."
  >
    <x-slot:title>Four practices. <br /><em>Full-stack</em> delivery.</x-slot:title>
    <x-slot:extra>
      <div class="chips" role="navigation" aria-label="Dedicated service pages">
        @foreach($servicePages as $sp)
          <a class="chipbtn" href="{{ route('services.show', $sp['slug']) }}">{{ $sp['nav_label'] }}</a>
        @endforeach
      </div>
    </x-slot:extra>
  </x-page-head>

  <section class="crafts wrap" aria-label="Services" data-focus-service="{{ $focusService }}">
    <div class="crafts__pics" aria-hidden="true">
      @foreach($services as $index => $service)
        <div class="crafts__pic{{ $index === 0 ? ' is-on' : '' }}" data-craft-pic="{{ $index }}">
          <img
            src="{{ asset('assets/images/'.$service['image']) }}"
            alt="{{ $service['alt'] ?? $service['title'] }}"
            width="1194"
            height="1600"
            loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
            @if($index === 0) fetchpriority="high" @endif
            decoding="async"
            draggable="false"
          />
        </div>
      @endforeach
      <span class="crafts__count"><b data-craft-no>01</b> / 0{{ count($services) }}</span>
    </div>

    <div class="crafts__list">
      @foreach($services as $index => $service)
        <article id="craft-{{ $service['id'] }}" class="craft">
          <span class="craft__no">{{ $service['no'] }}</span>
          <h2>{{ $service['title'] }}</h2>
          <div class="craft__mob">
            <img
              src="{{ asset('assets/images/'.$service['image']) }}"
              alt="{{ $service['alt'] ?? $service['title'] }}"
              width="1194"
              height="1600"
              loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
              decoding="async"
              draggable="false"
            />
          </div>
          <p class="craft__body">{{ $service['body'] }}</p>
          <ul class="craft__items">
            @foreach($service['items'] as $item)
              <li><x-icon name="check" :size="15" />{{ $item }}</li>
            @endforeach
          </ul>
          <div class="craft__cta craft__cta--row">
            <x-button :href="route('services.show', $service['slug'])" variant="ghost" icon="arrow">
              View {{ $service['title'] }} details
            </x-button>
            <x-button :href="route('contact', ['service' => $service['id']])" icon="arrow-ur" data-track-service="{{ $service['slug'] }}">
              Get a Quote
            </x-button>
          </div>
        </article>
      @endforeach
    </div>
  </section>

  <section id="plans" class="plans" data-tone="dark" aria-labelledby="plans-title" data-plan-contact-base="{{ route('contact', [], false) }}">
    <div class="wrap">
      <div class="plans__head">
        <x-eyebrow :light="true">Clear packages &amp; pricing</x-eyebrow>
        <h2 id="plans-title" class="plans__title">Transparent pricing. <em>Zero hidden fees.</em></h2>
        <p class="plans__sub">Fixed-scope packages built for rapid delivery, dependable performance, and full source code ownership.</p>
        <div class="plans__trust">
          <span><x-icon name="check" :size="15" /> 100% IP Ownership Handover</span>
          <span><x-icon name="check" :size="15" /> Milestone Billing Schedule</span>
          <span><x-icon name="check" :size="15" /> 30–180 Days Included Support</span>
        </div>
      </div>

      <div class="plans__controls">
        <div class="plans__tabs" role="tablist" aria-label="Package categories" data-plan-tabs>
          @foreach($packageCategories as $cat)
            @php $isCatOn = ($cat['id'] ?? '') === ($activeCategory['id'] ?? 'static'); @endphp
            <button
              type="button"
              role="tab"
              aria-selected="{{ $isCatOn ? 'true' : 'false' }}"
              class="plans__tab{{ $isCatOn ? ' is-on' : '' }}"
              data-plan-cat="{{ $cat['id'] }}"
            >{{ $cat['label'] }}</button>
          @endforeach
        </div>

        <div class="plans__mode" role="group" aria-label="Support mode" data-plan-modes>
          <button
            type="button"
            class="plans__mode-btn{{ $activeMode === 'standard' ? ' is-on' : '' }}"
            aria-pressed="{{ $activeMode === 'standard' ? 'true' : 'false' }}"
            data-plan-mode="standard"
          >One-Time Build</button>
          <button
            type="button"
            class="plans__mode-btn{{ $activeMode === 'managed' ? ' is-on' : '' }}"
            aria-pressed="{{ $activeMode === 'managed' ? 'true' : 'false' }}"
            data-plan-mode="managed"
          >
            Build + 1 Year Support
            <span class="plans__mode-tag">Managed SLA</span>
          </button>
        </div>
      </div>

      <div class="plans__grid" data-plans-grid>
        @foreach($plans as $slotIndex => $plan)
          @php
            $isFeatured = !empty($plan['featured']);
            $priceText = $activeMode === 'managed' ? $plan['price_mng'] : $plan['price_std'];
            $periodText = $activeMode === 'managed' ? $plan['period_mng'] : $plan['period_std'];
          @endphp
          <div class="plan{{ $isFeatured ? ' plan--hot' : '' }}" data-plan-slot="{{ $slotIndex }}">
            <div class="plan__body">
              @if($isFeatured)
                <span class="plan__flag">Most Popular</span>
              @endif
              <span class="plan__tier" data-plan-tier>{{ $plan['tier'] }}</span>
              <h3 data-plan-name>{{ $plan['name'] }}</h3>
              <p data-plan-desc>{{ $plan['desc'] }}</p>

              <div class="plan__price-row">
                <strong class="plan__price" data-plan-price>{{ $priceText }}</strong>
                <span class="plan__period" data-plan-period>{{ $periodText }}</span>
              </div>

              <div class="plan__specs">
                <div class="plan__spec">
                  <span>Delivery</span>
                  <b data-plan-delivery>{{ $plan['delivery'] }}</b>
                </div>
                <div class="plan__spec">
                  <span>Scope</span>
                  <b data-plan-scope>{{ $plan['scope'] }}</b>
                </div>
              </div>

              <ul data-plan-features>
                @foreach($plan['features'] as $feature)
                  <li><x-icon name="check" :size="15" /><span>{{ $feature }}</span></li>
                @endforeach
              </ul>

              <x-button
                :href="route('contact', ['plan' => $plan['id'], 'mode' => $activeMode])"
                :variant="$isFeatured ? 'light' : 'ghost'"
                data-plan-cta
              >{{ $plan['cta'] }}</x-button>
            </div>
          </div>
        @endforeach
      </div>

      <script type="application/json" data-plans-catalog>@json($packageCategories)</script>
    </div>
  </section>

  <section class="faq wrap" aria-labelledby="faq-title">
    <div class="faq__head">
      <x-eyebrow>Questions</x-eyebrow>
      <h2 id="faq-title" class="faq__title">Frequently <em>asked.</em></h2>
      <p class="faq__sub">Explore our industry solutions across Kashmir:</p>
      <div class="faq__links">
        @foreach($footerSolutions as $solution)
          <a class="chipbtn" href="{{ route('solutions.show', $solution['slug']) }}">{{ ucfirst($solution['slug']) }}</a>
        @endforeach
      </div>
    </div>

    <div class="faq__list">
      @foreach($faqs as $index => $faq)
        <div class="faq__item{{ $index === 0 ? ' is-open' : '' }}">
          <h3>
            <button
              type="button"
              aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
              aria-controls="faq-a-{{ $index }}"
            >
              {{ $faq['q'] }}
              <span class="faq__plus" aria-hidden="true">
                <x-icon name="plus" :size="18" />
              </span>
            </button>
          </h3>
          <div id="faq-a-{{ $index }}" class="faq__a" role="region">
            <div><p>{{ $faq['a'] }}</p></div>
          </div>
        </div>
      @endforeach
    </div>
  </section>
@endsection

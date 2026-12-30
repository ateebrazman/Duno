@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  <x-page-head :eyebrow="$service['eyebrow']" :lead="$service['lead']">
    <x-slot:title>{{ $service['h1_line_1'] }} <br />{{ $service['h1_line_2'] }} <em>{{ $service['h1_em'] }}</em></x-slot:title>
    <x-slot:extra>
      <x-seo.breadcrumbs :items="$seo['breadcrumbs']" />
    </x-slot:extra>
  </x-page-head>

  <section class="wide" aria-label="{{ $service['seo_heading'] }}">
    <div class="wide__frame">
      <img
        src="{{ asset('assets/images/'.$service['image']) }}"
        alt="{{ $service['alt'] }}"
        width="1194"
        height="1600"
        loading="eager"
        fetchpriority="high"
        decoding="async"
        draggable="false"
      />
    </div>
  </section>

  <section class="wrap case__body">
    <p class="case__intro">{{ $service['overview'] }}</p>

    <div class="case__specs">
      <div class="case__col">
        <x-eyebrow>Key deliverables</x-eyebrow>
        <h2>What we build in {{ $service['nav_label'] }}</h2>
        <ul class="case__features">
          @foreach($service['capabilities'] as $cap)
            <li><x-icon name="check" :size="15" />{{ $cap }}</li>
          @endforeach
        </ul>
      </div>

      <div class="case__col">
        <x-eyebrow>Kashmir &amp; remote delivery</x-eyebrow>
        <h2>Ready to scope your project?</h2>
        <p>Duno engineers custom codebases directly from Srinagar, Jammu and Kashmir—delivering maintainable source repositories, clean UX, and full technical documentation.</p>
        <div class="case__cta-row" style="margin-top:22px;">
          <x-button :href="route('contact', ['service' => $service['slug']])" icon="arrow-ur">
            Request {{ $service['nav_label'] }} Quote
          </x-button>
          <x-button :href="route('services')" variant="ghost" icon="arrow">All practices</x-button>
        </div>
      </div>
    </div>
  </section>

  @if(count($relatedProjects) > 0)
    <section class="wrap seosec" aria-labelledby="rel-work-title">
      <div class="seosec__head">
        <x-eyebrow>Verified builds</x-eyebrow>
        <h2 id="rel-work-title" class="latest__title">Related <em>case studies.</em></h2>
      </div>
      <div class="latest__grid">
        @foreach($relatedProjects as $index => $project)
          <x-project-card :project="$project" :index="$index" />
        @endforeach
      </div>
    </section>
  @endif

  @if(!empty($service['faqs']))
    <section class="faq wrap" aria-labelledby="svc-faq-title">
      <div class="faq__head">
        <x-eyebrow>Questions</x-eyebrow>
        <h2 id="svc-faq-title" class="faq__title">About this <em>practice.</em></h2>
        <div class="faq__links">
          @foreach($otherServices as $other)
            <a class="chipbtn" href="{{ route('services.show', $other['slug']) }}">{{ $other['nav_label'] }}</a>
          @endforeach
        </div>
      </div>

      <div class="faq__list">
        @foreach($service['faqs'] as $index => $faq)
          <div class="faq__item{{ $index === 0 ? ' is-open' : '' }}">
            <h3>
              <button
                type="button"
                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                aria-controls="svc-faq-{{ $index }}"
              >
                {{ $faq['q'] }}
                <span class="faq__plus" aria-hidden="true">
                  <x-icon name="plus" :size="18" />
                </span>
              </button>
            </h3>
            <div id="svc-faq-{{ $index }}" class="faq__a" role="region">
              <div><p>{{ $faq['a'] }}</p></div>
            </div>
          </div>
        @endforeach
      </div>
    </section>
  @endif
@endsection

@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  <x-page-head :eyebrow="$solution['eyebrow']" :lead="$solution['lead']">
    <x-slot:title>{{ $solution['h1_line_1'] }} <br />{{ $solution['h1_line_2'] }} <em>{{ $solution['h1_em'] }}</em></x-slot:title>
    <x-slot:extra>
      <x-seo.breadcrumbs :items="$seo['breadcrumbs']" />
    </x-slot:extra>
  </x-page-head>

  <section class="wide" aria-label="{{ $solution['title'] }}">
    <div class="wide__frame">
      <img
        src="{{ asset('assets/images/'.$solution['image']) }}"
        alt="{{ $solution['alt'] }}"
        width="1600"
        height="1200"
        loading="eager"
        fetchpriority="high"
        decoding="async"
        draggable="false"
      />
    </div>
  </section>

  <section class="wrap case__body">
    <div class="case__specs" style="border-top:0;margin-top:0;padding-top:0;">
      <div class="case__col">
        <x-eyebrow>Included capabilities</x-eyebrow>
        <h2>{{ $solution['title'] }}</h2>
        <ul class="case__features">
          @foreach($solution['capabilities'] as $cap)
            <li><x-icon name="check" :size="15" />{{ $cap }}</li>
          @endforeach
        </ul>
      </div>

      <div class="case__col">
        @if($primaryProject)
          <x-eyebrow>Proven reference build</x-eyebrow>
          <h2>{{ $primaryProject['title'] }} — {{ $primaryProject['kind'] }}</h2>
          <p>{{ $primaryProject['intro'] }}</p>
          <div class="case__cta-row" style="margin-top:22px;">
            <x-button :href="route('work.show', $primaryProject['slug'])" variant="ghost" icon="arrow">
              View {{ $primaryProject['title'] }} case study
            </x-button>
            <x-button :href="route('contact')" icon="arrow-ur">Request consultation</x-button>
          </div>
        @endif
      </div>
    </div>
  </section>

  @if(!empty($solution['faqs']))
    <section class="faq wrap" aria-labelledby="sol-faq-title">
      <div class="faq__head">
        <x-eyebrow>Questions</x-eyebrow>
        <h2 id="sol-faq-title" class="faq__title">Solution <em>FAQ.</em></h2>
        <div class="faq__links">
          @foreach($otherSolutions as $other)
            <a class="chipbtn" href="{{ route('solutions.show', $other['slug']) }}">{{ ucfirst($other['slug']) }}</a>
          @endforeach
        </div>
      </div>

      <div class="faq__list">
        @foreach($solution['faqs'] as $index => $faq)
          <div class="faq__item{{ $index === 0 ? ' is-open' : '' }}">
            <h3>
              <button
                type="button"
                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                aria-controls="sol-faq-{{ $index }}"
              >
                {{ $faq['q'] }}
                <span class="faq__plus" aria-hidden="true">
                  <x-icon name="plus" :size="18" />
                </span>
              </button>
            </h3>
            <div id="sol-faq-{{ $index }}" class="faq__a" role="region">
              <div><p>{{ $faq['a'] }}</p></div>
            </div>
          </div>
        @endforeach
      </div>
    </section>
  @endif
@endsection

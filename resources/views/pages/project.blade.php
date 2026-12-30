@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  <div class="case" data-project-slug="{{ $project['slug'] }}">
    <section class="case__hero" data-tone="dark">
      <div class="case__hero-pic">
        <img
          src="{{ asset('assets/images/'.$project['image']) }}"
          alt="{{ $project['alt'] ?? $project['title'].' platform preview' }}"
          width="1600"
          height="1200"
          loading="eager"
          fetchpriority="high"
          decoding="async"
          draggable="false"
        />
      </div>
      <span class="case__hero-shade" aria-hidden="true"></span>
      <div class="case__hero-copy wrap">
        <a class="case__crumb" href="{{ route('work') }}">
          <x-icon name="left" :size="15" /> All projects
        </a>
        <h1 class="case__title">{{ $project['title'] }}</h1>
        <p class="case__kind">{{ $project['kind'] }} · {{ $categoryLabel }} · {{ $project['year'] }}</p>
      </div>
    </section>

    <div class="wrap case__crumbs">
      <x-seo.breadcrumbs :items="$seo['breadcrumbs']" />
    </div>

    <section class="case__facts wrap" aria-label="Project overview">
      <div class="case__fact">
        <span>Client / Sector</span>
        <b>{{ $project['client'] }} · {{ $project['industry'] }}</b>
      </div>
      <div class="case__fact">
        <span>Year</span>
        <b>{{ $project['year'] }}</b>
      </div>
      <div class="case__fact">
        <span>Discipline</span>
        <b>{{ $categoryLabel }}</b>
      </div>
      <div class="case__fact">
        <span>Engineering scope</span>
        <b>{{ implode(', ', $project['role']) }}</b>
      </div>
    </section>

    <section class="wrap case__body">
      <p class="case__intro">{{ $project['intro'] }}</p>
      <div class="case__cols">
        <div class="case__col">
          <x-eyebrow>Business challenge</x-eyebrow>
          <h2>What the product solved</h2>
          <p>{{ $project['challenge'] }}</p>
        </div>
        <div class="case__col">
          <x-eyebrow>Implemented architecture</x-eyebrow>
          <h2>How we engineered it</h2>
          <p>{{ $project['approach'] }}</p>
        </div>
      </div>

      <div class="case__specs">
        <div class="case__col">
          <x-eyebrow>Core modules</x-eyebrow>
          <ul class="case__features">
            @foreach($project['features'] as $feature)
              <li><x-icon name="check" :size="15" />{{ $feature }}</li>
            @endforeach
          </ul>
          @if(count($relatedServices) > 0)
            <div class="case__services">
              <span>Related services:</span>
              @foreach($relatedServices as $relSvc)
                <a class="chipbtn" href="{{ route('services.show', $relSvc['slug']) }}">{{ $relSvc['nav_label'] }}</a>
              @endforeach
            </div>
          @endif
        </div>
        <div class="case__col">
          <x-eyebrow>Technology stack</x-eyebrow>
          <div class="case__stack">
            @foreach($project['stack'] as $tech)
              <span class="chip">{{ $tech }}</span>
            @endforeach
          </div>
          <p class="case__status">{{ $project['live_status'] }}</p>
          <div class="case__cta-row">
            @if(!empty($project['live_url']))
              <x-button :href="$project['live_url']" variant="ghost" icon="arrow-ur" target="_blank" rel="noreferrer">
                Visit live platform
              </x-button>
            @endif
            <x-button :href="route('contact')" icon="arrow-ur">
              Discuss a similar project
            </x-button>
          </div>
        </div>
      </div>
    </section>

    <div class="case__open">
      <img
        src="{{ asset('assets/images/'.$project['extra']) }}"
        alt="{{ $project['extra_alt'] ?? $project['title'].' user interface overview' }}"
        width="1600"
        height="1200"
        loading="lazy"
        decoding="async"
        draggable="false"
      />
    </div>

    <section class="wrap case__pair">
      <div class="case__detail">
        <img
          src="{{ asset('assets/images/'.$project['image']) }}"
          alt="{{ $project['alt'] ?? $project['title'].' interface detail' }}"
          width="1600"
          height="1200"
          loading="lazy"
          decoding="async"
          draggable="false"
        />
      </div>
      <div class="case__quote" data-tone="dark">
        <p>“{{ $project['highlight']['text'] }}”</p>
        <span>{{ $project['highlight']['who'] }}</span>
      </div>
    </section>

    <section class="wrap case__results" aria-label="Delivered outcomes">
      @foreach($project['results'] as $result)
        <div class="case__result">
          <strong>{{ $result['value'] }}</strong>
          <span>{{ $result['label'] }}</span>
        </div>
      @endforeach
    </section>

    @if($nextProject)
      <a
        class="case__next"
        href="{{ route('work.show', $nextProject['slug']) }}"
        data-tone="dark"
        data-cursor="Next"
      >
        <div class="case__next-pic">
          <img
            src="{{ asset('assets/images/'.$nextProject['image']) }}"
            alt="{{ $nextProject['alt'] ?? $nextProject['title'] }}"
            width="1600"
            height="1200"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </div>
        <span class="case__next-shade" aria-hidden="true"></span>
        <span class="case__next-copy wrap">
          <span class="case__next-label">
            Next case study <x-icon name="arrow" :size="16" />
          </span>
          <span class="case__next-title">{{ $nextProject['title'] }}</span>
        </span>
      </a>
    @endif
  </div>
@endsection

@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  <x-page-head
    eyebrow="Studio · {{ $studio['city'] }}, {{ $studio['region'] }}"
    lead="Duno is a Srinagar, Kashmir-based software engineering studio building custom websites, web applications, e-commerce stores, and scalable business software."
  >
    <x-slot:title>Engineered in Kashmir. <br /><em>Built</em> for scale.</x-slot:title>
    <x-slot:extra>
      <x-seo.breadcrumbs :items="$seo['breadcrumbs']" />
    </x-slot:extra>
  </x-page-head>

  <section class="wide" aria-label="Duno Srinagar software architecture overview">
    <div class="wide__frame">
      <img
        src="{{ asset('assets/images/duno-software-development-studio-kashmir.webp') }}"
        alt="Duno Srinagar software engineering workspace showcasing StayOS Hotel PMS and Laravel architecture"
        width="1600"
        height="1200"
        loading="eager"
        fetchpriority="high"
        decoding="async"
        draggable="false"
      />
    </div>
  </section>

  <section class="manifesto wrap" aria-label="Studio narrative">
    <x-eyebrow>Who we are</x-eyebrow>
    <p class="manifesto__text">
      Custom software should remove operational friction, not add it. From interactive websites to <em>relational backends</em> and scalable SaaS platforms, our engineering in Srinagar, Kashmir brings strategy, design, and full-stack code into one coherent build.
    </p>
  </section>

  <section class="values wrap" aria-labelledby="values-title">
    <h2 id="values-title" class="values__title">Three engineering rules we <em>keep.</em></h2>
    <div class="values__grid">
      @foreach($values as $value)
        <div class="value">
          <span class="value__rule"></span>
          <span class="value__no">{{ $value['no'] }}</span>
          <h3>{{ $value['title'] }}</h3>
          <p>{{ $value['body'] }}</p>
        </div>
      @endforeach
    </div>
  </section>

  <section class="team" data-tone="dark" aria-labelledby="team-title">
    <div class="wrap">
      <div class="team__head">
        <div>
          <x-eyebrow :light="true">Engineering leadership</x-eyebrow>
          <h2 id="team-title" class="team__title">Direct work, <em>senior engineers.</em></h2>
        </div>
        <p>Every architecture decision, database schema, API integration, and UI interaction is engineered directly by our leadership team in Kashmir.</p>
      </div>

      <div class="team__grid team__grid--studio">
        @foreach($team as $member)
          <figure class="member">
            <div class="member__wrap">
              <a class="member__pic" href="{{ route('team.show', $member['slug']) }}" data-cursor="Profile">
                <img
                  src="{{ asset('assets/images/'.$member['image']) }}"
                  alt="{{ $member['name'] }}, {{ $member['role'] }} at Duno in Srinagar, Kashmir"
                  width="800"
                  height="1000"
                  loading="lazy"
                  decoding="async"
                  draggable="false"
                />
              </a>
              <figcaption>
                <b><a href="{{ route('team.show', $member['slug']) }}">{{ $member['name'] }}</a></b>
                <span>{{ $member['role'] }}</span>
                <div class="member__links">
                  <a class="member__link" href="{{ route('team.show', $member['slug']) }}">
                    Profile <x-icon name="arrow" :size="13" />
                  </a>
                  @if(!empty($member['github']))
                    <a class="member__link" href="{{ $member['github'] }}" target="_blank" rel="noreferrer">
                      GitHub <x-icon name="github" :size="13" />
                    </a>
                  @endif
                </div>
              </figcaption>
            </div>
          </figure>
        @endforeach

        <aside class="team__note" aria-label="Direct engineering standards">
          <p class="team__note-lead">
            Your build stays with the engineers writing the system — from database schema and Laravel services to pixel-level UI craft.
          </p>
          <ul class="team__standards">
            <li>
              <span>01</span>
              <div>
                <b>Architecture First</b>
                <p>Normalized MySQL schemas, Redis queues, and Laravel APIs engineered for long-term scale.</p>
              </div>
            </li>
            <li>
              <span>02</span>
              <div>
                <b>Srinagar + Global Delivery</b>
                <p>Based in Kashmir with direct founder access, transparent milestones, and Razorpay or global integrations.</p>
              </div>
            </li>
            <li>
              <span>03</span>
              <div>
                <b>Full Source Ownership</b>
                <p>Clean Git repositories, verified builds, and zero proprietary lock-in upon handover.</p>
              </div>
            </li>
          </ul>
          <div class="team__cta">
            <x-button :href="route('contact')" variant="ghost" icon="arrow-ur" cursor="Say hi">Work with the engineers</x-button>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="awards wrap" aria-labelledby="awards-title">
    <div class="awards__head">
      <x-eyebrow>Technology stack</x-eyebrow>
      <h2 id="awards-title" class="awards__title">Core tools in <em>production.</em></h2>
    </div>

    <ul class="awards__list">
      @foreach($awards as $row)
        <li class="award" data-work="{{ $row['work'] }}">
          <span class="award__year">{{ $row['layer'] }}</span>
          <b>{{ $row['tech'] }}</b>
          <span>{{ $row['scope'] }}</span>
          <span class="award__work">{{ $row['work'] }}</span>
        </li>
      @endforeach
    </ul>

    <div class="awards__float" aria-hidden="true">
      @foreach($projects as $project)
        <span data-work="{{ $project['title'] }}">
          <img
            src="{{ asset('assets/images/'.$project['image']) }}"
            alt=""
            width="1600"
            height="1200"
            loading="lazy"
            decoding="async"
            draggable="false"
          />
        </span>
      @endforeach
    </div>
  </section>

  <x-marquee :items="$clients" size="small" tone="bone" />
@endsection

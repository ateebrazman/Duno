@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  <x-page-head
    eyebrow="Industry Solutions · Kashmir"
    lead="Domain-focused websites, management software, and e-commerce platforms shaped around regional businesses in Srinagar and Kashmir Valley."
  >
    <x-slot:title>Built for key <br /><em>Kashmir</em> industries.</x-slot:title>
    <x-slot:extra>
      <x-seo.breadcrumbs :items="$seo['breadcrumbs']" />
    </x-slot:extra>
  </x-page-head>

  <section class="wrap seosec" aria-label="Industry solutions">
    <div class="latest__grid">
      @foreach($solutions as $solution)
        <a class="post-card" href="{{ route('solutions.show', $solution['slug']) }}" data-cursor="Explore">
          <div class="post-card__pic">
            <img
              src="{{ asset('assets/images/'.$solution['image']) }}"
              alt="{{ $solution['alt'] }}"
              width="1600"
              height="1200"
              loading="lazy"
              decoding="async"
              draggable="false"
            />
          </div>
          <div class="post-card__meta">
            <span class="chip">{{ ucfirst($solution['slug']) }}</span>
          </div>
          <h3>{{ $solution['title'] }}</h3>
          <p>{{ $solution['short'] }}</p>
          <span class="post-card__more">
            Explore solution <x-icon name="arrow" :size="15" />
          </span>
        </a>
      @endforeach
    </div>
  </section>
@endsection

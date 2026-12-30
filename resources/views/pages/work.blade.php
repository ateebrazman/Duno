@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  @php
    $colA = [];
    $colB = [];
    foreach ($projects as $idx => $proj) {
        if ($idx % 2 === 0) {
            $colA[] = $proj;
        } else {
            $colB[] = $proj;
        }
    }

    $workPayload = array_map(fn (array $p, int $idx): array => [
        'slug' => $p['slug'],
        'title' => $p['title'],
        'kind' => $p['kind'],
        'category' => $p['category'],
        'year' => $p['year'],
        'index' => $idx,
        'imageUrl' => asset('assets/images/'.$p['image']),
        'alt' => $p['alt'] ?? ($p['title'].', '.$p['kind']),
        'url' => route('work.show', $p['slug']),
    ], $allProjects, array_keys($allProjects));
  @endphp

  <x-page-head
    eyebrow="Selected work · {{ count($allProjects) }} platforms"
    lead="Custom web applications, hotel PMS consoles, lead CRMs, D2C e-commerce storefronts, and PWAs engineered in Srinagar around real business workflows."
  >
    <x-slot:title>Systems built <br /><em>for business.</em></x-slot:title>
    <x-slot:extra>
      <div class="chips" role="group" aria-label="Filter by discipline" data-work-filters>
        @foreach($categories as $category)
          <button
            type="button"
            class="chipbtn{{ $activeCategory === $category['id'] ? ' is-on' : '' }}"
            aria-pressed="{{ $activeCategory === $category['id'] ? 'true' : 'false' }}"
            data-cat="{{ $category['id'] }}"
          >
            {{ $category['label'] }}<sup>{{ $counts[$category['id']] }}</sup>
          </button>
        @endforeach
      </div>
    </x-slot:extra>
  </x-page-head>

  <section class="wgrid wrap" aria-label="Projects" aria-live="polite" data-active-cat="{{ $activeCategory }}">
    <div class="wgrid__col wgrid__col--a">
      @foreach($colA as $loopIdx => $project)
        @php $globalIdx = array_search($project['slug'], array_column($allProjects, 'slug'), true); @endphp
        <x-project-card :project="$project" :index="$globalIdx" :eager="$loopIdx === 0" />
      @endforeach
    </div>
    <div class="wgrid__col wgrid__col--b">
      @foreach($colB as $loopIdx => $project)
        @php $globalIdx = array_search($project['slug'], array_column($allProjects, 'slug'), true); @endphp
        <x-project-card :project="$project" :index="$globalIdx" :tall="true" :eager="$loopIdx === 0" />
      @endforeach
    </div>
  </section>

  <script type="application/json" id="duno-work-data">@json($workPayload)</script>
@endsection

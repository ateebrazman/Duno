@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  <x-page-head :eyebrow="$member['role'].' · '.$member['location']" :lead="$member['extended_bio']">
    <x-slot:title>{{ $member['name'] }}</x-slot:title>
    <x-slot:extra>
      <x-seo.breadcrumbs :items="$seo['breadcrumbs']" />
    </x-slot:extra>
  </x-page-head>

  <section class="wrap case__pair" style="padding-bottom:clamp(60px,8vw,110px);">
    <div class="member__pic" style="max-width:460px;">
      <img
        src="{{ asset('assets/images/'.$member['image']) }}"
        alt="{{ $member['name'] }}, {{ $member['role'] }} at Duno in Srinagar, Kashmir"
        width="800"
        height="1000"
        loading="eager"
        fetchpriority="high"
        decoding="async"
        draggable="false"
      />
    </div>
    <div class="case__quote" data-tone="dark">
      <p>“{{ $member['bio'] }}”</p>
      <div class="member__skills" style="margin-top:0;">
        @foreach($member['skills'] as $skill)
          <span>{{ $skill }}</span>
        @endforeach
      </div>
      <div class="case__cta-row">
        @if(!empty($member['github']))
          <x-button :href="$member['github']" variant="light" icon="arrow-ur" target="_blank" rel="noreferrer">
            GitHub Profile
          </x-button>
        @endif
        <x-button :href="route('contact')" variant="ghost" icon="arrow-ur">Work with Duno</x-button>
      </div>
    </div>
  </section>

  @if(count($memberProjects) > 0)
    <section class="wrap seosec" aria-labelledby="member-projects-title">
      <div class="seosec__head">
        <x-eyebrow>Selected builds</x-eyebrow>
        <h2 id="member-projects-title" class="latest__title">Projects by <em>{{ explode(' ', $member['name'])[0] }}.</em></h2>
      </div>
      <div class="latest__grid">
        @foreach($memberProjects as $index => $project)
          <x-project-card :project="$project" :index="$index" />
        @endforeach
      </div>
    </section>
  @endif
@endsection

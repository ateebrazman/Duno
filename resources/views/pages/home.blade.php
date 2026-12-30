@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  @include('sections.home.hero')
  @include('sections.home.intro')
  <x-marquee :items="$marqueeCrafts" />
  @include('sections.home.services-deal')
  @include('sections.home.selected-work')
  @include('sections.home.process')
  @include('sections.home.voice')
  @include('sections.home.latest-journal')
  @include('sections.home.faq-solutions')
@endsection

@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  <x-page-head :eyebrow="$eyebrow" :lead="$lead">
    <x-slot:title>{!! $heading !!}</x-slot:title>
    <x-slot:extra>
      <x-seo.breadcrumbs :items="$seo['breadcrumbs']" />
    </x-slot:extra>
  </x-page-head>

  <section class="article__body wrap" style="padding-bottom:clamp(80px,9vw,140px);">
    @foreach($sections as $section)
      <h2 style="font-size:clamp(24px,2.2vw,36px);margin-top:16px;">{{ $section['title'] }}</h2>
      <p>{{ $section['body'] }}</p>
    @endforeach
  </section>
@endsection

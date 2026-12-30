@php
    $notFoundSeo = app(\App\Services\SeoService::class)->build([
        'path' => '/'.ltrim(request()->path(), '/'),
        'title' => 'Page not found — '.$studio['name'],
        'description' => 'The requested URL does not exist on Duno.',
        'noindex' => true,
    ]);
@endphp
@extends('layouts.app', [
    'pageKey' => 'notfound',
    'seo' => $notFoundSeo,
])

@section('content')
  <section class="lost wrap" aria-labelledby="lost-title">
    <span class="lost__spark" aria-hidden="true">
      <x-icon name="spark" :size="90" />
    </span>
    <h1 id="lost-title">
      <span class="lost__num">404</span>
      <span class="sr-only">Page not found</span>
    </h1>
    <p>That route does not exist in our build.</p>
    <x-button :href="route('home')">Back to home</x-button>
  </section>
@endsection

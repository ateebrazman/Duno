@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  @php
    $firstPost = $posts[0] ?? null;
    $restPosts = array_slice($posts, 1);

    $journalPayload = array_map(fn (array $p): array => [
        'slug' => $p['slug'],
        'title' => $p['title'],
        'tag' => $p['tag'],
        'formatted_date' => $p['formatted_date'],
        'read' => $p['read'],
        'excerpt' => $p['excerpt'],
        'imageUrl' => asset('assets/images/'.$p['image']),
        'alt' => $p['alt'] ?? $p['title'],
        'url' => route('journal.show', $p['slug']),
    ], $allPosts);
  @endphp

  <x-page-head
    eyebrow="Insights · Srinagar, Kashmir"
    lead="Technical notes, website pricing clarity, Laravel architecture, and e-commerce performance guides authored by Duno engineers."
  >
    <x-slot:title>Notes from <br /><em>the build.</em></x-slot:title>
    <x-slot:extra>
      <div class="chips" role="group" aria-label="Filter by topic" data-journal-filters>
        @foreach($tags as $tag)
          <button
            type="button"
            class="chipbtn{{ $activeTag === $tag ? ' is-on' : '' }}"
            aria-pressed="{{ $activeTag === $tag ? 'true' : 'false' }}"
            data-tag="{{ $tag }}"
          >{{ $tag }}</button>
        @endforeach
      </div>
    </x-slot:extra>
  </x-page-head>

  <section class="jgrid wrap" aria-label="Articles" data-active-tag="{{ $activeTag }}">
    @if($firstPost)
      <x-post-card :post="$firstPost" :big="true" />
    @endif
    <div class="jgrid__rest">
      @foreach($restPosts as $post)
        <x-post-card :post="$post" />
      @endforeach
    </div>
  </section>

  <section class="news" data-tone="dark" aria-labelledby="news-title">
    <div class="wrap news__in">
      <div>
        <x-eyebrow :light="true">Engineering dispatches</x-eyebrow>
        <h2 id="news-title" class="news__title">
          Occasional dispatches. <em>Zero noise.</em>
        </h2>
      </div>

      @if(session('newsletter_done'))
        <p class="news__done" role="status">
          Subscribed. We will send updates when new architecture notes publish.
        </p>
      @else
        <form
          class="news__form"
          method="post"
          action="{{ route('newsletter.store') }}"
          data-newsletter-form
          novalidate
        >
          @csrf
          <label for="news-email" class="sr-only">Email address</label>
          <input
            id="news-email"
            name="email"
            type="email"
            autocomplete="email"
            placeholder="you@company.com"
            value="{{ old('email') }}"
            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
            @if($errors->has('email')) aria-describedby="news-err" @endif
          />
          <x-button type="submit" variant="light">Subscribe</x-button>
          @error('email')
            <p id="news-err" class="field__err" role="alert">{{ $message }}</p>
          @enderror
        </form>
      @endif
    </div>
  </section>

  <script type="application/json" id="duno-journal-data">@json($journalPayload)</script>
@endsection

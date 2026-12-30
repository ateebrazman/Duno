@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
])

@section('content')
  <article class="article" data-article-slug="{{ $post['slug'] }}">
    <span class="article__progress" aria-hidden="true"></span>

    <header class="article__head wrap">
      <x-seo.breadcrumbs :items="$seo['breadcrumbs']" />
      <a class="article__back" href="{{ route('journal') }}">
        <x-icon name="left" :size="15" /> All Insights
      </a>
      <div class="article__meta">
        <span class="chip">{{ $post['tag'] }}</span>
        <time datetime="{{ $post['date'] }}">{{ $post['formatted_date'] }}</time>
        @if(!empty($post['updated_at']) && $post['updated_at'] !== $post['date'])
          <span>Updated <time datetime="{{ $post['updated_at'] }}">{{ date('d M Y', strtotime($post['updated_at'])) }}</time></span>
        @endif
        <span>{{ $post['read'] }} min read</span>
        @if($author)
          <span>By <a href="{{ route('team.show', $author['slug']) }}">{{ $author['name'] }}</a></span>
        @endif
      </div>
      <h1 class="article__title">{{ $post['title'] }}</h1>
    </header>

    <x-reveal-image
      :src="$post['image']"
      :alt="$post['alt'] ?? $post['title']"
      :w="1600"
      :h="1200"
      class="article__cover wrap"
      :eager="true"
    />

    <div class="article__body wrap">
      <p class="article__lede">{{ $post['excerpt'] }}</p>
      @foreach($post['body'] as $paragraph)
        <p>{{ $paragraph }}</p>
      @endforeach

      @if($relatedService)
        <div class="article__cta-box">
          <strong>Related Service: {{ $relatedService['nav_label'] }} in Kashmir</strong>
          <p>{{ $relatedService['lead'] }}</p>
          <div class="article__cta-actions">
            <x-button :href="route('services.show', $relatedService['slug'])" variant="ghost" icon="arrow">
              Explore {{ $relatedService['nav_label'] }}
            </x-button>
            <x-button :href="route('contact', ['service' => $relatedService['slug']])" icon="arrow-ur">
              Discuss your project
            </x-button>
          </div>
        </div>
      @endif

      <div class="article__share">
        <span>Share this guide</span>
        <button type="button" class="chipbtn" data-copy-link>Copy link</button>
        <a
          class="chipbtn"
          href="mailto:?subject={{ rawurlencode($post['title']) }}&body={{ rawurlencode(url()->current()) }}"
        >Email</a>
      </div>
    </div>

    <section class="article__more wrap" aria-label="More insights">
      <h2>Keep reading</h2>
      <div class="article__more-grid">
        @foreach($morePosts as $morePost)
          <x-post-card :post="$morePost" />
        @endforeach
      </div>
    </section>
  </article>
@endsection

@extends('layouts.admin', ['title' => 'Insights CMS — Duno Console', 'pageKey' => 'posts'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>Engineering Guides &amp; Articles</x-eyebrow>
      <h1 class="adm-head__title">Insights <em>CMS.</em></h1>
      <p class="adm-head__sub">Publish engineering essays, pricing guides, and case architecture notes directly onto Insights and XML Sitemaps.</p>
    </div>
    <x-button :href="route('admin.posts.create')" variant="solid" icon="arrow-ur">Write insight</x-button>
  </header>

  <div class="adm-bar">
    <div class="chips" role="navigation" aria-label="Filter insights by tag">
      @foreach($tags as $tag)
        <a class="chipbtn{{ $activeTag === $tag ? ' is-on' : '' }}" href="{{ route('admin.posts.index', ['tag' => $tag]) }}">{{ $tag }}</a>
      @endforeach
    </div>
  </div>

  <div class="adm-rows">
    @foreach($posts as $post)
      <article class="adm-row">
        <div class="adm-thumb">
          <img src="{{ asset('assets/images/'.$post->image) }}" alt="{{ $post->title }}" />
        </div>
        <div>
          <div class="adm-row__title">
            <span>{{ $post->title }}</span>
            <span class="adm-tag adm-tag--blue">{{ $post->tag }}</span>
            <span class="adm-tag {{ $post->is_published ? 'adm-tag--live' : 'adm-tag--muted' }}">
              {{ $post->is_published ? 'Published' : 'Draft' }}
            </span>
          </div>
          <p class="adm-row__sub">{{ $post->author_name }} · {{ $post->date }} · {{ $post->read }} min read · /journal/{{ $post->slug }}</p>
        </div>
        <div class="adm-actions">
          @if($post->is_published)
            <a class="adm-btn-sm" href="{{ route('journal.show', $post->slug) }}" target="_blank" rel="noreferrer">Read</a>
          @endif
          <a class="adm-btn-sm adm-btn-sm--cobalt" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
          <form
            method="post"
            action="{{ route('admin.posts.destroy', $post, false) }}"
            data-confirm="Remove article &ldquo;{{ $post->title }}&rdquo;?"
            data-confirm-title="Delete Insight"
          >
            @csrf
            @method('DELETE')
            <button type="submit" class="adm-btn-sm adm-btn-sm--danger">Delete</button>
          </form>
        </div>
      </article>
    @endforeach
  </div>
@endsection

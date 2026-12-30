@extends('layouts.admin', ['title' => ($post->exists ? "Edit {$post->title}" : 'Write Insight').' — Duno Console', 'pageKey' => 'posts'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>{{ $post->exists ? 'Editing Article' : 'New Engineering Guide' }}</x-eyebrow>
      <h1 class="adm-head__title">{{ $post->exists ? 'Edit Insight.' : 'Write ' }}@if(!$post->exists)<em>Insight.</em>@endif</h1>
    </div>
    <x-button :href="route('admin.posts.index')" variant="ghost" icon="left">All insights</x-button>
  </header>

  <form
    method="post"
    action="{{ $post->exists ? route('admin.posts.update', $post, false) : route('admin.posts.store', [], false) }}"
    enctype="multipart/form-data"
    class="adm-form-grid"
  >
    @csrf
    @if($post->exists)
      @method('PUT')
    @endif

    <div class="adm-panel adm-stack">
      <div class="field">
        <label for="j-title">Article Headline <i aria-hidden="true">*</i></label>
        <input
          id="j-title"
          name="title"
          required
          value="{{ old('title', $post->title) }}"
          @if(!$post->exists) data-slug-source="#j-slug" @endif
        />
        @error('title')<p class="field__err">{{ $message }}</p>@enderror
      </div>

      <div class="field-row">
        <div class="field">
          <label for="j-slug">URL Slug</label>
          <input id="j-slug" name="slug" value="{{ old('slug', $post->slug) }}" @if($post->exists) data-slug-locked="1" @endif />
          @error('slug')<p class="field__err">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label for="j-tag">Category Tag <i aria-hidden="true">*</i></label>
          <input id="j-tag" name="tag" required value="{{ old('tag', $post->tag) }}" placeholder="Architecture, E-Commerce, Business Guide" />
        </div>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="j-author">Author <i aria-hidden="true">*</i></label>
          <select id="j-author" name="author_slug">
            @foreach($teamMembers as $member)
              <option value="{{ $member['slug'] }}" @selected(old('author_slug', $post->author_slug) === $member['slug'])>
                {{ $member['name'] }} ({{ $member['role'] }})
              </option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="j-service">Related Service CTA</label>
          <select id="j-service" name="related_service">
            @foreach($serviceSlugs as $sSlug => $sLabel)
              <option value="{{ $sSlug }}" @selected(old('related_service', $post->related_service) === $sSlug)>{{ $sLabel }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="j-date">Publish Date <i aria-hidden="true">*</i></label>
          <input id="j-date" name="date" type="date" required value="{{ old('date', $post->date) }}" />
        </div>
        <div class="field">
          <label for="j-read">Estimated Read Time (minutes) <i aria-hidden="true">*</i></label>
          <input id="j-read" name="read" type="number" min="1" max="45" required value="{{ old('read', $post->read) }}" />
        </div>
      </div>

      <div class="field">
        <label for="j-excerpt">Excerpt Summary <i aria-hidden="true">*</i></label>
        <textarea id="j-excerpt" name="excerpt" rows="3" required>{{ old('excerpt', $post->excerpt) }}</textarea>
        @error('excerpt')<p class="field__err">{{ $message }}</p>@enderror
      </div>

      <div class="field">
        <label for="j-body">Article Body Paragraphs (separate paragraphs with a blank line) <i aria-hidden="true">*</i></label>
        <textarea id="j-body" name="body_text" rows="11" required>{{ old('body_text', implode("\n\n", $post->body ?? [])) }}</textarea>
        @error('body_text')<p class="field__err">{{ $message }}</p>@enderror
      </div>
    </div>

    <aside class="adm-stack">
      <section class="adm-panel adm-stack">
        <label class="adm-check">
          <span>
            <b>Publish article</b>
            <small>Visible on Insights &amp; Google Sitemap</small>
          </span>
          <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published)) />
        </label>

        <div class="field">
          <label for="j-sort">Sort Order</label>
          <input id="j-sort" name="sort_order" type="number" min="0" value="{{ old('sort_order', $post->sort_order) }}" />
        </div>

        <x-button type="submit" variant="solid" icon="arrow-ur">
          {{ $post->exists ? 'Save article' : 'Publish article' }}
        </x-button>
      </section>

      <section class="adm-panel">
        <x-admin-image-picker
          label="Article Feature Image"
          fileName="image_file"
          selectName="image_select"
          altName="alt"
          :current="$post->image"
          :altValue="$post->alt ?? ''"
          :images="$images"
        />
      </section>
    </aside>
  </form>
@endsection

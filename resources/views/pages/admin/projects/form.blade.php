@extends('layouts.admin', ['title' => ($project->exists ? "Edit {$project->title}" : 'New Project').' — Duno Console', 'pageKey' => 'projects'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>{{ $project->exists ? 'Editing Project' : 'Create Project' }}</x-eyebrow>
      <h1 class="adm-head__title">{{ $project->exists ? $project->title : 'New ' }} @if(!$project->exists)<em>Case Study.</em>@endif</h1>
      <p class="adm-head__sub">Case study updates publish directly onto Home, Work, and Search Schema.</p>
    </div>
    <x-button :href="route('admin.projects.index')" variant="ghost" icon="left">All projects</x-button>
  </header>

  <form
    method="post"
    action="{{ $project->exists ? route('admin.projects.update', $project, false) : route('admin.projects.store', [], false) }}"
    enctype="multipart/form-data"
    class="adm-form-grid"
  >
    @csrf
    @if($project->exists)
      @method('PUT')
    @endif

    <div class="adm-stack">
      <section class="adm-panel adm-stack">
        <div class="field-row">
          <div class="field">
            <label for="p-title">Project Title <i aria-hidden="true">*</i></label>
            <input
              id="p-title"
              name="title"
              required
              value="{{ old('title', $project->title) }}"
              @if(!$project->exists) data-slug-source="#p-slug" @endif
            />
            @error('title')<p class="field__err">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="p-slug">URL Slug</label>
            <input id="p-slug" name="slug" value="{{ old('slug', $project->slug) }}" @if($project->exists) data-slug-locked="1" @endif placeholder="auto-generated-from-title" />
            @error('slug')<p class="field__err">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="field-row">
          <div class="field">
            <label for="p-client">Client / Brand <i aria-hidden="true">*</i></label>
            <input id="p-client" name="client" required value="{{ old('client', $project->client) }}" />
            @error('client')<p class="field__err">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="p-industry">Industry <i aria-hidden="true">*</i></label>
            <input id="p-industry" name="industry" required value="{{ old('industry', $project->industry) }}" placeholder="e.g. Hospitality & Property Operations" />
            @error('industry')<p class="field__err">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="field-row">
          <div class="field">
            <label for="p-kind">Short Kind Label <i aria-hidden="true">*</i></label>
            <input id="p-kind" name="kind" required value="{{ old('kind', $project->kind) }}" placeholder="e.g. Hotel Management PMS" />
            @error('kind')<p class="field__err">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="p-category">Filter Category <i aria-hidden="true">*</i></label>
            <select id="p-category" name="category">
              @foreach(['software' => 'Software & SaaS', 'websites' => 'Websites', 'ecommerce' => 'E-Commerce', 'media' => 'Media & PWA'] as $val => $lbl)
                <option value="{{ $val }}" @selected(old('category', $project->category) === $val)>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="field-row">
          <div class="field">
            <label for="p-year">Launch Year <i aria-hidden="true">*</i></label>
            <input id="p-year" name="year" type="number" min="2020" max="2035" required value="{{ old('year', $project->year) }}" />
          </div>

          <div class="field">
            <label for="p-live-url">Live Project URL</label>
            <input id="p-live-url" name="live_url" type="url" value="{{ old('live_url', $project->live_url) }}" placeholder="https://..." />
            @error('live_url')<p class="field__err">{{ $message }}</p>@enderror
          </div>
        </div>
      </section>

      <section class="adm-panel adm-stack">
        <div class="field">
          <label for="p-intro">Case Study Intro <i aria-hidden="true">*</i></label>
          <textarea id="p-intro" name="intro" rows="3" required>{{ old('intro', $project->intro) }}</textarea>
          @error('intro')<p class="field__err">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label for="p-challenge">Business Challenge <i aria-hidden="true">*</i></label>
          <textarea id="p-challenge" name="challenge" rows="4" required>{{ old('challenge', $project->challenge) }}</textarea>
          @error('challenge')<p class="field__err">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label for="p-approach">Implemented Solution <i aria-hidden="true">*</i></label>
          <textarea id="p-approach" name="approach" rows="4" required>{{ old('approach', $project->approach) }}</textarea>
          @error('approach')<p class="field__err">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label for="p-features">Core Features (one per line)</label>
          <textarea id="p-features" name="features_text" rows="5">{{ old('features_text', implode("\n", $project->features ?? [])) }}</textarea>
        </div>

        <div class="field-row">
          <div class="field">
            <label for="p-stack">Technology Stack (comma-separated)</label>
            <input id="p-stack" name="stack_text" value="{{ old('stack_text', implode(', ', $project->stack ?? [])) }}" placeholder="Laravel 13, PHP, MySQL, Redis, JS" />
          </div>

          <div class="field">
            <label for="p-role">Studio Role (comma-separated)</label>
            <input id="p-role" name="role_text" value="{{ old('role_text', implode(', ', $project->role ?? [])) }}" placeholder="System Architecture, Backend, Frontend UI" />
          </div>
        </div>

        <fieldset class="field">
          <legend>Related Service Pages</legend>
          <div class="chips" style="margin-top: 6px;">
            @php $relSelected = (array) old('related_services', $project->related_services ?? []); @endphp
            @foreach($serviceSlugs as $sSlug => $sLabel)
              <label class="adm-check" style="padding: 9px 14px; border-radius: 999px;">
                <span style="font-size: 13px; font-weight: 600;">{{ $sLabel }}</span>
                <input type="checkbox" name="related_services[]" value="{{ $sSlug }}" @checked(in_array($sSlug, $relSelected, true)) />
              </label>
            @endforeach
          </div>
        </fieldset>

        <div class="field">
          <label for="p-highlight">Architecture Highlight Quote</label>
          <textarea id="p-highlight" name="highlight_text" rows="2">{{ old('highlight_text', $project->highlight['text'] ?? '') }}</textarea>
        </div>

        <div class="field-row">
          @php $res = $project->results ?? []; @endphp
          <div class="field">
            <label for="r1v">Outcome 1 Badge</label>
            <input id="r1v" name="result_1_val" value="{{ old('result_1_val', $res[0]['value'] ?? '') }}" placeholder="e.g. Laravel 13" />
          </div>
          <div class="field">
            <label for="r1l">Outcome 1 Summary</label>
            <input id="r1l" name="result_1_lbl" value="{{ old('result_1_lbl', $res[0]['label'] ?? '') }}" placeholder="Short factual summary" />
          </div>
        </div>
        <div class="field-row">
          <div class="field">
            <label for="r2v">Outcome 2 Badge</label>
            <input id="r2v" name="result_2_val" value="{{ old('result_2_val', $res[1]['value'] ?? '') }}" />
          </div>
          <div class="field">
            <label for="r2l">Outcome 2 Summary</label>
            <input id="r2l" name="result_2_lbl" value="{{ old('result_2_lbl', $res[1]['label'] ?? '') }}" />
          </div>
        </div>
      </section>
    </div>

    <aside class="adm-stack">
      <section class="adm-panel adm-stack">
        <label class="adm-check">
          <span>
            <b>Publish on live site</b>
            <small>Include in Work, Home showcase, and sitemap</small>
          </span>
          <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published)) />
        </label>

        <label class="adm-check">
          <span>
            <b>Feature on homepage marquee</b>
            <small>Prioritize ordering inside Home showcase</small>
          </span>
          <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) />
        </label>

        <div class="field">
          <label for="p-sort">Display Order</label>
          <input id="p-sort" name="sort_order" type="number" min="0" value="{{ old('sort_order', $project->sort_order) }}" />
        </div>

        <x-button type="submit" variant="solid" icon="arrow-ur">
          {{ $project->exists ? 'Save project changes' : 'Create project' }}
        </x-button>
      </section>

      <section class="adm-panel">
        <x-admin-image-picker
          label="Primary Cover Image"
          fileName="image_file"
          selectName="image_select"
          altName="alt"
          :current="$project->image"
          :altValue="$project->alt ?? ''"
          :images="$images"
        />
      </section>

      <section class="adm-panel">
        <x-admin-image-picker
          label="Secondary Showcase Image"
          fileName="extra_file"
          selectName="extra_select"
          altName="extra_alt"
          :current="$project->extra ?: $project->image"
          :altValue="$project->extra_alt ?? ''"
          :images="$images"
        />
      </section>
    </aside>
  </form>
@endsection

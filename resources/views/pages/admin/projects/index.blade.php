@extends('layouts.admin', ['title' => 'Projects CMS — Duno Console', 'pageKey' => 'projects'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>Portfolio &amp; Case Studies</x-eyebrow>
      <h1 class="adm-head__title">Projects <em>CMS.</em></h1>
      <p class="adm-head__sub">Create, reorder, edit, or unpublish projects displayed across Home, Work, Sitemap, and case-study pages.</p>
    </div>
    <x-button :href="route('admin.projects.create')" variant="solid" icon="arrow-ur">Add project</x-button>
  </header>

  <div class="adm-bar">
    <div class="chips" role="navigation" aria-label="Filter projects by category">
      @foreach(['all' => 'All work', 'websites' => 'Websites', 'software' => 'Software & SaaS', 'ecommerce' => 'E-Commerce', 'media' => 'Media & PWA'] as $catKey => $catLabel)
        <a
          class="chipbtn{{ $activeCategory === $catKey ? ' is-on' : '' }}"
          href="{{ route('admin.projects.index', array_filter(['category' => $catKey, 'q' => $search])) }}"
        >{{ $catLabel }}</a>
      @endforeach
    </div>

    <form class="adm-search" method="get" action="{{ route('admin.projects.index') }}">
      <input type="hidden" name="category" value="{{ $activeCategory }}" />
      <input type="search" name="q" value="{{ $search }}" placeholder="Search title, client, industry..." aria-label="Search projects" />
      <button type="submit" class="adm-btn-sm">Filter</button>
    </form>
  </div>

  @if($projects->isEmpty())
    <div class="adm-panel">
      <p class="adm-row__sub">No projects match this filter. <a href="{{ route('admin.projects.create') }}" style="color: var(--cobalt-deep); font-weight: 600;">Create a project →</a></p>
    </div>
  @else
    <div class="adm-rows">
      @foreach($projects as $project)
        <article class="adm-row">
          <div class="adm-thumb">
            <img src="{{ asset('assets/images/'.$project->image) }}" alt="{{ $project->title }}" />
          </div>
          <div>
            <div class="adm-row__title">
              <span>{{ $project->title }}</span>
              @if($project->is_featured)
                <span class="adm-tag adm-tag--blue">Featured</span>
              @endif
              <span class="adm-tag {{ $project->is_published ? 'adm-tag--live' : 'adm-tag--muted' }}">
                {{ $project->is_published ? 'Published' : 'Draft' }}
              </span>
            </div>
            <p class="adm-row__sub">{{ $project->client }} · {{ $project->kind }} · {{ $project->year }} · /work/{{ $project->slug }}</p>
            @if(!empty($project->stack))
              <div class="adm-pills">
                @foreach(array_slice($project->stack, 0, 5) as $tech)
                  <span class="adm-tag">{{ $tech }}</span>
                @endforeach
              </div>
            @endif
          </div>
          <div class="adm-actions">
            @if($project->is_published)
              <a class="adm-btn-sm" href="{{ route('work.show', $project->slug) }}" target="_blank" rel="noreferrer">View</a>
            @endif
            <a class="adm-btn-sm adm-btn-sm--cobalt" href="{{ route('admin.projects.edit', $project) }}">Edit</a>
            <form
              method="post"
              action="{{ route('admin.projects.destroy', $project, false) }}"
              data-confirm="Remove project &ldquo;{{ $project->title }}&rdquo; permanently from the showcase?"
              data-confirm-title="Delete Project"
            >
              @csrf
              @method('DELETE')
              <button type="submit" class="adm-btn-sm adm-btn-sm--danger">Delete</button>
            </form>
          </div>
        </article>
      @endforeach
    </div>
  @endif
@endsection

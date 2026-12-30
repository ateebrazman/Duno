@extends('layouts.admin', ['title' => 'Packages CMS — Duno Console', 'pageKey' => 'packages'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>Services Pricing Catalog</x-eyebrow>
      <h1 class="adm-head__title">Packages <em>CMS.</em></h1>
      <p class="adm-head__sub">Manage all Static Website, Dynamic Website, E-Commerce, and Web App &amp; SaaS tiers shown on Services.</p>
    </div>
    <x-button :href="route('admin.packages.create')" variant="solid" icon="arrow-ur">Add package tier</x-button>
  </header>

  <div class="adm-bar">
    <div class="chips" role="navigation" aria-label="Filter packages by category">
      <a class="chipbtn{{ $activeCat === 'all' ? ' is-on' : '' }}" href="{{ route('admin.packages.index', ['cat' => 'all']) }}">All Categories</a>
      @foreach($categories as $cKey => $cMeta)
        <a class="chipbtn{{ $activeCat === $cKey ? ' is-on' : '' }}" href="{{ route('admin.packages.index', ['cat' => $cKey]) }}">{{ $cMeta['label'] }}</a>
      @endforeach
    </div>
    <a class="adm-btn-sm" href="{{ route('services') }}#plans" target="_blank" rel="noreferrer">View on Services →</a>
  </div>

  <div class="adm-rows">
    @foreach($packages as $package)
      <article class="adm-row adm-row--compact">
        <div>
          <div class="adm-row__title">
            <span>{{ $package->name }}</span>
            <span class="adm-tag">{{ $package->category_label }}</span>
            <span class="adm-tag adm-tag--dark">{{ $package->price_std }}</span>
            @if($package->featured)
              <span class="adm-tag adm-tag--blue">Most Popular</span>
            @endif
            <span class="adm-tag {{ $package->is_published ? 'adm-tag--live' : 'adm-tag--muted' }}">
              {{ $package->is_published ? 'Published' : 'Hidden' }}
            </span>
          </div>
          <p class="adm-row__sub">{{ $package->tier }} · {{ $package->delivery }} · {{ $package->scope }} · Managed: {{ $package->period_mng }}</p>
        </div>
        <div class="adm-actions">
          <a class="adm-btn-sm adm-btn-sm--cobalt" href="{{ route('admin.packages.edit', $package) }}">Edit</a>
          <form
            method="post"
            action="{{ route('admin.packages.destroy', $package, false) }}"
            data-confirm="Remove &ldquo;{{ $package->name }}&rdquo; from {{ $package->category_label }}?"
            data-confirm-title="Delete Package Tier"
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

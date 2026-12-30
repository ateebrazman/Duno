@extends('layouts.admin', ['title' => 'Services CMS — Duno Console', 'pageKey' => 'services'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>Engineering Disciplines</x-eyebrow>
      <h1 class="adm-head__title">Services <em>CMS.</em></h1>
      <p class="adm-head__sub">Manage the core capability blocks displayed in Home Services and the Services showcase.</p>
    </div>
    <x-button :href="route('admin.services.create')" variant="solid" icon="arrow-ur">Add service</x-button>
  </header>

  <div class="adm-rows">
    @foreach($services as $service)
      <article class="adm-row">
        <div class="adm-thumb">
          <img src="{{ asset('assets/images/'.$service->image) }}" alt="{{ $service->title }}" />
        </div>
        <div>
          <div class="adm-row__title">
            <span class="adm-tag adm-tag--blue">{{ $service->no }}</span>
            <span>{{ $service->title }}</span>
            <span class="adm-tag {{ $service->is_published ? 'adm-tag--live' : 'adm-tag--muted' }}">
              {{ $service->is_published ? 'Active' : 'Hidden' }}
            </span>
          </div>
          <p class="adm-row__sub">{{ $service->short }}</p>
        </div>
        <div class="adm-actions">
          <a class="adm-btn-sm adm-btn-sm--cobalt" href="{{ route('admin.services.edit', $service) }}">Edit</a>
          <form
            method="post"
            action="{{ route('admin.services.destroy', $service, false) }}"
            data-confirm="Remove service &ldquo;{{ $service->title }}&rdquo;?"
            data-confirm-title="Delete Service"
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

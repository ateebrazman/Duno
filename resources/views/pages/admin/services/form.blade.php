@extends('layouts.admin', ['title' => ($service->exists ? "Edit {$service->title}" : 'New Service').' — Duno Console', 'pageKey' => 'services'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>{{ $service->exists ? 'Editing Capability' : 'New Service Practice' }}</x-eyebrow>
      <h1 class="adm-head__title">{{ $service->exists ? $service->title : 'New ' }}@if(!$service->exists)<em>Service.</em>@endif</h1>
    </div>
    <x-button :href="route('admin.services.index')" variant="ghost" icon="left">All services</x-button>
  </header>

  <form
    method="post"
    action="{{ $service->exists ? route('admin.services.update', $service, false) : route('admin.services.store', [], false) }}"
    enctype="multipart/form-data"
    class="adm-form-grid"
  >
    @csrf
    @if($service->exists)
      @method('PUT')
    @endif

    <div class="adm-panel adm-stack">
      <div class="field-row">
        <div class="field">
          <label for="s-no">Display Index <i aria-hidden="true">*</i></label>
          <input id="s-no" name="no" required value="{{ old('no', $service->no) }}" placeholder="01" />
        </div>
        <div class="field">
          <label for="s-title">Service Title <i aria-hidden="true">*</i></label>
          <input id="s-title" name="title" required value="{{ old('title', $service->title) }}" @if(!$service->exists) data-slug-source="#s-slug" @endif />
        </div>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="s-slug">Detail Route Slug</label>
          <input id="s-slug" name="slug" value="{{ old('slug', $service->slug) }}" @if($service->exists) data-slug-locked="1" @endif placeholder="website-development" />
        </div>
        <div class="field">
          <label for="s-key">Filter Key</label>
          <input id="s-key" name="service_key" value="{{ old('service_key', $service->service_key) }}" placeholder="websites" />
        </div>
      </div>

      <div class="field">
        <label for="s-short">Short Card Summary (Home) <i aria-hidden="true">*</i></label>
        <textarea id="s-short" name="short" rows="2" required>{{ old('short', $service->short) }}</textarea>
      </div>

      <div class="field">
        <label for="s-body">Full Practice Overview (Services Page) <i aria-hidden="true">*</i></label>
        <textarea id="s-body" name="body" rows="4" required>{{ old('body', $service->body) }}</textarea>
      </div>

      <div class="field">
        <label for="s-items">Capabilities Bullet List (one per line) <i aria-hidden="true">*</i></label>
        <textarea id="s-items" name="items_text" rows="6" required>{{ old('items_text', implode("\n", $service->items ?? [])) }}</textarea>
      </div>
    </div>

    <aside class="adm-stack">
      <section class="adm-panel adm-stack">
        <label class="adm-check">
          <span>
            <b>Active on website</b>
            <small>Render on Home and Services showcase</small>
          </span>
          <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published)) />
        </label>

        <div class="field">
          <label for="s-sort">Sort Order</label>
          <input id="s-sort" name="sort_order" type="number" min="0" value="{{ old('sort_order', $service->sort_order) }}" />
        </div>

        <x-button type="submit" variant="solid" icon="arrow-ur">
          {{ $service->exists ? 'Save service' : 'Create service' }}
        </x-button>
      </section>

      <section class="adm-panel">
        <x-admin-image-picker
          label="Service Visual"
          fileName="image_file"
          selectName="image_select"
          altName="alt"
          :current="$service->image"
          :altValue="$service->alt ?? ''"
          :images="$images"
        />
      </section>
    </aside>
  </form>
@endsection

@extends('layouts.admin', ['title' => ($package->exists ? "Edit {$package->name}" : 'New Package Tier').' — Duno Console', 'pageKey' => 'packages'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>{{ $package->exists ? 'Editing Package Tier' : 'Create Package Tier' }}</x-eyebrow>
      <h1 class="adm-head__title">{{ $package->exists ? $package->name : 'New ' }}@if(!$package->exists)<em>Package.</em>@endif</h1>
    </div>
    <x-button :href="route('admin.packages.index', ['cat' => $package->category_id])" variant="ghost" icon="left">Back to packages</x-button>
  </header>

  <form
    method="post"
    action="{{ $package->exists ? route('admin.packages.update', $package, false) : route('admin.packages.store', [], false) }}"
    class="adm-form-grid"
  >
    @csrf
    @if($package->exists)
      @method('PUT')
    @endif

    <div class="adm-panel adm-stack">
      <div class="field-row">
        <div class="field">
          <label for="pkg-cat">Category <i aria-hidden="true">*</i></label>
          <select id="pkg-cat" name="category_id">
            @foreach($categories as $cKey => $cMeta)
              <option value="{{ $cKey }}" @selected(old('category_id', $package->category_id) === $cKey)>{{ $cMeta['label'] }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="pkg-tier">Tier Eyebrow <i aria-hidden="true">*</i></label>
          <input id="pkg-tier" name="tier" required value="{{ old('tier', $package->tier) }}" placeholder="e.g. Tier 02 · Recommended" />
        </div>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="pkg-name">Package Title <i aria-hidden="true">*</i></label>
          <input id="pkg-name" name="name" required value="{{ old('name', $package->name) }}" @if(!$package->exists) data-slug-source="#pkg-slug" @endif />
          @error('name')<p class="field__err">{{ $message }}</p>@enderror
        </div>

        <div class="field">
          <label for="pkg-slug">Slug Identifier</label>
          <input id="pkg-slug" name="slug" value="{{ old('slug', $package->slug) }}" @if($package->exists) data-slug-locked="1" @endif />
        </div>
      </div>

      <div class="field">
        <label for="pkg-desc">Summary Description <i aria-hidden="true">*</i></label>
        <textarea id="pkg-desc" name="desc" rows="2" required>{{ old('desc', $package->desc) }}</textarea>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="pkg-price-std">One-Time Build Price <i aria-hidden="true">*</i></label>
          <input id="pkg-price-std" name="price_std" required value="{{ old('price_std', $package->price_std) }}" placeholder="₹29,999" />
        </div>
        <div class="field">
          <label for="pkg-period-std">One-Time Subtitle <i aria-hidden="true">*</i></label>
          <input id="pkg-period-std" name="period_std" required value="{{ old('period_std', $package->period_std) }}" placeholder="+ zero hidden fees" />
        </div>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="pkg-price-mng">Managed SLA Build Price <i aria-hidden="true">*</i></label>
          <input id="pkg-price-mng" name="price_mng" required value="{{ old('price_mng', $package->price_mng) }}" placeholder="₹29,999" />
        </div>
        <div class="field">
          <label for="pkg-period-mng">Managed Monthly Maintenance <i aria-hidden="true">*</i></label>
          <input id="pkg-period-mng" name="period_mng" required value="{{ old('period_mng', $package->period_mng) }}" placeholder="+ ₹1,499/mo maintenance" />
        </div>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="pkg-del">Delivery Timeline <i aria-hidden="true">*</i></label>
          <input id="pkg-del" name="delivery" required value="{{ old('delivery', $package->delivery) }}" placeholder="5–7 Days" />
        </div>
        <div class="field">
          <label for="pkg-scope">Scope Metric <i aria-hidden="true">*</i></label>
          <input id="pkg-scope" name="scope" required value="{{ old('scope', $package->scope) }}" placeholder="Up to 5 Custom Pages" />
        </div>
      </div>

      <div class="field-row">
        <div class="field">
          <label for="pkg-cta">Button CTA Label <i aria-hidden="true">*</i></label>
          <input id="pkg-cta" name="cta" required value="{{ old('cta', $package->cta) }}" placeholder="Choose Corporate Website" />
        </div>
        <div class="field">
          <label for="pkg-budget">Contact Budget Chip Match <i aria-hidden="true">*</i></label>
          <select id="pkg-budget" name="budget_match">
            @foreach($budgets as $b)
              <option value="{{ $b }}" @selected(old('budget_match', $package->budget_match) === $b)>{{ $b }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <fieldset class="field">
        <legend>Auto-Selected Services on Contact</legend>
        <div class="chips" style="margin-top: 6px;">
          @php $pkgNeeds = (array) old('needs', $package->needs ?? []); @endphp
          @foreach($needsOptions as $need)
            <label class="adm-check" style="padding: 9px 14px; border-radius: 999px;">
              <span style="font-size: 13px; font-weight: 600;">{{ $need }}</span>
              <input type="checkbox" name="needs[]" value="{{ $need }}" @checked(in_array($need, $pkgNeeds, true)) />
            </label>
          @endforeach
        </div>
      </fieldset>

      <div class="field">
        <label for="pkg-features">Included Features (one per line) <i aria-hidden="true">*</i></label>
        <textarea id="pkg-features" name="features_text" rows="5" required>{{ old('features_text', implode("\n", $package->features ?? [])) }}</textarea>
      </div>
    </div>

    <aside class="adm-panel adm-stack">
      <label class="adm-check">
        <span>
          <b>Publish tier on Services</b>
          <small>Show inside live category tabs</small>
        </span>
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $package->is_published)) />
      </label>

      <label class="adm-check">
        <span>
          <b>Highlight in Cobalt (Most Popular)</b>
          <small>Apply featured blue styling on grid card</small>
        </span>
        <input type="checkbox" name="featured" value="1" @checked(old('featured', $package->featured)) />
      </label>

      <div class="field">
        <label for="pkg-sort">Sort Order</label>
        <input id="pkg-sort" name="sort_order" type="number" min="0" value="{{ old('sort_order', $package->sort_order) }}" />
      </div>

      <x-button type="submit" variant="solid" icon="arrow-ur">
        {{ $package->exists ? 'Save package' : 'Create package' }}
      </x-button>
    </aside>
  </form>
@endsection

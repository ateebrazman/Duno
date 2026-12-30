@extends('layouts.app', [
    'pageKey' => $pageKey,
    'seo' => $seo,
    'showCta' => false,
])

@section('content')
  @php
    $studioTimeFull = now($studio['timeZone'])->format('H:i:s');
    $selectedNeeds = (array) old('needs', $preselectedNeeds ?? []);
    $selectedBudget = (string) old('budget', $preselectedBudget ?? '');
    $selectedTimeline = (string) old('timeline', '');
    $contactDone = session('contact_done');
  @endphp

  <div class="contact wrap">
    <div class="contact__left">
      <x-seo.breadcrumbs :items="$seo['breadcrumbs']" />
      <x-eyebrow>Start a Project · Srinagar, Kashmir</x-eyebrow>
      <h1 class="contact__title">Let’s build something <em>extraordinary.</em></h1>
      <p class="contact__lead">
        Discuss your business website, web application, e-commerce storefront, or custom software requirements with our engineers in Srinagar.
      </p>

      <dl class="contact__info">
        @if($studio['email'])
          <div>
            <dt>Email</dt>
            <dd><a href="mailto:{{ $studio['email'] }}" data-track-contact="email">{{ $studio['email'] }}</a></dd>
          </div>
        @endif
        @if($studio['phone'])
          <div>
            <dt>Phone</dt>
            <dd><a href="tel:{{ preg_replace('/\s+/', '', $studio['phone']) }}" data-track-contact="phone">{{ $studio['phone'] }}</a></dd>
          </div>
        @endif
        @if($studio['whatsapp'])
          <div>
            <dt>WhatsApp</dt>
            <dd><a href="{{ $studio['whatsapp'] }}" target="_blank" rel="noreferrer" data-track-contact="whatsapp">Direct WhatsApp chat</a></dd>
          </div>
        @endif
        <div>
          <dt>Primary Location</dt>
          <dd>
            <span>{{ $studio['city'] }}, {{ $studio['region'] }}, {{ $studio['country'] }}</span>
            <span>Serving Kashmir Valley &amp; remote clients</span>
          </dd>
        </div>
        <div>
          <dt>Response</dt>
          <dd><span>Direct engineering review · {{ $studio['responseWindow'] }}</span></dd>
        </div>
        <div>
          <dt>Local time</dt>
          <dd class="contact__time">
            <span class="ftr__live" aria-hidden="true"></span>
            {{ $studio['city'] }} · <span data-studio-hms data-tz="{{ $studio['timeZone'] }}">{{ $studioTimeFull }}</span> IST
          </dd>
        </div>
      </dl>

      <div class="contact__pic">
        <img
          src="{{ asset('assets/images/duno-srinagar-engineering-contact.webp') }}"
          alt="Duno software engineering studio contact preview in Srinagar, Kashmir"
          width="2400"
          height="1350"
          loading="eager"
          fetchpriority="high"
          decoding="async"
          draggable="false"
        />
      </div>
    </div>

    <div class="contact__right">
      @if($contactDone)
        <div class="contact__done" role="status">
          <span class="contact__tick">
            <x-icon name="check" :size="34" />
          </span>
          <h2>Thanks, {{ $contactDone['firstName'] }}.</h2>
          <p>Your project brief is saved. Our engineers will review your requirements and reply to {{ $contactDone['email'] }} with next steps.</p>
          <x-button :href="route('contact')" variant="ghost" icon="arrow">Send another brief</x-button>
        </div>
      @else
        <form
          class="contact__form"
          method="post"
          action="{{ route('contact.store', [], false) }}"
          novalidate
          aria-label="Project enquiry"
          data-contact-form
        >
          @csrf
          <div class="sr-only" aria-hidden="true">
            <label for="c-website">Leave empty</label>
            <input id="c-website" name="website_url" type="text" tabindex="-1" autocomplete="off" />
          </div>

          <div class="field-row">
            <div class="field">
              <label for="c-name">Full name <i aria-hidden="true">*</i></label>
              <input
                id="c-name"
                name="name"
                autocomplete="name"
                value="{{ old('name') }}"
                data-field="name"
                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                @if($errors->has('name')) aria-describedby="err-name" @endif
              />
              @error('name')
                <p id="err-name" class="field__err" role="alert">{{ $message }}</p>
              @enderror
            </div>

            <div class="field">
              <label for="c-company">Business name</label>
              <input
                id="c-company"
                name="company"
                autocomplete="organization"
                value="{{ old('company') }}"
              />
            </div>
          </div>

          <div class="field-row">
            <div class="field">
              <label for="c-email">Email address <i aria-hidden="true">*</i></label>
              <input
                id="c-email"
                name="email"
                type="email"
                autocomplete="email"
                value="{{ old('email') }}"
                data-field="email"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                @if($errors->has('email')) aria-describedby="err-email" @endif
              />
              @error('email')
                <p id="err-email" class="field__err" role="alert">{{ $message }}</p>
              @enderror
            </div>

            <div class="field">
              <label for="c-phone">Phone / WhatsApp</label>
              <input
                id="c-phone"
                name="phone"
                type="tel"
                autocomplete="tel"
                placeholder="+91 ..."
                value="{{ old('phone') }}"
              />
            </div>
          </div>

          <fieldset class="field">
            <legend>Required service <i aria-hidden="true">*</i></legend>
            <div
              class="chips"
              data-field="needs"
              data-needs-group
              tabindex="-1"
              aria-invalid="{{ $errors->has('needs') ? 'true' : 'false' }}"
              @if($errors->has('needs')) aria-describedby="err-needs" @endif
            >
              @foreach($needs as $need)
                @php $checked = in_array($need, $selectedNeeds, true); @endphp
                <button
                  type="button"
                  class="chipbtn{{ $checked ? ' is-on' : '' }}"
                  aria-pressed="{{ $checked ? 'true' : 'false' }}"
                  data-need-value="{{ $need }}"
                >{{ $need }}</button>
              @endforeach
            </div>
            @error('needs')
              <p id="err-needs" class="field__err" role="alert">{{ $message }}</p>
            @enderror
          </fieldset>

          <fieldset class="field">
            <legend>Estimated budget</legend>
            <div class="chips" role="radiogroup" aria-label="Estimated budget" data-budget-group>
              @foreach($budgets as $budget)
                @php $active = $selectedBudget === $budget; @endphp
                <button
                  type="button"
                  role="radio"
                  aria-checked="{{ $active ? 'true' : 'false' }}"
                  class="chipbtn{{ $active ? ' is-on' : '' }}"
                  data-budget-value="{{ $budget }}"
                >{{ $budget }}</button>
              @endforeach
            </div>
          </fieldset>

          <fieldset class="field">
            <legend>Expected timeline</legend>
            <div class="chips" role="radiogroup" aria-label="Expected timeline" data-timeline-group>
              @foreach($timelines as $timeline)
                @php $tlActive = $selectedTimeline === $timeline; @endphp
                <button
                  type="button"
                  role="radio"
                  aria-checked="{{ $tlActive ? 'true' : 'false' }}"
                  class="chipbtn{{ $tlActive ? ' is-on' : '' }}"
                  data-timeline-value="{{ $timeline }}"
                >{{ $timeline }}</button>
              @endforeach
            </div>
          </fieldset>

          <div class="field">
            <label for="c-msg">Project requirements <i aria-hidden="true">*</i></label>
            <textarea
              id="c-msg"
              name="message"
              rows="5"
              placeholder="Briefly describe what you are building, features, and goals (10+ characters)..."
              data-field="message"
              aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
              @if($errors->has('message')) aria-describedby="err-message" @endif
            >{{ old('message', $prefillMessage) }}</textarea>
            @error('message')
              <p id="err-message" class="field__err" role="alert">{{ $message }}</p>
            @enderror
          </div>

          <p id="c-form-alert" class="field__err contact__summary" role="alert" hidden></p>

          <div class="contact__submit">
            <x-button type="submit" icon="arrow-ur" cursor="Send">Send the brief</x-button>
            <span>Stored securely for review. Never shared externally.</span>
          </div>
        </form>
      @endif
    </div>
  </div>
@endsection

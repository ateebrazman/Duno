@extends('layouts.auth', ['title' => 'Studio Sign In — Duno'])

@section('content')
  <section class="auth-grid" aria-label="Studio Console Sign In">
    <div class="auth-panel" data-tone="dark">
      <div class="auth-panel__glow" aria-hidden="true"></div>
      <div>
        <x-eyebrow :light="true">Studio Console · Srinagar</x-eyebrow>
        <h1 class="auth-panel__title">Control what ships <em>next.</em></h1>
        <p class="auth-panel__copy">
          Publish case studies, manage package pricing tiers, write engineering insights, and triage client enquiries inside the Duno CMS.
        </p>
      </div>

      <div class="auth-spec">
        <div>
          <b>Portfolio &amp; Case Studies</b>
          <span>Full SQLite-backed CRUD with live image uploads</span>
        </div>
        <div>
          <b>Packages &amp; Pricing</b>
          <span>Static, Dynamic, E-Commerce &amp; SaaS tiers</span>
        </div>
        <div>
          <b>Insights &amp; Articles</b>
          <span>Draft or publish technical guides with SEO tags</span>
        </div>
        <div>
          <b>Client Brief Inbox</b>
          <span>Triage inbound enquiries &amp; newsletter leads</span>
        </div>
      </div>
    </div>

    <div class="auth-card">
      <div class="auth-card__head">
        <x-eyebrow>Administrator Access</x-eyebrow>
        <h2>Sign in to Studio</h2>
        <p>Authenticate with your studio admin credentials to manage Duno content.</p>
      </div>

      @if(session('status'))
        <div class="adm-toast" role="status" style="margin-bottom: 0;">
          <span class="adm-toast__msg">
            <span class="adm-toast__dot" aria-hidden="true"></span>
            {{ session('status') }}
          </span>
        </div>
      @endif

      <form class="auth-form" method="post" action="{{ route('login.store', [], false) }}">
        @csrf

        <div class="field">
          <label for="login-email">Email address <i aria-hidden="true">*</i></label>
          <input
            id="login-email"
            name="email"
            type="email"
            autocomplete="email"
            required
            autofocus
            value="{{ old('email') }}"
            placeholder="admin@duno.studio"
          />
          @error('email')
            <p class="field__err" role="alert">{{ $message }}</p>
          @enderror
        </div>

        <div class="field">
          <label for="login-password">Password <i aria-hidden="true">*</i></label>
          <input
            id="login-password"
            name="password"
            type="password"
            autocomplete="current-password"
            required
            placeholder="••••••••••••"
          />
          @error('password')
            <p class="field__err" role="alert">{{ $message }}</p>
          @enderror
        </div>

        <label class="adm-check">
          <span>
            <b>Keep session signed in</b>
            <small>Stay logged in on this workstation</small>
          </span>
          <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} />
        </label>

        <div>
          <x-button type="submit" variant="solid" icon="arrow-ur">Sign in to Studio</x-button>
        </div>
      </form>
    </div>
  </section>
@endsection

@extends('layouts.admin', ['title' => 'Studio Overview — Duno Console', 'pageKey' => 'dashboard'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>Overview · {{ now($studio['timeZone'])->format('d M Y') }}</x-eyebrow>
      <h1 class="adm-head__title">Studio <em>Console.</em></h1>
      <p class="adm-head__sub">
        Signed in as {{ auth()->user()->name }}. Manage portfolio case studies, INR pricing packages, engineering insights, services, and inbound project briefs.
      </p>
    </div>
    <div class="adm-actions">
      <x-button :href="route('admin.projects.create')" variant="solid" icon="arrow-ur">New project</x-button>
      <x-button :href="route('admin.posts.create')" variant="ghost" icon="arrow">Write insight</x-button>
    </div>
  </header>

  <section class="adm-stats" aria-label="Studio totals">
    <a class="adm-stat" href="{{ route('admin.projects.index') }}">
      <span class="adm-stat__label">Projects Published</span>
      <strong class="adm-stat__val">{{ $metrics['publishedProjects'] }}<span style="font-size: 0.45em; color: var(--muted);"> / {{ $metrics['projects'] }}</span></strong>
      <span class="adm-stat__meta"><span>Work &amp; Case Studies</span><span>Manage →</span></span>
    </a>

    <a class="adm-stat" href="{{ route('admin.packages.index') }}">
      <span class="adm-stat__label">Pricing Tiers</span>
      <strong class="adm-stat__val">{{ $metrics['packages'] }}</strong>
      <span class="adm-stat__meta"><span>4 categories active</span><span>Manage →</span></span>
    </a>

    <a class="adm-stat" href="{{ route('admin.posts.index') }}">
      <span class="adm-stat__label">Insights &amp; Services</span>
      <strong class="adm-stat__val">{{ $metrics['posts'] + $metrics['services'] }}</strong>
      <span class="adm-stat__meta"><span>{{ $metrics['posts'] }} articles · {{ $metrics['services'] }} services</span><span>Manage →</span></span>
    </a>

    <a class="adm-stat adm-stat--ink" href="{{ route('admin.enquiries.index') }}">
      <span class="adm-stat__label">Client Enquiries</span>
      <strong class="adm-stat__val">{{ $metrics['enquiriesNew'] }}<span style="font-size: 0.45em; color: var(--muted-d);"> new</span></strong>
      <span class="adm-stat__meta"><span>{{ $metrics['enquiriesTotal'] }} total · {{ $metrics['subscribers'] }} subscribers</span><span>Open Inbox →</span></span>
    </a>
  </section>

  <div class="adm-dash-grid">
    <section class="adm-panel" aria-labelledby="dash-enquiries">
      <div class="adm-panel__head">
        <h2 id="dash-enquiries">Recent Enquiries</h2>
        <a class="adm-panel__link" href="{{ route('admin.enquiries.index') }}">View all {{ $metrics['enquiriesTotal'] }} →</a>
      </div>

      @if($recentEnquiries->isEmpty())
        <p class="adm-row__sub">No enquiries submitted yet. Submissions from <code>/contact</code> appear here immediately.</p>
      @else
        <div class="adm-rows">
          @foreach($recentEnquiries as $enq)
            <div class="adm-row adm-row--compact">
              <div>
                <div class="adm-row__title">
                  <span>{{ $enq->name }}</span>
                  @if($enq->company)
                    <span class="adm-tag">{{ $enq->company }}</span>
                  @endif
                  <span class="adm-tag {{ $enq->status === 'new' ? 'adm-tag--blue' : 'adm-tag--muted' }}">{{ $enq->status }}</span>
                </div>
                <p class="adm-row__sub">{{ $enq->email }} @if($enq->budget) · {{ $enq->budget }} @endif · {{ $enq->created_at?->diffForHumans() }}</p>
              </div>
              <a class="adm-btn-sm" href="{{ route('admin.enquiries.index') }}">Inspect</a>
            </div>
          @endforeach
        </div>
      @endif
    </section>

    <section class="adm-panel" aria-labelledby="dash-projects">
      <div class="adm-panel__head">
        <h2 id="dash-projects">Active Showcase</h2>
        <a class="adm-panel__link" href="{{ route('admin.projects.index') }}">All projects →</a>
      </div>

      <div class="adm-rows">
        @foreach($recentProjects as $proj)
          <div class="adm-row">
            <div class="adm-thumb">
              <img src="{{ asset('assets/images/'.$proj->image) }}" alt="{{ $proj->title }}" />
            </div>
            <div>
              <div class="adm-row__title">
                <span>{{ $proj->title }}</span>
              </div>
              <p class="adm-row__sub">{{ $proj->kind }} · {{ $proj->year }}</p>
            </div>
            <a class="adm-btn-sm" href="{{ route('admin.projects.edit', $proj) }}">Edit</a>
          </div>
        @endforeach
      </div>
    </section>
  </div>
@endsection

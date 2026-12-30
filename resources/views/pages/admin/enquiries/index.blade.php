@extends('layouts.admin', ['title' => 'Enquiries & Leads — Duno Console', 'pageKey' => 'enquiries'])

@section('content')
  <header class="adm-head">
    <div>
      <x-eyebrow>Inbound Project Briefs</x-eyebrow>
      <h1 class="adm-head__title">Enquiries <em>Inbox.</em></h1>
      <p class="adm-head__sub">Review project briefs submitted from Contact and manage newsletter subscribers.</p>
    </div>
    <x-button :href="route('contact')" variant="ghost" icon="arrow-ur" target="_blank">Open Contact page</x-button>
  </header>

  <div class="adm-bar">
    <div class="chips" role="navigation" aria-label="Filter enquiries">
      @foreach(['all' => 'All', 'new' => 'New', 'reviewed' => 'Reviewed', 'archived' => 'Archived'] as $sKey => $sLabel)
        <a class="chipbtn{{ $activeStatus === $sKey ? ' is-on' : '' }}" href="{{ route('admin.enquiries.index', ['status' => $sKey]) }}">
          {{ $sLabel }} <sup>{{ $counts[$sKey] ?? 0 }}</sup>
        </a>
      @endforeach
    </div>
  </div>

  <div class="adm-dash-grid">
    <section class="adm-stack" aria-label="Submitted client enquiries">
      @if($enquiries->isEmpty())
        <div class="adm-panel">
          <p class="adm-row__sub">No client briefs in this queue right now.</p>
        </div>
      @else
        @foreach($enquiries as $enquiry)
          <article class="adm-enq">
            <div class="adm-enq__top">
              <div>
                <div class="adm-row__title">
                  <span>{{ $enquiry->name }}</span>
                  @if($enquiry->company)
                    <span class="adm-tag">{{ $enquiry->company }}</span>
                  @endif
                  <span class="adm-tag {{ $enquiry->status === 'new' ? 'adm-tag--blue' : ($enquiry->status === 'reviewed' ? 'adm-tag--live' : 'adm-tag--muted') }}">
                    {{ $enquiry->status }}
                  </span>
                </div>
                <p class="adm-row__sub">
                  <a href="mailto:{{ $enquiry->email }}" style="color: var(--cobalt-deep);">{{ $enquiry->email }}</a>
                  @if($enquiry->phone) · {{ $enquiry->phone }} @endif
                  · {{ $enquiry->created_at?->format('d M Y, H:i') }}
                </p>
              </div>

              <div class="adm-pills" style="margin-top: 0;">
                @if($enquiry->budget)
                  <span class="adm-tag adm-tag--dark">{{ $enquiry->budget }}</span>
                @endif
                @if($enquiry->timeline)
                  <span class="adm-tag">{{ $enquiry->timeline }}</span>
                @endif
              </div>
            </div>

            <div class="adm-pills" style="margin-top: 0;">
              @foreach((array) $enquiry->needs as $need)
                <span class="adm-tag adm-tag--blue">{{ $need }}</span>
              @endforeach
            </div>

            <div class="adm-enq__msg">{{ $enquiry->message }}</div>

            <form class="adm-enq__triage" method="post" action="{{ route('admin.enquiries.update', $enquiry, false) }}">
              @csrf
              @method('PATCH')
              <select name="status" aria-label="Enquiry status">
                <option value="new" @selected($enquiry->status === 'new')>New</option>
                <option value="reviewed" @selected($enquiry->status === 'reviewed')>Reviewed</option>
                <option value="archived" @selected($enquiry->status === 'archived')>Archived</option>
              </select>
              <input name="admin_note" value="{{ $enquiry->admin_note }}" placeholder="Internal follow-up note..." aria-label="Internal note" />
              <button type="submit" class="adm-btn-sm adm-btn-sm--cobalt">Save status</button>
            </form>

            <div class="adm-actions" style="justify-content: flex-end;">
              <form
                method="post"
                action="{{ route('admin.enquiries.destroy', $enquiry, false) }}"
                data-confirm="Delete enquiry from {{ $enquiry->name }}?"
                data-confirm-title="Delete Enquiry"
              >
                @csrf
                @method('DELETE')
                <button type="submit" class="adm-btn-sm adm-btn-sm--danger">Delete</button>
              </form>
            </div>
          </article>
        @endforeach
      @endif
    </section>

    <aside class="adm-panel" aria-labelledby="sub-title">
      <div class="adm-panel__head">
        <h2 id="sub-title">Newsletter List</h2>
        <span class="adm-tag">{{ $subscribers->count() }}</span>
      </div>

      @if($subscribers->isEmpty())
        <p class="adm-row__sub">No newsletter signups yet.</p>
      @else
        <div class="adm-rows">
          @foreach($subscribers as $sub)
            <div class="adm-row adm-row--compact" style="padding: 12px 16px;">
              <div>
                <b style="font-size: 14px;">{{ $sub->email }}</b>
                <p class="adm-row__sub">{{ $sub->created_at?->format('d M Y') }}</p>
              </div>
              <form
                method="post"
                action="{{ route('admin.subscribers.destroy', $sub, false) }}"
                data-confirm="Remove {{ $sub->email }} from newsletter?"
                data-confirm-title="Remove Subscriber"
              >
                @csrf
                @method('DELETE')
                <button type="submit" class="adm-btn-sm adm-btn-sm--danger">Remove</button>
              </form>
            </div>
          @endforeach
        </div>
      @endif
    </aside>
  </div>
@endsection

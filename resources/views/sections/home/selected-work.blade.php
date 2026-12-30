@php
    $projectTotal = str_pad((string) count($projects), 2, '0', STR_PAD_LEFT);
@endphp
<section class="train" aria-labelledby="train-title">
  <div class="train__stage">
    <div class="train__head wrap">
      <div>
        <x-eyebrow>Selected work</x-eyebrow>
        <h2 id="train-title" class="train__title">
          Platforms engineered <br />for <em>real operations.</em>
        </h2>
      </div>
      <div class="train__ctrl">
        <span class="train__count"><b data-train-current>01</b> / {{ $projectTotal }}</span>
        <button type="button" class="round" data-train-dir="-1" aria-label="Previous project">
          <x-icon name="left" />
        </button>
        <button type="button" class="round" data-train-dir="1" aria-label="Next project">
          <x-icon name="right" />
        </button>
      </div>
    </div>

    <div class="train__view">
      <div class="train__track">
        @foreach($projects as $index => $project)
          <a
            class="train__card"
            href="{{ route('work.show', $project['slug']) }}"
            data-cursor="Case study"
          >
            <div class="train__pic">
              <img
                src="{{ asset('assets/images/'.$project['image']) }}"
                alt="{{ $project['alt'] ?? $project['title'].' — '.$project['kind'] }}"
                width="1600"
                height="1200"
                loading="lazy"
                decoding="async"
                draggable="false"
              />
            </div>
            <div class="train__meta">
              <span class="train__no">0{{ $index + 1 }}</span>
              <h3>{{ $project['title'] }}</h3>
              <span class="train__kind">{{ $project['kind'] }} · {{ $project['year'] }}</span>
            </div>
          </a>
        @endforeach

        <a class="train__all" href="{{ route('work') }}" data-cursor="All work">
          <span class="train__all-disc">
            <x-icon name="arrow-ur" :size="34" />
          </span>
          <span>Explore all projects</span>
        </a>
      </div>
    </div>

    <div class="train__bar wrap" aria-hidden="true"><i></i></div>
  </div>
</section>

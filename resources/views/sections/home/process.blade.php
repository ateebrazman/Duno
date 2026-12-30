<section class="proc" aria-labelledby="proc-title">
  <div class="proc__stage wrap">
    <div class="proc__visual" aria-hidden="true">
      <span class="proc__halo"></span>
      <div class="proc__knot">
        <img
          src="{{ asset('assets/images/process-knot.png') }}"
          alt=""
          width="1200"
          height="1200"
          loading="lazy"
          decoding="async"
          draggable="false"
        />
      </div>
    </div>

    <div class="proc__copy">
      <x-eyebrow>Methodology</x-eyebrow>
      <h2 id="proc-title" class="proc__title">
        Structured builds. <br /><em>No guesswork.</em>
      </h2>
      <div class="proc__steps">
        <span class="proc__line" aria-hidden="true"><i></i></span>
        @foreach($process as $step)
          <div class="proc__step">
            <span class="proc__no">{{ $step['no'] }}</span>
            <div>
              <h3>{{ $step['title'] }}</h3>
              <p>{{ $step['body'] }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

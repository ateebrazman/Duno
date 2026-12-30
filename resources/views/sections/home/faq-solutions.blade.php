<section class="faq wrap" aria-labelledby="home-faq-title">
  <div class="faq__head">
    <x-eyebrow>Srinagar · Kashmir Valley</x-eyebrow>
    <h2 id="home-faq-title" class="faq__title">Questions &amp; <em>industry focus.</em></h2>
    <p class="faq__sub">
      Duno serves businesses across Srinagar, Ganderbal, Budgam, Baramulla, Anantnag, Pulwama, and pan-India teams working remotely.
    </p>
    <div class="faq__links">
      @foreach($solutions as $solution)
        @php $solLabel = $solution['slug'] === 'ecommerce' ? 'E-Commerce' : ucfirst($solution['slug']); @endphp
        <a class="chipbtn" href="{{ route('solutions.show', $solution['slug']) }}">{{ $solLabel }} solutions</a>
      @endforeach
    </div>
  </div>

  <div class="faq__list">
    @php $homeFaqs = app(\App\Services\StudioData::class)->faqs(); @endphp
    @foreach(array_slice($homeFaqs, 0, 4) as $index => $faq)
      <div class="faq__item{{ $index === 0 ? ' is-open' : '' }}">
        <h3>
          <button
            type="button"
            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
            aria-controls="home-faq-a-{{ $index }}"
          >
            {{ $faq['q'] }}
            <span class="faq__plus" aria-hidden="true">
              <x-icon name="plus" :size="18" />
            </span>
          </button>
        </h3>
        <div id="home-faq-a-{{ $index }}" class="faq__a" role="region">
          <div><p>{{ $faq['a'] }}</p></div>
        </div>
      </div>
    @endforeach
  </div>
</section>

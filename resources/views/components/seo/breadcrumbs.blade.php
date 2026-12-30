@props(['items' => []])
@if(count($items) > 1)
  <nav class="crumbs" aria-label="Breadcrumb">
    <ol class="crumbs__list">
      @foreach($items as $index => $item)
        @php $isLast = $index === count($items) - 1; @endphp
        <li class="crumbs__item">
          @if(!$isLast && !empty($item['url']))
            <a href="{{ str_starts_with($item['url'], 'http') ? $item['url'] : url($item['url']) }}">{{ $item['label'] }}</a>
            <span class="crumbs__sep" aria-hidden="true">/</span>
          @else
            <span aria-current="page">{{ $item['label'] }}</span>
          @endif
        </li>
      @endforeach
    </ol>
  </nav>
@endif

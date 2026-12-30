{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach($urls as $item)
  <url>
    <loc>{{ $item['loc'] }}</loc>
@if(!empty($item['lastmod']))
    <lastmod>{{ $item['lastmod'] }}</lastmod>
@endif
    <changefreq>{{ $item['changefreq'] ?? 'weekly' }}</changefreq>
    <priority>{{ $item['priority'] ?? '0.8' }}</priority>
@foreach($item['images'] ?? [] as $img)
    <image:image>
      <image:loc>{{ $img['loc'] }}</image:loc>
      <image:title>{{ $img['title'] }}</image:title>
    </image:image>
@endforeach
  </url>
@endforeach
</urlset>

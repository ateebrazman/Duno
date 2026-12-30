@props(['seo'])
<meta property="og:type" content="{{ $seo['og_type'] }}" />
<meta property="og:locale" content="en_IN" />
<meta property="og:site_name" content="{{ $seo['og_site_name'] }}" />
<meta property="og:url" content="{{ $seo['canonical'] }}" />
<meta property="og:title" content="{{ $seo['title'] }}" />
<meta property="og:description" content="{{ $seo['description'] }}" />
<meta property="og:image" content="{{ $seo['og_image'] }}" />
<meta property="og:image:alt" content="{{ $seo['og_image_alt'] }}" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $seo['title'] }}" />
<meta name="twitter:description" content="{{ $seo['description'] }}" />
<meta name="twitter:image" content="{{ $seo['og_image'] }}" />
<meta name="twitter:image:alt" content="{{ $seo['og_image_alt'] }}" />

<?php

return [
    'site_name' => 'Duno',
    'title_separator' => ' | ',
    'canonical_base' => env('SEO_CANONICAL_URL'),
    'indexable' => env('SEO_INDEXABLE', true),

    'default_robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
    'noindex_robots' => 'noindex, nofollow',

    'verification' => [
        'google' => env('GOOGLE_SITE_VERIFICATION'),
        'bing' => env('BING_SITE_VERIFICATION'),
    ],

    'analytics' => [
        'ga4_id' => env('GA4_MEASUREMENT_ID'),
    ],

    'crawlers' => [
        // Search visibility bots enabled; generative training crawlers require explicit owner approval
        'allow_search_bots' => ['Googlebot', 'Googlebot-Image', 'Bingbot', 'OAI-SearchBot', 'PerplexityBot', 'Applebot'],
        'allow_ai_training' => (bool) env('SEO_ALLOW_AI_TRAINING', false),
        'training_bots' => ['GPTBot', 'CCBot', 'Google-Extended'],
    ],

    'defaults' => [
        'title' => 'Duno | Web & Software Development Company in Kashmir',
        'description' => 'Duno is a Srinagar-based software development company building custom websites, web applications, SaaS platforms, e-commerce stores and business software across Kashmir.',
        'og_image' => 'assets/brand/duno-social-cover.jpg',
    ],
];

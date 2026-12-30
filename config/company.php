<?php

return [
    'name' => env('DUNO_BRAND_NAME', 'Duno'),
    'legal_brand' => 'DUNO',
    'category' => 'Custom Software Engineering & Web Development Company',
    'tagline' => 'Engineered in Kashmir. Built for the world.',

    'location' => [
        'city' => 'Srinagar',
        'region' => 'Jammu and Kashmir',
        'area' => 'Kashmir Valley',
        'country' => 'India',
        'country_code' => 'IN',
        'time_zone' => 'Asia/Kolkata',
    ],

    'service_areas' => [
        'Srinagar, Jammu and Kashmir',
        'Kashmir Valley',
        'Ganderbal',
        'Budgam',
        'Baramulla',
        'Anantnag',
        'Pulwama',
        'Shopian',
        'Bandipora',
        'Kupwara',
        'Kulgam',
        'India',
    ],

    'brand_assets' => [
        'logo_svg' => 'assets/brand/duno-logo.svg',
        'logo_png' => 'assets/brand/duno-logo.png',
        'logo_dark_png' => 'assets/brand/duno-logo-dark.png',
        'logo_light_png' => 'assets/brand/duno-logo-light.png',
        'icon_png' => 'assets/brand/duno-icon.png',
        'social_cover' => 'assets/brand/duno-social-cover.jpg',
    ],

    'contact' => [
        'email' => env('DUNO_CONTACT_EMAIL'),
        'phone' => env('DUNO_CONTACT_PHONE'),
        'whatsapp' => env('DUNO_CONTACT_WHATSAPP'),
        'street_address' => env('DUNO_ADDRESS_LINE_2'),
        'response_window' => 'Within two working days',
    ],
];

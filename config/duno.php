<?php

return [
    'name' => env('DUNO_BRAND_NAME', 'Duno'),
    'tagline' => 'Custom Software & Web Engineering Studio',
    'location' => 'Kashmir, India',
    'city' => 'Kashmir',
    'country' => 'India',
    'time_zone' => 'Asia/Kolkata',
    'founded_context' => 'Engineered in Kashmir. Built for the world.',

    'contact' => [
        'email' => env('DUNO_CONTACT_EMAIL'),
        'phone' => env('DUNO_CONTACT_PHONE'),
        'whatsapp' => env('DUNO_CONTACT_WHATSAPP'),
        'address' => array_values(array_filter([
            env('DUNO_ADDRESS_LINE_1', 'Kashmir, India'),
            env('DUNO_ADDRESS_LINE_2'),
        ])),
        'notification_email' => env('DUNO_NOTIFICATION_EMAIL'),
        'response_window' => 'Within two working days',
    ],

    'seo' => [
        'default_title' => 'Duno — Custom Software & Web Development Company in Kashmir',
        'default_description' => 'Duno is a Kashmir-based software engineering studio specializing in custom websites, web applications, business software, e-commerce, and scalable digital products.',
        'og_image' => 'assets/images/hero-still.jpg',
        'keywords' => [
            'Software development company in Kashmir',
            'Web development company in Srinagar',
            'Custom software development in Kashmir',
            'Website development in Kashmir',
            'Laravel development services',
            'Custom business software',
            'E-commerce development',
            'SaaS development',
            'Web application development',
        ],
    ],

    'socials' => array_values(array_filter([
        env('DUNO_SOCIAL_GITHUB') ? ['id' => 'github', 'label' => 'GitHub', 'url' => env('DUNO_SOCIAL_GITHUB')] : null,
        env('DUNO_SOCIAL_LINKEDIN') ? ['id' => 'linkedin', 'label' => 'LinkedIn', 'url' => env('DUNO_SOCIAL_LINKEDIN')] : null,
        env('DUNO_SOCIAL_INSTAGRAM') ? ['id' => 'instagram', 'label' => 'Instagram', 'url' => env('DUNO_SOCIAL_INSTAGRAM')] : null,
    ])),

    'admin' => [
        'name' => env('DUNO_ADMIN_NAME', 'Duno Studio Admin'),
        'email' => env('DUNO_ADMIN_EMAIL', 'admin@duno.studio'),
        'password' => env('DUNO_ADMIN_PASSWORD', 'duno-studio-2026'),
    ],
];

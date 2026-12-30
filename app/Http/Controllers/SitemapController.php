<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use App\Services\StudioData;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(
        private readonly StudioData $studioData,
        private readonly SeoService $seoService
    ) {}

    public function index(): Response
    {
        $urls = [
            [
                'loc' => $this->seoService->canonicalForPath('/'),
                'priority' => '1.0',
                'changefreq' => 'weekly',
                'images' => [
                    [
                        'loc' => $this->seoService->assetUrl('assets/brand/duno-icon.png'),
                        'title' => 'Duno Software & Web Development Company Logo',
                    ],
                    [
                        'loc' => $this->seoService->assetUrl('assets/images/hero-still.webp'),
                        'title' => 'Duno Website & Software Engineering in Kashmir',
                    ],
                    [
                        'loc' => $this->seoService->assetUrl('assets/images/duno-software-development-studio-kashmir.webp'),
                        'title' => 'Duno Engineering Studio Architecture Visual',
                    ],
                ],
            ],
            [
                'loc' => $this->seoService->canonicalForPath('/about'),
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'images' => array_map(fn (array $m): array => [
                    'loc' => $this->seoService->assetUrl('assets/images/'.$m['image']),
                    'title' => "{$m['name']} — {$m['role']} at Duno",
                ], $this->studioData->team()),
            ],
            [
                'loc' => $this->seoService->canonicalForPath('/services'),
                'priority' => '0.9',
                'changefreq' => 'monthly',
                'images' => array_map(fn (array $s): array => [
                    'loc' => $this->seoService->assetUrl('assets/images/'.$s['image']),
                    'title' => "{$s['title']} — Duno Kashmir",
                ], $this->studioData->services()),
            ],
            [
                'loc' => $this->seoService->canonicalForPath('/work'),
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'images' => [],
            ],
            [
                'loc' => $this->seoService->canonicalForPath('/solutions'),
                'priority' => '0.9',
                'changefreq' => 'monthly',
                'images' => [],
            ],
            [
                'loc' => $this->seoService->canonicalForPath('/journal'),
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'images' => [],
            ],
            [
                'loc' => $this->seoService->canonicalForPath('/contact'),
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'images' => [
                    [
                        'loc' => $this->seoService->assetUrl('assets/images/duno-srinagar-engineering-contact.webp'),
                        'title' => 'Start a software or website development project with Duno in Srinagar',
                    ],
                ],
            ],
            [
                'loc' => $this->seoService->canonicalForPath('/privacy-policy'),
                'priority' => '0.3',
                'changefreq' => 'yearly',
                'images' => [],
            ],
            [
                'loc' => $this->seoService->canonicalForPath('/terms'),
                'priority' => '0.3',
                'changefreq' => 'yearly',
                'images' => [],
            ],
        ];

        foreach ($this->studioData->servicePages() as $svc) {
            $urls[] = [
                'loc' => $this->seoService->canonicalForPath('/services/'.$svc['slug']),
                'priority' => '0.9',
                'changefreq' => 'monthly',
                'images' => [
                    [
                        'loc' => $this->seoService->assetUrl('assets/images/'.$svc['image']),
                        'title' => $svc['seo_heading'],
                    ],
                ],
            ];
        }

        foreach ($this->studioData->solutions() as $solution) {
            $urls[] = [
                'loc' => $this->seoService->canonicalForPath('/solutions/'.$solution['slug']),
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'images' => [
                    [
                        'loc' => $this->seoService->assetUrl('assets/images/'.$solution['image']),
                        'title' => $solution['title'].' — Duno Kashmir',
                    ],
                ],
            ];
        }

        foreach ($this->studioData->projects() as $project) {
            $urls[] = [
                'loc' => $this->seoService->canonicalForPath('/work/'.$project['slug']),
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'lastmod' => "{$project['year']}-01-01",
                'images' => [
                    [
                        'loc' => $this->seoService->assetUrl('assets/images/'.$project['image']),
                        'title' => "{$project['title']} — {$project['kind']} Case Study",
                    ],
                    [
                        'loc' => $this->seoService->assetUrl('assets/images/'.$project['extra']),
                        'title' => "{$project['title']} User Interface Preview",
                    ],
                ],
            ];
        }

        foreach ($this->studioData->team() as $member) {
            $urls[] = [
                'loc' => $this->seoService->canonicalForPath('/team/'.$member['slug']),
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'images' => [
                    [
                        'loc' => $this->seoService->assetUrl('assets/images/'.$member['image']),
                        'title' => "{$member['name']} — {$member['role']} at Duno",
                    ],
                ],
            ];
        }

        foreach ($this->studioData->posts() as $post) {
            $urls[] = [
                'loc' => $this->seoService->canonicalForPath('/journal/'.$post['slug']),
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'lastmod' => $post['updated_at'] ?? $post['date'],
                'images' => [
                    [
                        'loc' => $this->seoService->assetUrl('assets/images/'.$post['image']),
                        'title' => $post['title'],
                    ],
                ],
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}

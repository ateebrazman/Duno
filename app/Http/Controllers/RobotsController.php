<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __construct(private readonly SeoService $seoService) {}

    public function index(): Response
    {
        $isIndexable = (bool) config('seo.indexable', true) && app()->environment() !== 'staging';

        if (! $isIndexable) {
            return response("User-agent: *\nDisallow: /\n", 200)
                ->header('Content-Type', 'text/plain; charset=UTF-8');
        }

        $lines = [
            'User-agent: *',
            'Allow: /',
            'Allow: /assets/',
            'Disallow: /admin',
            'Disallow: /login',
            '',
            '# Search Engine & AI Search Retrieval Crawlers (non-training search visibility)',
        ];

        foreach ((array) config('seo.crawlers.allow_search_bots', ['Googlebot', 'Googlebot-Image', 'Bingbot', 'OAI-SearchBot']) as $bot) {
            $lines[] = "User-agent: {$bot}";
            $lines[] = 'Allow: /';
            $lines[] = 'Disallow: /admin';
            $lines[] = 'Disallow: /login';
            $lines[] = '';
        }

        if (! (bool) config('seo.crawlers.allow_ai_training', false)) {
            $lines[] = '# Model Training Crawlers (disabled unless explicitly authorized by owner via SEO_ALLOW_AI_TRAINING)';
            foreach ((array) config('seo.crawlers.training_bots', ['GPTBot', 'CCBot', 'Google-Extended']) as $trainingBot) {
                $lines[] = "User-agent: {$trainingBot}";
                $lines[] = 'Disallow: /';
                $lines[] = '';
            }
        }

        $lines[] = 'Sitemap: '.$this->seoService->canonicalForPath('/sitemap.xml');

        return response(implode("\n", $lines)."\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}

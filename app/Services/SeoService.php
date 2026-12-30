<?php

namespace App\Services;

class SeoService
{
    public function __construct(private readonly StudioData $studioData) {}

    /**
     * Resolve the canonical origin base cleanly (prefers verified SEO_CANONICAL_URL in production,
     * falls back to the current request host locally so dev/LAN previews keep working).
     */
    public function baseUrl(): string
    {
        $configured = rtrim((string) config('seo.canonical_base', ''), '/');
        if ($configured !== '') {
            return $configured;
        }

        return rtrim(url('/'), '/');
    }

    public function canonicalForPath(string $path = '/'): string
    {
        $normalized = '/'.ltrim($path, '/');
        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }

        $base = $this->baseUrl();

        return $normalized === '/' ? $base.'/' : $base.$normalized;
    }

    public function assetUrl(string $relativePath): string
    {
        return $this->baseUrl().'/'.ltrim($relativePath, '/');
    }

    public function robotsMeta(?bool $forceNoindex = false): string
    {
        $isIndexable = (bool) config('seo.indexable', true) && app()->environment() !== 'staging';
        if ($forceNoindex || ! $isIndexable) {
            return (string) config('seo.noindex_robots', 'noindex, nofollow');
        }

        return (string) config('seo.default_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');
    }

    /**
     * Build complete server-rendered SEO payload (meta, OG, Twitter, breadcrumbs, JSON-LD @graph).
     *
     * @param  array<string, mixed>  $page
     * @return array<string, mixed>
     */
    public function build(array $page): array
    {
        $base = $this->baseUrl();
        $path = $page['path'] ?? ('/'.ltrim(request()->path(), '/'));
        $canonical = $this->canonicalForPath($path);
        $title = (string) ($page['title'] ?? config('seo.defaults.title'));
        $rawDesc = trim(preg_replace('/\s+/', ' ', (string) ($page['description'] ?? config('seo.defaults.description'))));
        if (mb_strlen($rawDesc) > 165) {
            $cut = mb_substr($rawDesc, 0, 162);
            $lastSpace = mb_strrpos($cut, ' ');
            $description = ($lastSpace !== false ? mb_substr($cut, 0, $lastSpace) : $cut).'.';
        } else {
            $description = $rawDesc;
        }
        $ogImageRel = (string) ($page['og_image'] ?? config('seo.defaults.og_image'));
        $ogImageUrl = str_starts_with($ogImageRel, 'http') ? $ogImageRel : $this->assetUrl($ogImageRel);
        $ogImageAlt = (string) ($page['og_image_alt'] ?? 'Duno — Web & Software Development Company in Srinagar, Kashmir');
        $ogType = (string) ($page['og_type'] ?? 'website');
        $breadcrumbs = $page['breadcrumbs'] ?? [];

        $graph = [
            $this->organizationNode($base),
            $this->websiteNode($base),
            $this->webPageNode($base, $canonical, $title, $description, $ogImageUrl, $breadcrumbs !== []),
        ];

        if ($breadcrumbs !== []) {
            $graph[] = $this->breadcrumbNode($canonical, $breadcrumbs);
        }

        foreach ($page['schemas'] ?? [] as $schema) {
            if (is_array($schema) && $schema !== []) {
                $graph[] = $schema;
            }
        }

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => implode(', ', (array) config('duno.seo.keywords', [])),
            'canonical' => $canonical,
            'robots' => $this->robotsMeta((bool) ($page['noindex'] ?? false)),
            'og_type' => $ogType,
            'og_site_name' => (string) config('seo.site_name', 'Duno'),
            'og_image' => $ogImageUrl,
            'og_image_alt' => $ogImageAlt,
            'breadcrumbs' => $breadcrumbs,
            'json_ld' => [
                '@context' => 'https://schema.org',
                '@graph' => $graph,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function organizationNode(?string $base = null): array
    {
        $base ??= $this->baseUrl();
        $orgId = "{$base}/#organization";
        $logoUrl = $this->assetUrl((string) config('company.brand_assets.icon_png', 'assets/brand/duno-icon.png'));
        $coverUrl = $this->assetUrl((string) config('company.brand_assets.social_cover', 'assets/brand/duno-social-cover.jpg'));

        $studio = $this->studioData->studio();
        $team = $this->studioData->team();

        $sameAs = array_values(array_filter(array_merge(
            array_map(static fn (array $s): string => $s['url'], $studio['socials'] ?? []),
            array_map(static fn (array $m): ?string => $m['github'] ?? null, $team)
        )));

        $areaServed = array_map(
            static fn (string $area): array => ['@type' => 'Place', 'name' => $area],
            (array) config('company.service_areas', ['Srinagar, Jammu and Kashmir', 'Kashmir Valley', 'India'])
        );

        $node = [
            '@type' => ['Organization', 'ProfessionalService'],
            '@id' => $orgId,
            'name' => 'Duno',
            'alternateName' => ['DUNO', 'Duno Software Studio'],
            'url' => "{$base}/",
            'description' => 'Duno is a Srinagar-based software development company engineering custom websites, web applications, SaaS platforms, CRM tools, and e-commerce stores across Kashmir.',
            'slogan' => (string) config('company.tagline', 'Engineered in Kashmir. Built for the world.'),
            'logo' => [
                '@type' => 'ImageObject',
                '@id' => "{$base}/#logo",
                'url' => $logoUrl,
                'contentUrl' => $logoUrl,
                'width' => 512,
                'height' => 512,
                'caption' => 'Duno Software & Web Development Company Logo',
            ],
            'image' => [
                '@type' => 'ImageObject',
                'url' => $coverUrl,
                'width' => 1200,
                'height' => 630,
            ],
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => config('company.contact.street_address') ?: null,
                'addressLocality' => (string) config('company.location.city', 'Srinagar'),
                'addressRegion' => (string) config('company.location.region', 'Jammu and Kashmir'),
                'addressCountry' => (string) config('company.location.country_code', 'IN'),
            ]),
            'areaServed' => $areaServed,
            'knowsAbout' => [
                'Custom Website Development',
                'Custom Software Engineering',
                'Laravel Development',
                'Web Application Development',
                'SaaS Product Development',
                'E-Commerce Storefront Development',
                'Hotel Management Software (PMS)',
                'CRM and Business Workflow Automation',
            ],
            'member' => array_map(
                fn (array $m): array => ['@id' => "{$base}/team/{$m['slug']}#person"],
                $team
            ),
        ];

        if ($sameAs !== []) {
            $node['sameAs'] = array_values(array_unique($sameAs));
        }

        if ($studio['email'] || $studio['phone']) {
            $node['contactPoint'] = array_filter([
                '@type' => 'ContactPoint',
                'contactType' => 'sales',
                'email' => $studio['email'] ?: null,
                'telephone' => $studio['phone'] ?: null,
                'areaServed' => ['IN', 'Srinagar', 'Kashmir'],
                'availableLanguage' => ['English', 'Urdu', 'Hindi', 'Kashmiri'],
            ]);
        }

        return $node;
    }

    /**
     * @return array<string, mixed>
     */
    private function websiteNode(string $base): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => "{$base}/#website",
            'url' => "{$base}/",
            'name' => 'Duno',
            'alternateName' => 'Duno — Web & Software Development Company in Kashmir',
            'inLanguage' => 'en-IN',
            'publisher' => ['@id' => "{$base}/#organization"],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function webPageNode(
        string $base,
        string $canonical,
        string $title,
        string $description,
        string $ogImageUrl,
        bool $hasBreadcrumbs
    ): array {
        $node = [
            '@type' => 'WebPage',
            '@id' => "{$canonical}#webpage",
            'url' => $canonical,
            'name' => $title,
            'description' => $description,
            'isPartOf' => ['@id' => "{$base}/#website"],
            'about' => ['@id' => "{$base}/#organization"],
            'primaryImageOfPage' => [
                '@type' => 'ImageObject',
                'url' => $ogImageUrl,
            ],
            'inLanguage' => 'en-IN',
        ];

        if ($hasBreadcrumbs) {
            $node['breadcrumb'] = ['@id' => "{$canonical}#breadcrumb"];
        }

        return $node;
    }

    /**
     * @param  list<array{label: string, url?: string|null}>  $breadcrumbs
     * @return array<string, mixed>
     */
    private function breadcrumbNode(string $canonical, array $breadcrumbs): array
    {
        $items = [];
        foreach ($breadcrumbs as $idx => $crumb) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $crumb['label'],
            ];
            if (! empty($crumb['url'])) {
                $entry['item'] = str_starts_with($crumb['url'], 'http')
                    ? $crumb['url']
                    : $this->canonicalForPath((string) $crumb['url']);
            }
            $items[] = $entry;
        }

        return [
            '@type' => 'BreadcrumbList',
            '@id' => "{$canonical}#breadcrumb",
            'itemListElement' => $items,
        ];
    }

    /**
     * @param  list<array{q: string, a: string}>  $faqs
     * @return array<string, mixed>
     */
    public function faqSchema(array $faqs): array
    {
        return [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(static fn (array $faq): array => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ], $faqs),
        ];
    }

    /**
     * @param  array<string, mixed>  $service
     * @return array<string, mixed>
     */
    public function serviceSchema(array $service, string $url): array
    {
        $base = $this->baseUrl();

        return [
            '@type' => 'Service',
            'name' => $service['seo_heading'] ?? $service['title'],
            'serviceType' => $service['title'],
            'description' => $service['meta_description'] ?? $service['body'],
            'url' => $url,
            'provider' => ['@id' => "{$base}/#organization"],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Srinagar'],
                ['@type' => 'State', 'name' => 'Jammu and Kashmir'],
                ['@type' => 'Country', 'name' => 'India'],
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $project
     * @return array<string, mixed>
     */
    public function projectSchema(array $project, string $url): array
    {
        $base = $this->baseUrl();
        $isSoftware = in_array($project['category'], ['software', 'ecommerce', 'media'], true);

        return array_filter([
            '@type' => $isSoftware ? 'SoftwareApplication' : 'CreativeWork',
            'name' => $project['title'],
            'applicationCategory' => $isSoftware ? $project['kind'] : null,
            'operatingSystem' => $isSoftware ? 'Web / Cross-Platform Browser' : null,
            'description' => $project['intro'],
            'url' => $url,
            'image' => $this->assetUrl('assets/images/'.$project['image']),
            'creator' => ['@id' => "{$base}/#organization"],
            'datePublished' => "{$project['year']}-01-01",
            'keywords' => implode(', ', (array) ($project['stack'] ?? [])),
        ], static fn (mixed $v): bool => $v !== null);
    }

    /**
     * @param  array<string, mixed>  $post
     * @return array<string, mixed>
     */
    public function articleSchema(array $post, string $url): array
    {
        $base = $this->baseUrl();
        $authorSlug = $post['author_slug'] ?? 'irfan-manzoor';
        $authorName = $post['author_name'] ?? 'Irfan Manzoor';

        return [
            '@type' => 'BlogPosting',
            'mainEntityOfPage' => ['@id' => "{$url}#webpage"],
            'headline' => $post['title'],
            'description' => $post['excerpt'],
            'image' => $this->assetUrl('assets/images/'.$post['image']),
            'datePublished' => $post['date'],
            'dateModified' => $post['updated_at'] ?? $post['date'],
            'author' => [
                '@type' => 'Person',
                '@id' => "{$base}/team/{$authorSlug}#person",
                'name' => $authorName,
                'url' => $this->canonicalForPath("/team/{$authorSlug}"),
            ],
            'publisher' => ['@id' => "{$base}/#organization"],
        ];
    }

    /**
     * @param  array<string, mixed>  $member
     * @return array<string, mixed>
     */
    public function personSchema(array $member): array
    {
        $base = $this->baseUrl();
        $url = $this->canonicalForPath("/team/{$member['slug']}");

        return array_filter([
            '@type' => 'Person',
            '@id' => "{$url}#person",
            'name' => $member['name'],
            'jobTitle' => $member['role'],
            'description' => $member['bio'],
            'url' => $url,
            'image' => $this->assetUrl('assets/images/'.$member['image']),
            'worksFor' => ['@id' => "{$base}/#organization"],
            'knowsAbout' => $member['skills'] ?? [],
            'sameAs' => ! empty($member['github']) ? [$member['github']] : null,
        ], static fn (mixed $v): bool => $v !== null);
    }
}

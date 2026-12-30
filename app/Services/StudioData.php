<?php

namespace App\Services;

use App\Models\CmsPackage;
use App\Models\CmsService;
use App\Models\JournalPost;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class StudioData
{
    /** @var array<string, mixed> */
    private array $jsonCache = [];

    /**
     * @return array{
     *   name: string,
     *   tagline: string,
     *   location: string,
     *   email: string|null,
     *   phone: string|null,
     *   whatsapp: string|null,
     *   address: list<string>,
     *   city: string,
     *   country: string,
     *   timeZone: string,
     *   foundedContext: string,
     *   responseWindow: string,
     *   socials: list<array{id: string, label: string, url: string}>,
     *   seo: array{default_title: string, default_description: string, og_image: string, keywords: list<string>}
     * }
     */
    public function studio(): array
    {
        return [
            'name' => (string) config('company.name', config('duno.name', 'Duno')),
            'tagline' => (string) config('company.category', config('duno.tagline', 'Custom Software & Web Engineering Studio')),
            'location' => (string) config('duno.location', 'Srinagar, Kashmir, India'),
            'email' => config('duno.contact.email') ?: null,
            'phone' => config('duno.contact.phone') ?: null,
            'whatsapp' => config('duno.contact.whatsapp') ?: null,
            'address' => array_values((array) config('duno.contact.address', ['Srinagar, Kashmir, India'])),
            'city' => (string) config('company.location.city', 'Srinagar'),
            'region' => (string) config('company.location.region', 'Jammu and Kashmir'),
            'country' => (string) config('company.location.country', 'India'),
            'timeZone' => (string) config('duno.time_zone', 'Asia/Kolkata'),
            'foundedContext' => (string) config('duno.founded_context', 'Engineered in Kashmir. Built for the world.'),
            'responseWindow' => (string) config('duno.contact.response_window', 'Within two working days'),
            'socials' => array_values((array) config('duno.socials', [])),
            'seo' => (array) config('duno.seo', []),
        ];
    }

    /**
     * @return list<array{id: string, label: string, route: string}>
     */
    public function nav(): array
    {
        return [
            ['id' => 'home', 'label' => 'Home', 'route' => 'home'],
            ['id' => 'about', 'label' => 'Studio', 'route' => 'about'],
            ['id' => 'services', 'label' => 'Services', 'route' => 'services'],
            ['id' => 'work', 'label' => 'Work', 'route' => 'work'],
            ['id' => 'journal', 'label' => 'Insights', 'route' => 'journal'],
            ['id' => 'contact', 'label' => 'Contact', 'route' => 'contact'],
        ];
    }

    /**
     * @return list<array{id: string, label: string}>
     */
    public function categories(): array
    {
        return [
            ['id' => 'all', 'label' => 'All work'],
            ['id' => 'websites', 'label' => 'Websites'],
            ['id' => 'software', 'label' => 'Software & SaaS'],
            ['id' => 'ecommerce', 'label' => 'E-Commerce'],
            ['id' => 'media', 'label' => 'Media & PWA'],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function projects(): array
    {
        if ($this->cmsBootstrapped()) {
            return Project::query()
                ->where('is_published', true)
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(static fn (Project $project): array => $project->toStudioArray())
                ->all();
        }

        return $this->loadJson('projects.json');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findProject(string $slug): ?array
    {
        foreach ($this->projects() as $project) {
            if ($project['slug'] === $slug) {
                return $project;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function nextProject(string $currentSlug): ?array
    {
        $projects = $this->projects();
        $count = count($projects);
        foreach ($projects as $index => $project) {
            if ($project['slug'] === $currentSlug) {
                return $projects[($index + 1) % $count];
            }
        }

        return $projects[0] ?? null;
    }

    public function categoryLabel(string $categoryId): string
    {
        foreach ($this->categories() as $cat) {
            if ($cat['id'] === $categoryId) {
                return $cat['label'];
            }
        }

        return ucfirst($categoryId);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function services(): array
    {
        if ($this->cmsBootstrapped()) {
            return CmsService::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(static fn (CmsService $service): array => $service->toStudioArray())
                ->all();
        }

        return $this->loadJson('services.json');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function servicePages(): array
    {
        return $this->loadJson('service_pages.json');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findServicePage(string $slug): ?array
    {
        foreach ($this->servicePages() as $page) {
            if ($page['slug'] === $slug) {
                return $page;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function solutions(): array
    {
        return $this->loadJson('solutions.json');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findSolution(string $slug): ?array
    {
        foreach ($this->solutions() as $solution) {
            if ($solution['slug'] === $slug) {
                return $solution;
            }
        }

        return null;
    }

    /**
     * @return list<array{no: string, title: string, body: string}>
     */
    public function process(): array
    {
        return $this->loadJson('process.json');
    }

    /**
     * Strictly factual studio capability counts derived directly from Duno's showcase & core stack.
     *
     * @return list<array{value: int, suffix: string, label: string}>
     */
    public function stats(): array
    {
        return [
            ['value' => count($this->projects()), 'suffix' => '', 'label' => 'Shipped software builds'],
            ['value' => count($this->services()), 'suffix' => '', 'label' => 'Engineering practices'],
            ['value' => count($this->technologies()['core'] ?? []), 'suffix' => '', 'label' => 'Core stack technologies'],
        ];
    }

    /**
     * @return array{core: list<string>, matrix: list<array{layer: string, tech: string, scope: string, work: string}>}
     */
    public function technologies(): array
    {
        return $this->loadJson('technologies.json');
    }

    /**
     * @return list<string>
     */
    public function marqueeCrafts(): array
    {
        return [
            'Website Development Kashmir',
            'SaaS Engineering',
            'Laravel & PHP 8',
            'E-Commerce Systems',
            'Hotel PMS & CRM',
            'Business Automation',
            'REST APIs',
            'Progressive Web Apps',
        ];
    }

    /**
     * @return list<string>
     */
    public function clients(): array
    {
        return $this->technologies()['core'] ?? [];
    }

    /**
     * Factual studio engineering principle replacing unverified client testimonials.
     *
     * @return array{text: string, who: string, role: string, initials: string}
     */
    public function testimonial(): array
    {
        return [
            'text' => 'Off-the-shelf templates break the moment operations scale. We engineer custom Laravel backends, fast commerce flows, and reliable interfaces built around how your business actually runs.',
            'who' => 'Duno Engineering Standard',
            'role' => 'Custom Website & Software Company · Srinagar, Kashmir',
            'initials' => 'DN',
        ];
    }

    /**
     * @return list<array{no: string, title: string, body: string}>
     */
    public function values(): array
    {
        return [
            [
                'no' => '01',
                'title' => 'Engineered for longevity',
                'body' => 'Clean relational schemas, explicit server validation, and modular frontend code so future features ship without rewrites.',
            ],
            [
                'no' => '02',
                'title' => 'Performance as baseline',
                'body' => 'Fast initial renders, disciplined database queries, and GPU-safe motion built to hold up on real regional networks.',
            ],
            [
                'no' => '03',
                'title' => 'Built around real operations',
                'body' => 'Every dashboard, storefront, or CRM module traces back to how staff and customers actually work—never decorative bloat.',
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function team(): array
    {
        return $this->loadJson('team.json');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findTeamMember(string $slug): ?array
    {
        foreach ($this->team() as $member) {
            if (($member['slug'] ?? '') === $slug) {
                return $member;
            }
        }

        return null;
    }

    /**
     * Stack & shipped architecture matrix displayed on Studio page.
     *
     * @return list<array{layer: string, tech: string, scope: string, work: string}>
     */
    public function awards(): array
    {
        return $this->technologies()['matrix'] ?? [];
    }

    /**
     * Service package categories & tiers modeled cleanly on approved Duno/Saastify scopes.
     *
     * @return list<array<string, mixed>>
     */
    public function packageCategories(): array
    {
        if ($this->cmsBootstrapped()) {
            $rows = CmsPackage::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $grouped = [];
            foreach ($rows as $row) {
                $catId = $row->category_id;
                if (! isset($grouped[$catId])) {
                    $grouped[$catId] = [
                        'id' => $catId,
                        'label' => $row->category_label,
                        'short_label' => $row->category_short_label ?: $row->category_label,
                        'description' => $row->category_description ?? '',
                        'plans' => [],
                    ];
                }
                $grouped[$catId]['plans'][] = $row->toStudioArray();
            }

            return array_values($grouped);
        }

        return $this->loadJson('packages.json');
    }

    /**
     * Flattened package list (with fallback category metadata) for Contact scoping and SEO helpers.
     *
     * @return list<array<string, mixed>>
     */
    public function plans(): array
    {
        $all = [];
        foreach ($this->packageCategories() as $category) {
            foreach ($category['plans'] ?? [] as $plan) {
                $plan['category_id'] = $category['id'];
                $plan['category_label'] = $category['label'];
                $all[] = $plan;
            }
        }

        return $all;
    }

    /**
     * Locate a package tier by id or legacy alias.
     *
     * @return array<string, mixed>|null
     */
    public function findPlan(string $planId): ?array
    {
        $aliases = [
            'website' => 'static-business',
            'commerce-webapp' => 'ecommerce-business',
            'saas-enterprise' => 'webapp-custom',
            'starter' => 'static-business',
            'business' => 'ecommerce-business',
            'custom' => 'webapp-custom',
        ];
        $resolved = $aliases[$planId] ?? $planId;

        foreach ($this->plans() as $plan) {
            if (($plan['id'] ?? '') === $resolved) {
                return $plan;
            }
        }

        return null;
    }

    /**
     * @return list<array{q: string, a: string}>
     */
    public function faqs(): array
    {
        return [
            [
                'q' => 'What types of websites and software does Duno develop?',
                'a' => 'We engineer custom business websites, interactive web experiences, Laravel web applications, D2C e-commerce storefronts, hotel PMS tools, CRM/ERP modules, multi-tenant SaaS platforms, and workflow automations.',
            ],
            [
                'q' => 'Where is Duno located and who do you serve?',
                'a' => 'Duno operates out of Srinagar, Jammu and Kashmir, serving clients across Kashmir Valley (including Ganderbal, Budgam, Baramulla, Anantnag, Pulwama, and nearby districts) as well as national and international teams remotely.',
            ],
            [
                'q' => 'How do fixed-scope packages and milestone payments work?',
                'a' => 'Fixed-scope packages start from ₹14,999 for focused static pages, ₹34,999 for dynamic CMS portals, ₹39,999 for online stores, and ₹49,999 for MVP web apps, with larger SaaS builds quoted by scope. Billing splits transparently into 30% kickoff, 40% staging demo, and 30% production deployment and IP handover.',
            ],
            [
                'q' => 'Do we get full source code and domain ownership on completion?',
                'a' => 'Yes. Upon agreed completion and handover, your organization retains full ownership of custom codebase, database schemas, and domain assets—no proprietary template lock-in.',
            ],
            [
                'q' => 'Which technologies do you primarily build on?',
                'a' => 'Our core backend stack is Laravel, PHP 8, MySQL, Redis, and REST APIs, paired on the frontend with clean HTML5/CSS3, JavaScript, React/Vue, GSAP motion systems, and Razorpay or custom integrations.',
            ],
            [
                'q' => 'Can you build hotel management or dry-fruit e-commerce software in Kashmir?',
                'a' => 'Yes. StayOS demonstrates our hospitality PMS engineering (room inventory grids, walk-in check-ins, dining POS, billing), while Driyum and Al Barr Foods demonstrate our regional D2C e-commerce architecture.',
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function posts(): array
    {
        $posts = $this->cmsBootstrapped()
            ? JournalPost::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderByDesc('date')
                ->get()
                ->map(static fn (JournalPost $post): array => $post->toStudioArray())
                ->all()
            : $this->loadJson('journal.json');

        return array_map(static function (array $post): array {
            $post['formatted_date'] ??= date('d M Y', strtotime((string) ($post['date'] ?? 'now')));

            return $post;
        }, $posts);
    }

    /**
     * @return list<string>
     */
    public function postTags(): array
    {
        $defaults = ['Architecture', 'E-Commerce', 'Frontend', 'Business Guide', 'Hospitality'];
        $dynamic = array_values(array_filter(array_unique(array_column($this->posts(), 'tag'))));

        return array_merge(['All'], array_values(array_unique(array_merge($defaults, $dynamic))));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findPost(string $slug): ?array
    {
        foreach ($this->posts() as $post) {
            if ($post['slug'] === $slug) {
                return $post;
            }
        }

        return null;
    }

    /**
     * @return list<string>
     */
    public function needs(): array
    {
        return [
            'Custom Website',
            'Custom Software / CRM',
            'Web Application',
            'SaaS Product',
            'E-Commerce Store',
            'Automation & AI',
            'UI/UX Design',
        ];
    }

    /**
     * @return list<string>
     */
    public function budgets(): array
    {
        return [
            '₹15k – ₹35k',
            '₹35k – ₹75k',
            '₹75k – ₹2L',
            '₹2L+ / Custom',
        ];
    }

    /**
     * @return list<string>
     */
    public function timelines(): array
    {
        return [
            'Flexible',
            '2 – 4 weeks',
            '1 – 3 months',
            'Immediate',
        ];
    }

    /**
     * Existing images in public/assets/images for CMS pickers.
     *
     * @return list<string>
     */
    public function availableImages(): array
    {
        $base = public_path('assets/images');
        if (! is_dir($base)) {
            return [];
        }

        $files = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, ['webp', 'jpg', 'jpeg', 'png'], true)) {
                continue;
            }
            $normBase = str_replace('\\', '/', $base);
            $normPath = str_replace('\\', '/', $file->getPathname());
            $rel = ltrim(str_replace($normBase, '', $normPath), '/');
            $files[] = $rel;
        }
        sort($files);

        return $files;
    }

    private function cmsBootstrapped(): bool
    {
        try {
            return Schema::hasTable('cms_meta')
                && DB::table('cms_meta')->where('key', 'cms_seeded')->exists();
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * @return array<mixed>
     */
    private function loadJson(string $filename): array
    {
        if (isset($this->jsonCache[$filename])) {
            return $this->jsonCache[$filename];
        }

        $path = resource_path("data/{$filename}");
        if (! is_file($path)) {
            throw new RuntimeException("Missing Duno data file: {$path}");
        }

        $decoded = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $this->jsonCache[$filename] = $decoded;

        return $decoded;
    }
}

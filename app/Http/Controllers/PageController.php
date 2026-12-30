<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use App\Services\StudioData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(
        private readonly StudioData $studioData,
        private readonly SeoService $seoService
    ) {}

    public function home(): View
    {
        $serviceSchemas = array_map(
            fn (array $svc): array => $this->seoService->serviceSchema(
                $svc,
                $this->seoService->canonicalForPath('/services/'.$svc['slug'])
            ),
            $this->studioData->servicePages()
        );

        return view('pages.home', [
            'pageKey' => 'home',
            'seo' => $this->seoService->build([
                'path' => '/',
                'title' => (string) config('seo.defaults.title'),
                'description' => (string) config('seo.defaults.description'),
                'og_image' => (string) config('company.brand_assets.social_cover'),
                'og_image_alt' => 'Duno — Web & Software Development Company in Srinagar, Kashmir',
                'schemas' => array_merge($serviceSchemas, [
                    $this->seoService->faqSchema(array_slice($this->studioData->faqs(), 0, 4)),
                ]),
            ]),
            'services' => $this->studioData->services(),
            'servicePages' => $this->studioData->servicePages(),
            'solutions' => $this->studioData->solutions(),
            'projects' => $this->studioData->projects(),
            'process' => $this->studioData->process(),
            'stats' => $this->studioData->stats(),
            'clients' => $this->studioData->clients(),
            'marqueeCrafts' => $this->studioData->marqueeCrafts(),
            'testimonial' => $this->studioData->testimonial(),
            'latestPosts' => array_slice($this->studioData->posts(), 0, 3),
        ]);
    }

    public function about(): View
    {
        $team = $this->studioData->team();

        return view('pages.about', [
            'pageKey' => 'about',
            'seo' => $this->seoService->build([
                'path' => '/about',
                'title' => 'About Duno | Custom Software Engineering Company in Srinagar, Kashmir',
                'description' => 'Meet the software engineers at Duno in Srinagar, Kashmir. Discover our Laravel engineering rules, technology stack, and regional product delivery approach.',
                'og_image' => 'assets/images/duno-software-development-studio-kashmir.webp',
                'og_image_alt' => 'Duno Software Engineering Studio in Srinagar, Kashmir',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Studio', 'url' => '/about'],
                ],
                'schemas' => array_map(fn (array $m): array => $this->seoService->personSchema($m), $team),
            ]),
            'values' => $this->studioData->values(),
            'team' => $team,
            'awards' => $this->studioData->awards(),
            'projects' => $this->studioData->projects(),
            'clients' => $this->studioData->clients(),
        ]);
    }

    public function teamMember(string $slug): View
    {
        $member = $this->studioData->findTeamMember($slug);
        if ($member === null) {
            abort(404);
        }

        $memberProjects = array_values(array_filter(
            $this->studioData->projects(),
            fn (array $p): bool => in_array($p['slug'], $member['featured_projects'] ?? [], true)
        ));

        return view('pages.team-member', [
            'pageKey' => 'team',
            'seo' => $this->seoService->build([
                'path' => "/team/{$member['slug']}",
                'title' => "{$member['name']} — {$member['role']} | Duno Kashmir",
                'description' => $member['extended_bio'],
                'og_image' => 'assets/images/'.$member['image'],
                'og_image_alt' => "{$member['name']}, {$member['role']} at Duno in Srinagar, Kashmir",
                'og_type' => 'profile',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Studio', 'url' => '/about'],
                    ['label' => $member['name'], 'url' => "/team/{$member['slug']}"],
                ],
                'schemas' => [$this->seoService->personSchema($member)],
            ]),
            'member' => $member,
            'memberProjects' => $memberProjects,
        ]);
    }

    public function services(Request $request): View
    {
        $faqs = $this->studioData->faqs();
        $servicePages = $this->studioData->servicePages();
        $packageCategories = $this->studioData->packageCategories();

        $requestedCat = (string) $request->query('cat', 'static');
        $activeCategory = $packageCategories[0] ?? ['id' => 'static', 'plans' => []];
        foreach ($packageCategories as $cat) {
            if (($cat['id'] ?? '') === $requestedCat) {
                $activeCategory = $cat;
                break;
            }
        }

        $activeMode = $request->query('mode') === 'managed' ? 'managed' : 'standard';

        return view('pages.services', [
            'pageKey' => 'services',
            'seo' => $this->seoService->build([
                'path' => '/services',
                'title' => 'Website, Software, SaaS & E-Commerce Services in Kashmir | Duno',
                'description' => 'Custom website development, CRM & business software, Laravel web apps, SaaS engineering, e-commerce stores, and UI/UX design in Srinagar, Kashmir.',
                'og_image' => 'assets/images/duno-custom-website-development-kashmir.webp',
                'og_image_alt' => 'Duno website and custom software development services in Srinagar',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Services', 'url' => '/services'],
                ],
                'schemas' => array_merge(
                    array_map(
                        fn (array $s): array => $this->seoService->serviceSchema($s, $this->seoService->canonicalForPath('/services/'.$s['slug'])),
                        $servicePages
                    ),
                    [$this->seoService->faqSchema($faqs)]
                ),
            ]),
            'services' => $this->studioData->services(),
            'servicePages' => $servicePages,
            'packageCategories' => $packageCategories,
            'activeCategory' => $activeCategory,
            'activeMode' => $activeMode,
            'plans' => $activeCategory['plans'] ?? [],
            'faqs' => $faqs,
            'focusService' => (string) $request->query('s', ''),
        ]);
    }

    public function serviceDetail(string $slug): View
    {
        $servicePage = $this->studioData->findServicePage($slug);
        if ($servicePage === null) {
            abort(404);
        }

        $relatedProjects = array_values(array_filter(
            $this->studioData->projects(),
            fn (array $p): bool => in_array($p['slug'], $servicePage['related_projects'] ?? [], true)
        ));

        $otherServices = array_values(array_filter(
            $this->studioData->servicePages(),
            fn (array $s): bool => $s['slug'] !== $slug
        ));

        $canonicalPath = "/services/{$servicePage['slug']}";
        $schemas = [
            $this->seoService->serviceSchema($servicePage, $this->seoService->canonicalForPath($canonicalPath)),
        ];
        if (! empty($servicePage['faqs'])) {
            $schemas[] = $this->seoService->faqSchema($servicePage['faqs']);
        }

        return view('pages.service-detail', [
            'pageKey' => 'service',
            'seo' => $this->seoService->build([
                'path' => $canonicalPath,
                'title' => $servicePage['title'],
                'description' => $servicePage['meta_description'],
                'og_image' => 'assets/images/'.$servicePage['image'],
                'og_image_alt' => $servicePage['alt'],
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Services', 'url' => '/services'],
                    ['label' => $servicePage['nav_label'], 'url' => $canonicalPath],
                ],
                'schemas' => $schemas,
            ]),
            'service' => $servicePage,
            'relatedProjects' => $relatedProjects,
            'otherServices' => $otherServices,
        ]);
    }

    public function solutions(): View
    {
        $solutions = $this->studioData->solutions();

        return view('pages.solutions', [
            'pageKey' => 'solutions',
            'seo' => $this->seoService->build([
                'path' => '/solutions',
                'title' => 'Industry Software Solutions for Kashmir Businesses | Duno',
                'description' => 'Hospitality PMS systems, Kashmir travel portals, specialty e-commerce storefronts, and retail inventory software engineered by Duno.',
                'og_image' => 'assets/images/duno-stayos-hotel-management-pms-kashmir.webp',
                'og_image_alt' => 'Duno industry software solutions built for hospitality, tourism, e-commerce, and retail in Kashmir',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Solutions', 'url' => '/solutions'],
                ],
            ]),
            'solutions' => $solutions,
            'projects' => $this->studioData->projects(),
        ]);
    }

    public function solutionDetail(string $slug): View
    {
        $solution = $this->studioData->findSolution($slug);
        if ($solution === null) {
            abort(404);
        }

        $primaryProject = $this->studioData->findProject((string) ($solution['primary_project'] ?? ''));
        $relatedService = $this->studioData->findServicePage((string) ($solution['related_service'] ?? ''));
        $canonicalPath = "/solutions/{$solution['slug']}";

        $schemas = [
            $this->seoService->serviceSchema([
                'title' => $solution['title'],
                'seo_heading' => $solution['title'],
                'meta_description' => $solution['meta_description'],
            ], $this->seoService->canonicalForPath($canonicalPath)),
        ];
        if (! empty($solution['faqs'])) {
            $schemas[] = $this->seoService->faqSchema($solution['faqs']);
        }

        return view('pages.solution-detail', [
            'pageKey' => 'solution',
            'seo' => $this->seoService->build([
                'path' => $canonicalPath,
                'title' => "{$solution['title']} | Duno Kashmir",
                'description' => $solution['meta_description'],
                'og_image' => 'assets/images/'.$solution['image'],
                'og_image_alt' => $solution['alt'],
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Solutions', 'url' => '/solutions'],
                    ['label' => ucfirst($solution['slug']), 'url' => $canonicalPath],
                ],
                'schemas' => $schemas,
            ]),
            'solution' => $solution,
            'primaryProject' => $primaryProject,
            'relatedService' => $relatedService,
            'otherSolutions' => array_values(array_filter(
                $this->studioData->solutions(),
                fn (array $s): bool => $s['slug'] !== $slug
            )),
        ]);
    }

    public function work(Request $request): View
    {
        $categories = $this->studioData->categories();
        $validCategories = array_column($categories, 'id');
        $requestedCat = (string) $request->query('cat', 'all');
        $activeCategory = in_array($requestedCat, $validCategories, true) ? $requestedCat : 'all';

        $allProjects = $this->studioData->projects();
        $filteredProjects = array_values(array_filter(
            $allProjects,
            fn (array $project): bool => $activeCategory === 'all' || $project['category'] === $activeCategory
        ));

        $counts = [];
        foreach ($categories as $category) {
            $counts[$category['id']] = $category['id'] === 'all'
                ? count($allProjects)
                : count(array_filter($allProjects, fn (array $p): bool => $p['category'] === $category['id']));
        }

        return view('pages.work', [
            'pageKey' => 'work',
            'seo' => $this->seoService->build([
                'path' => '/work',
                'title' => 'Portfolio & Software Case Studies in Kashmir | Duno',
                'description' => 'Explore software systems engineered by Duno: StayOS Hotel PMS, BeetFlow CRM, Driyum & Al Barr e-commerce stores, and Frontier Mashaal PWA.',
                'og_image' => 'assets/images/duno-stayos-hotel-management-pms-kashmir.webp',
                'og_image_alt' => 'Duno portfolio of custom websites and software platforms built in Kashmir',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Work', 'url' => '/work'],
                ],
            ]),
            'categories' => $categories,
            'counts' => $counts,
            'activeCategory' => $activeCategory,
            'allProjects' => $allProjects,
            'projects' => $filteredProjects,
        ]);
    }

    public function project(string $slug): View
    {
        $project = $this->studioData->findProject($slug);
        if ($project === null) {
            abort(404);
        }

        $nextProject = $this->studioData->nextProject($slug);
        $canonicalPath = "/work/{$project['slug']}";
        $relatedServices = array_values(array_filter(
            $this->studioData->servicePages(),
            fn (array $s): bool => in_array($s['slug'], $project['related_services'] ?? [], true)
        ));

        return view('pages.project', [
            'pageKey' => 'project',
            'seo' => $this->seoService->build([
                'path' => $canonicalPath,
                'title' => "{$project['title']} — {$project['kind']} Case Study | Duno Kashmir",
                'description' => $project['intro'],
                'og_image' => 'assets/images/'.$project['image'],
                'og_image_alt' => $project['alt'] ?? $project['title'],
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Work', 'url' => '/work'],
                    ['label' => $project['title'], 'url' => $canonicalPath],
                ],
                'schemas' => [$this->seoService->projectSchema($project, $this->seoService->canonicalForPath($canonicalPath))],
            ]),
            'project' => $project,
            'categoryLabel' => $this->studioData->categoryLabel($project['category']),
            'nextProject' => $nextProject,
            'relatedServices' => $relatedServices,
        ]);
    }

    public function journal(Request $request): View
    {
        $tags = $this->studioData->postTags();
        $requestedTag = (string) $request->query('tag', 'All');
        $activeTag = in_array($requestedTag, $tags, true) ? $requestedTag : 'All';

        $allPosts = $this->studioData->posts();
        $filteredPosts = array_values(array_filter(
            $allPosts,
            fn (array $post): bool => $activeTag === 'All' || $post['tag'] === $activeTag
        ));

        return view('pages.journal', [
            'pageKey' => 'journal',
            'seo' => $this->seoService->build([
                'path' => '/journal',
                'title' => 'Web & Software Engineering Guides for Kashmir Businesses | Duno Insights',
                'description' => 'Practical guides on website pricing in Kashmir, Laravel software architecture, D2C e-commerce speed, and hotel PMS systems.',
                'og_image' => 'assets/images/duno-laravel-redis-software-architecture-kashmir.webp',
                'og_image_alt' => 'Duno technical guides on Laravel software and e-commerce in Kashmir',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Insights', 'url' => '/journal'],
                ],
            ]),
            'tags' => $tags,
            'activeTag' => $activeTag,
            'allPosts' => $allPosts,
            'posts' => $filteredPosts,
        ]);
    }

    public function post(string $slug): View
    {
        $post = $this->studioData->findPost($slug);
        if ($post === null) {
            abort(404);
        }

        $morePosts = array_slice(
            array_values(array_filter(
                $this->studioData->posts(),
                fn (array $item): bool => $item['slug'] !== $slug
            )),
            0,
            2
        );
        $canonicalPath = "/journal/{$post['slug']}";
        $author = $this->studioData->findTeamMember((string) ($post['author_slug'] ?? 'irfan-manzoor'));
        $relatedService = $this->studioData->findServicePage((string) ($post['related_service'] ?? ''));

        return view('pages.post', [
            'pageKey' => 'post',
            'seo' => $this->seoService->build([
                'path' => $canonicalPath,
                'title' => "{$post['title']} | Duno Kashmir",
                'description' => $post['excerpt'],
                'og_image' => 'assets/images/'.$post['image'],
                'og_image_alt' => $post['alt'] ?? $post['title'],
                'og_type' => 'article',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Insights', 'url' => '/journal'],
                    ['label' => $post['title'], 'url' => $canonicalPath],
                ],
                'schemas' => [$this->seoService->articleSchema($post, $this->seoService->canonicalForPath($canonicalPath))],
            ]),
            'post' => $post,
            'morePosts' => $morePosts,
            'author' => $author,
            'relatedService' => $relatedService,
        ]);
    }

    public function contact(Request $request): View
    {
        $planId = (string) $request->query('plan', '');
        $serviceParam = (string) $request->query('service', '');
        $modeParam = $request->query('mode') === 'managed' ? 'Build + 1 Year Support' : 'One-Time Build';

        $selectedPlan = $planId !== '' ? $this->studioData->findPlan($planId) : null;

        $preselectedNeeds = $selectedPlan['needs'] ?? match ($planId ?: $serviceParam) {
            'website', 'websites', 'website-development' => ['Custom Website'],
            'commerce-webapp', 'ecommerce', 'ecommerce-development' => ['E-Commerce Store', 'Web Application'],
            'saas-enterprise', 'software', 'software-development' => ['Custom Software / CRM', 'SaaS Product'],
            'web-application-development' => ['Web Application', 'SaaS Product'],
            'automation', 'business-automation' => ['Automation & AI'],
            'ui-ux-design' => ['UI/UX Design', 'Custom Website'],
            default => [],
        };

        $preselectedBudget = (string) ($selectedPlan['budget_match'] ?? '');

        $prefillMessage = $selectedPlan !== null
            ? "Interested in the {$selectedPlan['category_label']} — {$selectedPlan['name']} package ({$selectedPlan['price_std']}, {$modeParam}). Key requirements: "
            : '';

        return view('pages.contact', [
            'pageKey' => 'contact',
            'seo' => $this->seoService->build([
                'path' => '/contact',
                'title' => 'Start a Project — Contact Duno in Srinagar, Kashmir',
                'description' => 'Request a project quotation for custom website development, Laravel software, e-commerce storefronts, or SaaS engineering in Srinagar, Kashmir.',
                'og_image' => 'assets/images/duno-srinagar-engineering-contact.webp',
                'og_image_alt' => 'Contact Duno software engineers in Srinagar, Kashmir',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Contact', 'url' => '/contact'],
                ],
            ]),
            'showCta' => false,
            'needs' => $this->studioData->needs(),
            'budgets' => $this->studioData->budgets(),
            'timelines' => $this->studioData->timelines(),
            'preselectedNeeds' => $preselectedNeeds,
            'preselectedBudget' => $preselectedBudget,
            'prefillMessage' => $prefillMessage,
        ]);
    }

    public function privacy(): View
    {
        return view('pages.legal', [
            'pageKey' => 'legal',
            'seo' => $this->seoService->build([
                'path' => '/privacy-policy',
                'title' => 'Privacy Policy — Duno Software & Web Studio',
                'description' => 'How Duno handles project enquiry submissions, analytics preferences, and client confidentiality.',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
                ],
            ]),
            'eyebrow' => 'Legal & Confidentiality',
            'heading' => 'Privacy <em>Policy.</em>',
            'lead' => 'How project briefs, contact records, and technical logs submitted on Duno are stored and protected.',
            'sections' => [
                [
                    'title' => 'Information collected via project enquiries',
                    'body' => 'When you submit the Start a Project form or subscribe to engineering notes, we store the contact fields you voluntarily provide (name, email address, optional business name/phone, required services, scope range, timeline, and brief) strictly to evaluate and respond to your enquiry.',
                ],
                [
                    'title' => 'No unauthorized third-party sharing',
                    'body' => 'Project requirements, business concepts, and submitted contact details are never sold, rented, or distributed to third-party lead brokers or marketing networks.',
                ],
                [
                    'title' => 'Server logs & rate limiting',
                    'body' => 'Standard request metadata (IP address and browser user agent) is retained temporarily on form submissions for spam prevention and rate limiting.',
                ],
                [
                    'title' => 'Data updates or deletion requests',
                    'body' => 'If you would like a submitted enquiry updated or permanently removed from our records, submit a brief via the contact page referencing your previous email address.',
                ],
            ],
        ]);
    }

    public function terms(): View
    {
        return view('pages.legal', [
            'pageKey' => 'legal',
            'seo' => $this->seoService->build([
                'path' => '/terms',
                'title' => 'Terms of Service — Duno Software & Web Studio',
                'description' => 'Terms governing custom website development, software engineering engagements, code ownership, and website usage at Duno.',
                'breadcrumbs' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Terms of Service', 'url' => '/terms'],
                ],
            ]),
            'eyebrow' => 'Terms & Engagement',
            'heading' => 'Terms of <em>Service.</em>',
            'lead' => 'General engagement principles governing proposals, deliverables, and intellectual property across Duno projects.',
            'sections' => [
                [
                    'title' => 'Project scopes & quotations',
                    'body' => 'All technical timelines and commercial estimates published on this website are general scoping frameworks. Binding project fees, milestone schedules, and support windows are confirmed in writing inside each agreed statement of work.',
                ],
                [
                    'title' => 'Intellectual property & code handover',
                    'body' => 'Upon completion and full agreed settlement, custom application codebases and project deliverables developed specifically for your organization are handed over cleanly with full operational ownership.',
                ],
                [
                    'title' => 'Third-party integrations & hosting',
                    'body' => 'External services such as domain registrars, cloud hosting providers, payment gateways (e.g., Razorpay), SMS gateways, and third-party APIs remain governed by their respective provider terms and merchant KYC approvals.',
                ],
            ],
        ]);
    }
}

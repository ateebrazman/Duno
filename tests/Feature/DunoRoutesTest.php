<?php

namespace Tests\Feature;

use App\Mail\ProjectEnquirySubmitted;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use App\Services\StudioData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DunoRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_primary_and_dedicated_seo_pages_render_valid_metadata_and_json_ld(): void
    {
        $routes = [
            route('home') => 'Duno | Web &amp; Software Development Company in Kashmir',
            route('about') => 'About Duno | Custom Software Engineering Company in Srinagar, Kashmir',
            route('services') => 'Website, Software, SaaS &amp; E-Commerce Services in Kashmir | Duno',
            route('solutions') => 'Industry Software Solutions for Kashmir Businesses | Duno',
            route('work') => 'Portfolio &amp; Software Case Studies in Kashmir | Duno',
            route('journal') => 'Web &amp; Software Engineering Guides for Kashmir Businesses | Duno Insights',
            route('contact') => 'Start a Project — Contact Duno in Srinagar, Kashmir',
            route('legal.privacy') => 'Privacy Policy — Duno Software &amp; Web Studio',
            route('legal.terms') => 'Terms of Service — Duno Software &amp; Web Studio',
        ];

        foreach ($routes as $url => $expectedTitle) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee($expectedTitle, false);
            $response->assertSee('<link rel="canonical"', false);
            $response->assertSee('meta name="robots"', false);
            $response->assertSee('property="og:image"', false);
            $response->assertSee('rel="manifest"', false);
            $response->assertSee('application/ld+json', false);
            $response->assertSee('#organization', false);
            $response->assertDontSee('Fluxa');
            $response->assertDontSee('fluxa');
            $response->assertDontSee('Saastify');
            $response->assertDontSee('saastify');
            $response->assertDontSee('Lisbon');
            $response->assertDontSee('Duna');
            $response->assertDontSee('DUNA');
            $response->assertDontSee('duna');
        }
    }

    public function test_service_solution_team_project_and_insight_detail_routes_resolve(): void
    {
        $studioData = app(StudioData::class);

        $this->assertCount(6, $studioData->servicePages());
        foreach ($studioData->servicePages() as $svc) {
            $this->get(route('services.show', $svc['slug']))
                ->assertStatus(200)
                ->assertSee($svc['title'], false)
                ->assertSee('"@type":"Service"', false);
        }

        $this->assertCount(4, $studioData->solutions());
        foreach ($studioData->solutions() as $solution) {
            $this->get(route('solutions.show', $solution['slug']))
                ->assertStatus(200)
                ->assertSee($solution['title'], false);
        }

        $this->assertCount(2, $studioData->team());
        foreach ($studioData->team() as $member) {
            $this->get(route('team.show', $member['slug']))
                ->assertStatus(200)
                ->assertSee($member['name'], false)
                ->assertSee('"@type":"Person"', false);
        }

        $this->assertCount(6, $studioData->projects());
        foreach ($studioData->projects() as $project) {
            $this->get(route('work.show', $project['slug']))
                ->assertStatus(200)
                ->assertSee($project['title'], false)
                ->assertSee('BreadcrumbList', false);
        }

        $this->assertCount(6, $studioData->posts());
        foreach ($studioData->posts() as $post) {
            $this->get(route('journal.show', $post['slug']))
                ->assertStatus(200)
                ->assertSee($post['title'], false)
                ->assertSee('"@type":"BlogPosting"', false);
        }
    }

    public function test_seo_logo_favicons_robots_sitemap_and_redirects_work(): void
    {
        foreach ([
            'assets/brand/duno-logo.svg',
            'assets/brand/duno-logo.png',
            'assets/brand/duno-logo-dark.png',
            'assets/brand/duno-logo-light.png',
            'assets/brand/duno-icon.png',
            'assets/brand/duno-social-cover.jpg',
            'favicon.ico',
            'favicon.svg',
            'favicon-32x32.png',
            'favicon-48x48.png',
            'favicon-96x96.png',
            'favicon-192x192.png',
            'favicon-512x512.png',
            'apple-touch-icon.png',
            'site.webmanifest',
        ] as $asset) {
            $this->assertFileExists(public_path($asset), "Missing public brand/favicon asset: {$asset}");
        }

        $robots = $this->get(route('robots'));
        $robots->assertStatus(200);
        $robots->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $robots->assertSee('User-agent: OAI-SearchBot', false);
        $robots->assertSee('User-agent: Googlebot', false);
        $robots->assertSee('User-agent: GPTBot', false);
        $robots->assertSee('Disallow: /', false);
        $robots->assertSee('Sitemap:', false);

        $sitemap = $this->get(route('sitemap'));
        $sitemap->assertStatus(200);
        $sitemap->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $sitemap->assertSee('<image:image>', false);
        $sitemap->assertSee(route('work.show', 'stayos'), false);
        $sitemap->assertSee(route('services.show', 'ecommerce-development'), false);
        $sitemap->assertSee(route('solutions.show', 'hospitality'), false);
        $sitemap->assertSee(route('team.show', 'ateeb-ramzan'), false);

        $this->get('/blog')->assertStatus(301)->assertRedirect(route('journal'));
        $this->get('/blog/how-website-development-cost-is-scoped-in-kashmir')
            ->assertStatus(301)
            ->assertRedirect(route('journal.show', 'how-website-development-cost-is-scoped-in-kashmir'));
        $this->get('/Work/StayOS')->assertStatus(301)->assertRedirect('/work/stayos');

        $this->get('/nonexistent-route')
            ->assertStatus(404)
            ->assertSee('noindex, nofollow', false);
    }

    public function test_staging_environment_forces_noindex_and_disallows_crawlers(): void
    {
        Config::set('seo.indexable', false);

        $this->get(route('robots'))
            ->assertStatus(200)
            ->assertSee("User-agent: *\nDisallow: /", false);

        $res = $this->get(route('home'));
        $res->assertStatus(200);
        $res->assertSee('content="noindex, nofollow"', false);
        $res->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_contact_enquiry_validates_persists_notifies_and_blocks_honeypot(): void
    {
        Mail::fake();
        Config::set('duno.contact.notification_email', 'team@duno.example');

        $this->postJson(route('contact.store'), [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'needs', 'message']);

        $this->postJson(route('contact.store'), [
            'name' => 'Bot Sender',
            'email' => 'bot@example.com',
            'needs' => ['Custom Website'],
            'message' => 'This automated bot filled the hidden honeypot input field.',
            'website_url' => 'https://spam.example',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['website_url']);

        $this->postJson(route('contact.store'), [
            'name' => 'Aadil Shah',
            'email' => 'aadil@kashmirventures.example',
            'phone' => '+91 90000 00000',
            'company' => 'Kashmir Goods',
            'needs' => ['E-Commerce Store', 'Web Application'],
            'budget' => '₹75k – ₹2L',
            'timeline' => '1 – 3 months',
            'message' => 'Looking to launch a custom Laravel storefront with variant pricing and courier tracking.',
        ])
            ->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'firstName' => 'Aadil',
                'email' => 'aadil@kashmirventures.example',
            ]);

        $this->assertDatabaseHas(Enquiry::class, [
            'name' => 'Aadil Shah',
            'email' => 'aadil@kashmirventures.example',
            'company' => 'Kashmir Goods',
            'timeline' => '1 – 3 months',
        ]);

        Mail::assertSent(ProjectEnquirySubmitted::class, function (ProjectEnquirySubmitted $mail): bool {
            return $mail->hasTo('team@duno.example')
                && $mail->enquiry->name === 'Aadil Shah';
        });
    }

    public function test_newsletter_subscription_validates_and_persists(): void
    {
        $this->postJson(route('newsletter.store'), ['email' => 'not-an-email'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        $this->postJson(route('newsletter.store'), ['email' => 'engineer@example.com'])
            ->assertStatus(200)
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas(NewsletterSubscriber::class, [
            'email' => 'engineer@example.com',
        ]);
    }
}

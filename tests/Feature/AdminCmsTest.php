<?php

namespace Tests\Feature;

use App\Models\CmsPackage;
use App\Models\CmsService;
use App\Models\Enquiry;
use App\Models\JournalPost;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\CmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Studio Admin',
            'email' => 'studio-admin@duno.test',
            'role' => 'admin',
            'password' => Hash::make('secret-pass-2026'),
        ]);
    }

    public function test_admin_routes_require_authentication_and_block_non_admins(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/projects')->assertRedirect(route('login'));

        $login = $this->get('/login');
        $login->assertStatus(200);
        $login->assertSee('Sign in to Studio', false);
        $login->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $regular = User::factory()->create(['role' => 'user']);
        $this->actingAs($regular)->get('/admin')->assertStatus(403);

        $robots = $this->get('/robots.txt');
        $robots->assertSee('Disallow: /admin', false);
        $robots->assertSee('Disallow: /login', false);
    }

    public function test_admin_login_dashboard_and_full_cms_crud_reflect_on_public_site(): void
    {
        $this->seed(CmsSeeder::class);
        $admin = $this->createAdmin();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors(['email']);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'secret-pass-2026',
        ])->assertRedirect(route('admin.dashboard'));

        $dash = $this->get(route('admin.dashboard'));
        $dash->assertStatus(200);
        $dash->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $dash->assertSee('Studio', false);

        // 1. Project CRUD + image upload -> reflects immediately on /work & /work/{slug} & /sitemap.xml
        $upload = UploadedFile::fake()->image('kashmir-wms.webp', 1200, 900);
        $this->post(route('admin.projects.store'), [
            'title' => 'Chinar Warehouse Suite',
            'slug' => 'chinar-warehouse-suite',
            'client' => 'Chinar Logistics',
            'industry' => 'Supply Chain & Retail',
            'kind' => 'Inventory WMS',
            'category' => 'software',
            'year' => 2026,
            'intro' => 'Custom warehouse inventory and dispatch suite for Kashmir Valley distribution.',
            'challenge' => 'Dispatch hubs lacked synchronized barcode and batch stock counts.',
            'approach' => 'Built a Laravel + MySQL + Redis dispatch platform with printable challans.',
            'features_text' => "Batch lot tracking\nDispatch challans\nRole permissions",
            'stack_text' => 'Laravel 13, MySQL, Redis, Vite',
            'role_text' => 'Backend, Frontend UI',
            'image_file' => $upload,
            'is_published' => '1',
            'is_featured' => '1',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.projects.index'));

        $createdProject = Project::query()->where('slug', 'chinar-warehouse-suite')->firstOrFail();
        $this->assertFileExists(public_path('assets/images/'.$createdProject->image));

        $this->get(route('work'))->assertStatus(200)->assertSee('Chinar Warehouse Suite', false);
        $this->get(route('work.show', 'chinar-warehouse-suite'))
            ->assertStatus(200)
            ->assertSee('Batch lot tracking', false);
        $this->get(route('sitemap'))
            ->assertStatus(200)
            ->assertSee(route('work.show', 'chinar-warehouse-suite'), false);

        // Update & cleanup uploaded file + record
        $this->put(route('admin.projects.update', $createdProject), [
            'title' => 'Chinar WMS v2',
            'slug' => 'chinar-warehouse-suite',
            'client' => 'Chinar Logistics',
            'industry' => 'Supply Chain',
            'kind' => 'Inventory WMS',
            'category' => 'software',
            'year' => 2026,
            'intro' => 'Updated warehouse dispatch platform.',
            'challenge' => 'Sync issue.',
            'approach' => 'Laravel dispatch.',
            'image_select' => $createdProject->image,
            'is_published' => '1',
        ])->assertRedirect(route('admin.projects.index'));

        $this->get(route('work'))->assertSee('Chinar WMS v2', false);

        $uploadedFilePath = public_path('assets/images/'.$createdProject->image);
        $this->delete(route('admin.projects.destroy', $createdProject))
            ->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseMissing('projects', ['slug' => 'chinar-warehouse-suite']);
        if (is_file($uploadedFilePath)) {
            @unlink($uploadedFilePath);
        }

        // 2. Package tier CRUD reflects on /services
        $this->post(route('admin.packages.store'), [
            'category_id' => 'static',
            'slug' => 'static-micro-site',
            'tier' => 'Tier 00 · Micro',
            'name' => 'Micro Launch Page',
            'desc' => 'Focused campaign launch micro-page.',
            'price_std' => '₹11,999',
            'price_mng' => '₹11,999',
            'period_std' => '+ zero hidden fees',
            'period_mng' => '+ ₹799/mo maintenance',
            'delivery' => '2–3 Days',
            'scope' => '1 Custom Section Page',
            'budget_match' => '₹15k – ₹35k',
            'cta' => 'Launch Micro Page',
            'needs' => ['Custom Website'],
            'features_text' => "Fast responsive layout\nWhatsApp enquiry link",
            'is_published' => '1',
            'sort_order' => 99,
        ])->assertRedirect(route('admin.packages.index', ['cat' => 'static']));

        $pkg = CmsPackage::query()->where('slug', 'static-micro-site')->firstOrFail();
        $this->get(route('services'))->assertSee('Micro Launch Page', false);
        $this->delete(route('admin.packages.destroy', $pkg));

        // 3. Journal Post CRUD reflects on /journal/{slug}
        $this->post(route('admin.posts.store'), [
            'title' => 'Scaling Laravel Queues Safely in Production',
            'slug' => 'scaling-laravel-queues-safely',
            'tag' => 'Architecture',
            'date' => '2026-12-28',
            'read' => 4,
            'author_slug' => 'irfan-manzoor',
            'excerpt' => 'Practical notes on Redis workers and supervisor retries.',
            'body_text' => "First architecture paragraph.\n\nSecond implementation paragraph.",
            'image_select' => 'duno-laravel-redis-software-architecture-kashmir.webp',
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $post = JournalPost::query()->where('slug', 'scaling-laravel-queues-safely')->firstOrFail();
        $this->get(route('journal.show', 'scaling-laravel-queues-safely'))
            ->assertStatus(200)
            ->assertSee('Second implementation paragraph.', false);
        $this->delete(route('admin.posts.destroy', $post));

        // 4. Service edit & Enquiry triage
        $svc = CmsService::query()->firstOrFail();
        $this->get(route('admin.services.edit', $svc))->assertStatus(200);

        $enq = Enquiry::query()->create([
            'name' => 'Bilal Dar',
            'email' => 'bilal@example.test',
            'needs' => ['Custom Website'],
            'message' => 'Testing enquiry triage inside studio console.',
        ]);

        $this->patch(route('admin.enquiries.update', $enq), [
            'status' => 'reviewed',
            'admin_note' => 'Call scheduled for tomorrow.',
        ])->assertRedirect(route('admin.enquiries.index'));

        $this->assertDatabaseHas('enquiries', [
            'id' => $enq->id,
            'status' => 'reviewed',
            'admin_note' => 'Call scheduled for tomorrow.',
        ]);
    }
}

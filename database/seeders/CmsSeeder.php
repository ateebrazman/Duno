<?php

namespace Database\Seeders;

use App\Models\CmsPackage;
use App\Models\CmsService;
use App\Models\JournalPost;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = (string) config('duno.admin.email', 'admin@duno.studio');
        $adminName = (string) config('duno.admin.name', 'Duno Studio Admin');
        $adminPassword = (string) config('duno.admin.password', 'duno-studio-2026');

        User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => $adminName,
                'role' => 'admin',
                'password' => Hash::make($adminPassword),
                'email_verified_at' => now(),
            ]
        );

        if (! Project::query()->exists()) {
            $projects = json_decode((string) file_get_contents(resource_path('data/projects.json')), true, 512, JSON_THROW_ON_ERROR);
            foreach (array_values($projects) as $idx => $item) {
                Project::query()->updateOrCreate(
                    ['slug' => $item['slug']],
                    [
                        'title' => $item['title'],
                        'client' => $item['client'],
                        'industry' => $item['industry'],
                        'kind' => $item['kind'],
                        'category' => $item['category'],
                        'year' => (int) ($item['year'] ?? 2026),
                        'image' => $item['image'],
                        'alt' => $item['alt'] ?? null,
                        'extra' => $item['extra'] ?? null,
                        'extra_alt' => $item['extra_alt'] ?? null,
                        'live_url' => $item['live_url'] ?? null,
                        'live_status' => $item['live_status'] ?? null,
                        'related_services' => $item['related_services'] ?? [],
                        'role' => $item['role'] ?? [],
                        'stack' => $item['stack'] ?? [],
                        'intro' => $item['intro'],
                        'challenge' => $item['challenge'],
                        'approach' => $item['approach'],
                        'features' => $item['features'] ?? [],
                        'results' => $item['results'] ?? [],
                        'highlight' => $item['highlight'] ?? null,
                        'is_published' => true,
                        'is_featured' => $idx < 3,
                        'sort_order' => $idx + 1,
                    ]
                );
            }
        }

        if (! CmsService::query()->exists()) {
            $services = json_decode((string) file_get_contents(resource_path('data/services.json')), true, 512, JSON_THROW_ON_ERROR);
            foreach (array_values($services) as $idx => $svc) {
                CmsService::query()->updateOrCreate(
                    ['service_key' => $svc['id']],
                    [
                        'no' => $svc['no'],
                        'slug' => $svc['slug'],
                        'title' => $svc['title'],
                        'short' => $svc['short'],
                        'body' => $svc['body'],
                        'image' => $svc['image'],
                        'alt' => $svc['alt'] ?? null,
                        'items' => $svc['items'] ?? [],
                        'is_published' => true,
                        'sort_order' => $idx + 1,
                    ]
                );
            }
        }

        if (! JournalPost::query()->exists()) {
            $posts = json_decode((string) file_get_contents(resource_path('data/journal.json')), true, 512, JSON_THROW_ON_ERROR);
            foreach (array_values($posts) as $idx => $post) {
                JournalPost::query()->updateOrCreate(
                    ['slug' => $post['slug']],
                    [
                        'tag' => $post['tag'],
                        'date' => $post['date'],
                        'updated_at_display' => $post['updated_at'] ?? $post['date'],
                        'read' => (int) ($post['read'] ?? 4),
                        'author_slug' => $post['author_slug'] ?? 'irfan-manzoor',
                        'author_name' => $post['author_name'] ?? 'Irfan Manzoor',
                        'image' => $post['image'],
                        'alt' => $post['alt'] ?? null,
                        'related_service' => $post['related_service'] ?? null,
                        'title' => $post['title'],
                        'excerpt' => $post['excerpt'],
                        'body' => $post['body'] ?? [],
                        'is_published' => true,
                        'sort_order' => $idx + 1,
                    ]
                );
            }
        }

        if (! CmsPackage::query()->exists()) {
            $categories = json_decode((string) file_get_contents(resource_path('data/packages.json')), true, 512, JSON_THROW_ON_ERROR);
            $sort = 1;
            foreach ($categories as $cat) {
                foreach ($cat['plans'] ?? [] as $plan) {
                    CmsPackage::query()->updateOrCreate(
                        ['slug' => $plan['id']],
                        [
                            'category_id' => $cat['id'],
                            'category_label' => $cat['label'],
                            'category_short_label' => $cat['short_label'] ?? $cat['label'],
                            'category_description' => $cat['description'] ?? '',
                            'tier' => $plan['tier'],
                            'name' => $plan['name'],
                            'desc' => $plan['desc'],
                            'price_std' => $plan['price_std'],
                            'price_mng' => $plan['price_mng'],
                            'period_std' => $plan['period_std'],
                            'period_mng' => $plan['period_mng'],
                            'delivery' => $plan['delivery'],
                            'scope' => $plan['scope'],
                            'budget_match' => $plan['budget_match'] ?? '₹35k – ₹75k',
                            'needs' => $plan['needs'] ?? ['Custom Website'],
                            'featured' => (bool) ($plan['featured'] ?? false),
                            'cta' => $plan['cta'],
                            'features' => $plan['features'] ?? [],
                            'is_published' => true,
                            'sort_order' => $sort++,
                        ]
                    );
                }
            }
        }

        DB::table('cms_meta')->updateOrInsert(
            ['key' => 'cms_seeded'],
            ['value' => now()->toIso8601String(), 'created_at' => now(), 'updated_at' => now()]
        );
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('role', 32)->default('user')->after('email');
            });
        }

        if (! Schema::hasColumn('enquiries', 'status')) {
            Schema::table('enquiries', function (Blueprint $table): void {
                $table->string('status', 32)->default('new')->after('message');
                $table->text('admin_note')->nullable()->after('status');
            });
        }

        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 140)->unique();
            $table->string('title', 160);
            $table->string('client', 160);
            $table->string('industry', 160);
            $table->string('kind', 120);
            $table->string('category', 60)->default('software');
            $table->unsignedSmallInteger('year')->default(2026);
            $table->string('image', 255);
            $table->string('alt', 255)->nullable();
            $table->string('extra', 255)->nullable();
            $table->string('extra_alt', 255)->nullable();
            $table->string('live_url', 255)->nullable();
            $table->string('live_status', 255)->nullable();
            $table->json('related_services')->nullable();
            $table->json('role')->nullable();
            $table->json('stack')->nullable();
            $table->text('intro');
            $table->text('challenge');
            $table->text('approach');
            $table->json('features')->nullable();
            $table->json('results')->nullable();
            $table->json('highlight')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('cms_services', function (Blueprint $table): void {
            $table->id();
            $table->string('service_key', 80)->unique();
            $table->string('no', 16);
            $table->string('slug', 120)->unique();
            $table->string('title', 160);
            $table->text('short');
            $table->text('body');
            $table->string('image', 255);
            $table->string('alt', 255)->nullable();
            $table->json('items')->nullable();
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('journal_posts', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->string('tag', 80);
            $table->string('date', 32);
            $table->string('updated_at_display', 32)->nullable();
            $table->unsignedSmallInteger('read')->default(4);
            $table->string('author_slug', 100)->default('irfan-manzoor');
            $table->string('author_name', 120)->default('Irfan Manzoor');
            $table->string('image', 255);
            $table->string('alt', 255)->nullable();
            $table->string('related_service', 120)->nullable();
            $table->string('title', 200);
            $table->text('excerpt');
            $table->json('body');
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('cms_meta', function (Blueprint $table): void {
            $table->string('key', 100)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('cms_packages', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('category_id', 60);
            $table->string('category_label', 100);
            $table->string('category_short_label', 60)->nullable();
            $table->text('category_description')->nullable();
            $table->string('tier', 100);
            $table->string('name', 160);
            $table->text('desc');
            $table->string('price_std', 60);
            $table->string('price_mng', 60);
            $table->string('period_std', 100);
            $table->string('period_mng', 100);
            $table->string('delivery', 80);
            $table->string('scope', 120);
            $table->string('budget_match', 60);
            $table->json('needs')->nullable();
            $table->boolean('featured')->default(false);
            $table->string('cta', 80);
            $table->json('features')->nullable();
            $table->boolean('is_published')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_packages');
        Schema::dropIfExists('cms_meta');
        Schema::dropIfExists('journal_posts');
        Schema::dropIfExists('cms_services');
        Schema::dropIfExists('projects');

        if (Schema::hasColumn('enquiries', 'status')) {
            Schema::table('enquiries', function (Blueprint $table): void {
                $table->dropColumn(['status', 'admin_note']);
            });
        }

        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->dropColumn('role');
            });
        }
    }
};

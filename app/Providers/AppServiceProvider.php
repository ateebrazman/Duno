<?php

namespace App\Providers;

use App\Services\SeoService;
use App\Services\StudioData;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(StudioData::class);
        $this->app->singleton(SeoService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(StudioData $studioData): void
    {
        RateLimiter::for('contact-enquiry', function (Request $request): Limit {
            return Limit::perMinute(10)->by($request->ip() ?: 'contact');
        });

        RateLimiter::for('newsletter-subscribe', function (Request $request): Limit {
            return Limit::perMinute(15)->by($request->ip() ?: 'newsletter');
        });

        RateLimiter::for('admin-login', function (Request $request): Limit {
            return Limit::perMinute(5)->by(($request->input('email') ?: '').'|'.($request->ip() ?: 'login'));
        });

        View::share([
            'studio' => $studioData->studio(),
            'navItems' => $studioData->nav(),
            'workCategories' => $studioData->categories(),
            'menuProjects' => $studioData->projects(),
            'footerSolutions' => $studioData->solutions(),
        ]);
    }
}

<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryAdminController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/team/{slug}', [PageController::class, 'teamMember'])->name('team.show');

Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/{slug}', [PageController::class, 'serviceDetail'])->name('services.show');

Route::get('/solutions', [PageController::class, 'solutions'])->name('solutions');
Route::get('/solutions/{slug}', [PageController::class, 'solutionDetail'])->name('solutions.show');

Route::get('/work', [PageController::class, 'work'])->name('work');
Route::get('/work/{slug}', [PageController::class, 'project'])->name('work.show');

Route::get('/journal', [PageController::class, 'journal'])->name('journal');
Route::get('/journal/{slug}', [PageController::class, 'post'])->name('journal.show');
Route::permanentRedirect('/blog', '/journal');
Route::get('/blog/{slug}', static fn (string $slug): RedirectResponse => redirect()->route('journal.show', ['slug' => $slug], 301));

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('legal.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('legal.terms');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [RobotsController::class, 'index'])->name('robots');

Route::post('/contact', [EnquiryController::class, 'storeContact'])
    ->middleware('throttle:contact-enquiry')
    ->name('contact.store');

Route::post('/newsletter', [EnquiryController::class, 'storeNewsletter'])
    ->middleware('throttle:newsletter-subscribe')
    ->name('newsletter.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:admin-login')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::resource('posts', PostController::class)->except(['show']);
    Route::resource('packages', PackageController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);

    Route::get('/enquiries', [EnquiryAdminController::class, 'index'])->name('enquiries.index');
    Route::patch('/enquiries/{enquiry}', [EnquiryAdminController::class, 'update'])->name('enquiries.update');
    Route::delete('/enquiries/{enquiry}', [EnquiryAdminController::class, 'destroy'])->name('enquiries.destroy');
    Route::delete('/subscribers/{subscriber}', [EnquiryAdminController::class, 'destroySubscriber'])->name('subscribers.destroy');
});

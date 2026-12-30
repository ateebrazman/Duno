<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPackage;
use App\Models\CmsService;
use App\Models\Enquiry;
use App\Models\JournalPost;
use App\Models\NewsletterSubscriber;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('pages.admin.dashboard', [
            'pageKey' => 'dashboard',
            'metrics' => [
                'projects' => Project::query()->count(),
                'publishedProjects' => Project::query()->where('is_published', true)->count(),
                'packages' => CmsPackage::query()->count(),
                'posts' => JournalPost::query()->count(),
                'services' => CmsService::query()->count(),
                'enquiriesNew' => Enquiry::query()->where('status', 'new')->count(),
                'enquiriesTotal' => Enquiry::query()->count(),
                'subscribers' => NewsletterSubscriber::query()->count(),
            ],
            'recentEnquiries' => Enquiry::query()->latest()->take(6)->get(),
            'recentProjects' => Project::query()->orderBy('sort_order')->orderByDesc('id')->take(4)->get(),
        ]);
    }
}

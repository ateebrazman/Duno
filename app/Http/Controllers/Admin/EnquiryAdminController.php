<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnquiryAdminController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $query = Enquiry::query()->latest();

        if ($status !== 'all' && in_array($status, ['new', 'reviewed', 'archived'], true)) {
            $query->where('status', $status);
        }

        return view('pages.admin.enquiries.index', [
            'pageKey' => 'enquiries',
            'enquiries' => $query->get(),
            'activeStatus' => $status,
            'counts' => [
                'all' => Enquiry::query()->count(),
                'new' => Enquiry::query()->where('status', 'new')->count(),
                'reviewed' => Enquiry::query()->where('status', 'reviewed')->count(),
                'archived' => Enquiry::query()->where('status', 'archived')->count(),
            ],
            'subscribers' => NewsletterSubscriber::query()->latest()->get(),
        ]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['new', 'reviewed', 'archived'])],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $enquiry->update($validated);

        return redirect()
            ->route('admin.enquiries.index')
            ->with('status', "Enquiry from {$enquiry->name} updated.");
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $name = $enquiry->name;
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('status', "Removed enquiry from {$name}.");
    }

    public function destroySubscriber(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $email = $subscriber->email;
        $subscriber->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('status', "Removed newsletter subscriber {$email}.");
    }
}

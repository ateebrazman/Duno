<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactEnquiryRequest;
use App\Http\Requests\NewsletterSubscribeRequest;
use App\Mail\ProjectEnquirySubmitted;
use App\Models\Enquiry;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnquiryController extends Controller
{
    public function storeContact(ContactEnquiryRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $firstName = explode(' ', trim($validated['name']))[0] ?: 'friend';

        $enquiry = new Enquiry([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'needs' => $validated['needs'],
            'budget' => $validated['budget'] ?? null,
            'timeline' => $validated['timeline'] ?? null,
            'message' => $validated['message'],
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        try {
            $enquiry->save();
        } catch (\Throwable $exception) {
            Log::warning('Database save failed for Duno enquiry; storing fallback log.', [
                'email' => $validated['email'],
                'error' => $exception->getMessage(),
            ]);
        }

        $notifyTo = config('duno.contact.notification_email');
        if (is_string($notifyTo) && filter_var($notifyTo, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($notifyTo)->send(new ProjectEnquirySubmitted($enquiry));
            } catch (\Throwable $exception) {
                Log::warning('Failed to send Duno enquiry notification email.', [
                    'enquiry_id' => $enquiry->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'firstName' => $firstName,
                'email' => $validated['email'],
                'enquiryId' => $enquiry->id,
            ]);
        }

        return back()->with('contact_done', [
            'firstName' => $firstName,
            'email' => $validated['email'],
        ]);
    }

    public function storeNewsletter(NewsletterSubscribeRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        try {
            NewsletterSubscriber::query()->firstOrCreate(
                ['email' => strtolower(trim($validated['email']))],
                ['ip_address' => $request->ip()]
            );
        } catch (\Throwable $exception) {
            Log::warning('Database save failed for newsletter subscription.', [
                'email' => $validated['email'],
                'error' => $exception->getMessage(),
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'email' => $validated['email'],
            ]);
        }

        return back()->with('newsletter_done', true);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactEnquiryRequest;
use App\Mail\ContactEnquiryNotification;
use App\Models\ContactEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display the Contact Us page.
     */
    public function index(): View
    {
        return view('pages.contact');
    }

    /**
     * Store an inbound contact enquiry.
     */
    public function store(ContactEnquiryRequest $request): RedirectResponse|JsonResponse
    {
        // Double-check honeypot for bot submissions
        if ($request->filled('hp_verification')) {
            return back()->with('error', 'Spam detected.');
        }

        $validated = $request->validated();
        $validated['ip_address'] = $request->ip();

        $enquiry = ContactEnquiry::create([
            'name' => strip_tags($validated['name']),
            'company' => !empty($validated['company']) ? strip_tags($validated['company']) : null,
            'email' => filter_var($validated['email'], FILTER_SANITIZE_EMAIL),
            'phone' => !empty($validated['phone']) ? strip_tags($validated['phone']) : null,
            'subject' => !empty($validated['subject']) ? strip_tags($validated['subject']) : null,
            'message' => strip_tags($validated['message']),
            'ip_address' => $validated['ip_address'],
            'status' => 'new',
        ]);

        // Attempt sending notification email gracefully
        try {
            $recipient = config('jeevit.contact_email', 'info@jeevitintl.com');
            if (!empty($recipient)) {
                Mail::to($recipient)->send(new ContactEnquiryNotification($enquiry));
            }
        } catch (\Throwable $e) {
            Log::error('Failed sending contact enquiry notification email: ' . $e->getMessage(), [
                'enquiry_id' => $enquiry->id,
            ]);
            // Do not break the user experience; database record is safely preserved!
        }

        $successMessage = 'Thank you for contacting Jeevit International! Your message has been received, and our logistics team will respond promptly.';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
            ]);
        }

        return redirect()->route('contact')->with('success', $successMessage);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\QuoteSubmissionRequest;
use App\Mail\QuoteRequestNotification;
use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class QuoteController extends Controller
{
    /**
     * Store an inbound freight quotation request.
     */
    public function store(QuoteSubmissionRequest $request): RedirectResponse|JsonResponse
    {
        // Double-check honeypot for bot submissions
        if ($request->filled('hp_verification')) {
            return back()->with('error', 'Spam detected.');
        }

        $validated = $request->validated();

        $quote = QuoteRequest::create([
            'name' => strip_tags($validated['name']),
            'company' => !empty($validated['company']) ? strip_tags($validated['company']) : null,
            'email' => filter_var($validated['email'], FILTER_SANITIZE_EMAIL),
            'phone' => strip_tags($validated['phone']),
            'service' => !empty($validated['service']) ? strip_tags($validated['service']) : null,
            'shipment_from' => !empty($validated['shipment_from']) ? strip_tags($validated['shipment_from']) : null,
            'shipment_to' => !empty($validated['shipment_to']) ? strip_tags($validated['shipment_to']) : null,
            'message' => !empty($validated['message']) ? strip_tags($validated['message']) : null,
            'ip_address' => $request->ip(),
            'status' => 'new',
        ]);

        // Attempt sending notification email gracefully
        try {
            $recipient = config('jeevit.contact_email', 'info@jeevitintl.com');
            if (!empty($recipient)) {
                Mail::to($recipient)->send(new QuoteRequestNotification($quote));
            }
        } catch (\Throwable $e) {
            Log::error('Failed sending freight quote notification email: ' . $e->getMessage(), [
                'quote_id' => $quote->id,
            ]);
            // Do not break user experience; database record is safely preserved!
        }

        $successMessage = 'Thank you! Your freight quote request has been recorded. Our logistics team will review your specifications and contact you shortly with competitive shipping rates.';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
            ]);
        }

        return back()->with('quote_success', $successMessage);
    }
}

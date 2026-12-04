<?php

namespace Tests\Feature;

use App\Mail\ContactEnquiryNotification;
use App\Mail\QuoteRequestNotification;
use App\Models\ContactEnquiry;
use App\Models\QuoteRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnquiryFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test valid contact form submission stores record and dispatches email.
     */
    public function test_contact_form_valid_submission_creates_database_record_and_redirects(): void
    {
        Mail::fake();

        $formData = [
            'name' => 'Kirit Bhai',
            'company' => 'Gujarat Trading Corp',
            'email' => 'kirit.test@example.com',
            'phone' => '+91 98240 12345',
            'subject' => 'Export Inquiry for Mundra',
            'message' => 'We need customs clearance and ocean container booking for our merchandise.',
            'hp_verification' => '',
        ];

        $response = $this->post(route('contact.store'), $formData);

        $response->assertRedirect(route('contact'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_enquiries', [
            'name' => 'Kirit Bhai',
            'email' => 'kirit.test@example.com',
            'company' => 'Gujarat Trading Corp',
            'status' => 'new',
        ]);

        Mail::assertSent(ContactEnquiryNotification::class, function ($mail) use ($formData) {
            return $mail->hasTo(config('jeevit.contact_email')) &&
                   $mail->enquiry->email === $formData['email'];
        });
    }

    /**
     * Test that invalid email in contact form is rejected.
     */
    public function test_contact_form_invalid_email_is_rejected(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Test User',
            'email' => 'not-a-valid-email',
            'message' => 'Inquiry message details here.',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('contact_enquiries', 0);
    }

    /**
     * Test required fields for contact form.
     */
    public function test_contact_form_required_fields_are_validated(): void
    {
        $response = $this->post(route('contact.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contact_enquiries', 0);
    }

    /**
     * Test honeypot detects bot in contact form.
     */
    public function test_contact_form_honeypot_rejects_spam(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Spam Bot',
            'email' => 'bot@spammer.com',
            'message' => 'Spam link here',
            'hp_verification' => 'I am a bot fill',
        ]);

        $response->assertSessionHasErrors(['hp_verification']);
        $this->assertDatabaseCount('contact_enquiries', 0);
    }

    /**
     * Test valid quote request submission creates database record.
     */
    public function test_quote_form_valid_submission_creates_database_record(): void
    {
        Mail::fake();

        $quoteData = [
            'name' => 'Amit Sharma',
            'company' => 'Apex Machinery Ltd',
            'email' => 'amit@apexmachinery.com',
            'phone' => '+91 98240 77220',
            'service' => 'Ocean Freight',
            'shipment_from' => 'Mundra Port, Gujarat',
            'shipment_to' => 'Jebel Ali Port, UAE',
            'message' => '2 x 40ft High Cube containers needed for machinery equipment.',
            'hp_verification' => '',
        ];

        $response = $this->post(route('quote.store'), $quoteData);

        $response->assertSessionHas('quote_success');

        $this->assertDatabaseHas('quote_requests', [
            'name' => 'Amit Sharma',
            'company' => 'Apex Machinery Ltd',
            'email' => 'amit@apexmachinery.com',
            'phone' => '+91 98240 77220',
            'service' => 'Ocean Freight',
            'status' => 'new',
        ]);

        Mail::assertSent(QuoteRequestNotification::class, function ($mail) use ($quoteData) {
            return $mail->hasTo(config('jeevit.contact_email')) &&
                   $mail->quote->email === $quoteData['email'];
        });
    }

    /**
     * Test required fields for quote form.
     */
    public function test_quote_form_required_fields_are_validated(): void
    {
        $response = $this->post(route('quote.store'), []);

        $response->assertSessionHasErrors(['name', 'email', 'phone']);
        $this->assertDatabaseCount('quote_requests', 0);
    }

    /**
     * Test quote form rejects spam honeypot.
     */
    public function test_quote_form_honeypot_rejects_spam(): void
    {
        $response = $this->post(route('quote.store'), [
            'name' => 'Spam User',
            'email' => 'spam@test.com',
            'phone' => '+91 99999 99999',
            'hp_verification' => 'Spam content injected',
        ]);

        $response->assertSessionHasErrors(['hp_verification']);
        $this->assertDatabaseCount('quote_requests', 0);
    }
}

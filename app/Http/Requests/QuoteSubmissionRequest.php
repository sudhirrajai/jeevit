<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuoteSubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:5', 'max:50'],
            'service' => ['nullable', 'string', 'max:100'],
            'shipment_from' => ['nullable', 'string', 'max:150'],
            'shipment_to' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:5000'],
            'hp_verification' => ['nullable', 'max:0'], // Honeypot field must be empty
        ];
    }

    /**
     * Custom error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please provide your full name.',
            'name.min' => 'Your name must contain at least 2 characters.',
            'email.required' => 'A valid business or contact email is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please provide a valid phone or WhatsApp number.',
            'phone.min' => 'Please provide a complete contact number.',
            'hp_verification.max' => 'Spam submission detected.',
        ];
    }
}

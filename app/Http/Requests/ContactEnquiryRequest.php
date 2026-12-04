<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactEnquiryRequest extends FormRequest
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
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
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
            'email.required' => 'A valid email address is required so we can reply to you.',
            'email.email' => 'Please enter a valid email address (e.g. name@company.com).',
            'message.required' => 'Please write a message describing your logistics inquiry.',
            'message.min' => 'Your message must be at least 5 characters long.',
            'hp_verification.max' => 'Spam submission detected.',
        ];
    }
}

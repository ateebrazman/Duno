<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:120'],
            'needs' => ['required', 'array', 'min:1'],
            'needs.*' => ['string', 'max:60'],
            'budget' => ['nullable', 'string', 'max:60'],
            'timeline' => ['nullable', 'string', 'max:60'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
            'website_url' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Tell us your name.',
            'name.min' => 'Tell us your name.',
            'email.required' => 'Enter an email address like name@company.com.',
            'email.email' => 'Enter an email address like name@company.com.',
            'needs.required' => 'Pick at least one service you need.',
            'needs.min' => 'Pick at least one service you need.',
            'message.required' => 'Please share a brief note about the project (10+ characters).',
            'message.min' => 'Please share a brief note about the project (10+ characters).',
            'website_url.max' => 'Automated submission detected.',
        ];
    }
}

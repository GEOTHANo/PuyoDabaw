<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Public booking request by renter
    }

    public function rules(): array
    {
        return [
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'renter_name' => ['required', 'string', 'max:150'],
            'renter_email' => ['required', 'email', 'max:255'],
            'renter_phone' => ['nullable', 'string', 'max:30'],
            'renter_facebook_url' => ['nullable', 'url', 'max:255'],
            'renter_id_document' => ['required', 'file', 'mimes:pdf,jpeg,jpg,png', 'max:10240'],
            'agreement_accepted' => ['required', 'accepted'],
            'guest_count' => ['required', 'integer', 'min:1'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'renter_id_document.required' => 'Please upload a valid government or school ID to complete your reservation request.',
            'renter_id_document.mimes' => 'The ID must be a PDF, JPG, or PNG file.',
            'renter_id_document.max' => 'The ID file may not be larger than 10 MB.',
            'agreement_accepted.accepted' => 'You must agree to the Damage, Loss & Property Responsibility agreement to submit a reservation request.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Renter confirming check-out for their authorized booking
    }

    public function rules(): array
    {
        return [
            'confirmed' => ['required', 'accepted'],
            'refund_method' => ['required', Rule::in(Booking::REFUND_METHODS)],
            'refund_account_name' => ['required', 'string', 'max:150'],
            'refund_account_number' => ['required', 'string', 'max:50', 'regex:/^[0-9+\-\s()]+$/'],
            'refund_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'confirmed.accepted' => 'Please confirm that you have checked out of the unit.',
            'refund_method.required' => 'Please choose where the security deposit refund should be sent.',
            'refund_account_name.required' => 'Please enter the account name for the refund.',
            'refund_account_number.required' => 'Please enter the GCash, Maya, or bank account number for the refund.',
            'refund_account_number.regex' => 'The account number may only contain numbers, spaces, dashes and parentheses.',
            'refund_notes.max' => 'Notes may not be longer than 500 characters.',
        ];
    }
}

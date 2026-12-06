<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Renter submitting payment for their authorized booking
    }

    public function rules(): array
    {
        return [
            'manager_payment_method_id' => ['required', 'integer', 'exists:manager_payment_methods,id'],
            'provider_transaction_id' => ['nullable', 'string', 'max:100'],
            'receipt' => ['required', 'file', 'mimes:jpeg,png,jpg,pdf,webp', 'max:5120'],
        ];
    }
}

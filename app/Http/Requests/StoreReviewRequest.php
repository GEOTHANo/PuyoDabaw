<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Please choose a star rating before submitting.',
            'rating.min' => 'Please choose at least 1 star.',
            'rating.max' => 'Please choose no more than 5 stars.',
            'description.max' => 'Reviews may not be longer than 2000 characters.',
        ];
    }
}

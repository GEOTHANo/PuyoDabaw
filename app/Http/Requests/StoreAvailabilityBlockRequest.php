<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAvailabilityBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        $unit = $this->route('unit');
        $user = $this->user();

        if (! $user) {
            return false;
        }

        if ($user->isSuperadmin()) {
            return true;
        }

        return $user->isManager() && $unit && $unit->manager_id === $user->id;
    }

    public function rules(): array
    {
        return [
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'reason' => ['nullable', 'string', 'max:255'],
        ];
    }
}

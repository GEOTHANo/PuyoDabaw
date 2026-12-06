<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isSuperadmin();
    }

    public function rules(): array
    {
        $unitTypeId = $this->route('unit_type')?->id;

        return [
            'type_name' => ['required', 'string', 'max:100', 'unique:unit_types,type_name,'.$unitTypeId],
            'description' => ['nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}

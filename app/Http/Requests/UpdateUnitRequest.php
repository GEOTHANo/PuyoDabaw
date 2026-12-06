<?php

namespace App\Http\Requests;

use App\Models\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (! $this->has('amenities')) {
            $this->merge(['amenities' => []]);
        }

        if (is_null($this->beds) && $this->route('unit')) {
            $this->merge(['beds' => $this->route('unit')->beds]);
        }
    }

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
            'unit_name' => ['required', 'string', 'max:200'],
            'unit_type_id' => ['required', 'integer', 'exists:unit_types,id'],
            'description' => ['nullable', 'string'],
            'amenities' => ['array'],
            'amenities.*' => ['string', Rule::in(array_keys(Unit::AMENITIES))],
            'custom_amenities' => ['nullable', 'string', 'max:1000'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'barangay' => ['nullable', 'string', 'max:100'],
            'nearby_landmark' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'map_place_id' => ['nullable', 'string', 'max:255'],
            'location_notes' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'bedrooms' => ['required', 'integer', 'min:0', 'max:50'],
            'beds' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'check_in_time' => ['required', 'string', 'regex:/^([01][0-9]|2[0-3]):[0-5][0-9]$/'],
            'check_out_time' => ['required', 'string', 'regex:/^([01][0-9]|2[0-3]):[0-5][0-9]$/'],
            'cleaning_fee' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'security_deposit' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'extra_guest_fee' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'status' => ['required', 'in:draft,active,inactive,maintenance'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'province' => 'region / province',
            'nearby_landmark' => 'nearby landmark',
            'beds' => 'number of beds',
            'check_in_time' => 'check-in time',
            'check_out_time' => 'check-out time',
            'custom_amenities' => 'other amenities',
            'security_deposit' => 'security deposit',
            'extra_guest_fee' => 'extra guest fee',
        ];
    }
}

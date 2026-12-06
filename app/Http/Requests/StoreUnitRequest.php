<?php

namespace App\Http\Requests;

use App\Models\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUnitRequest extends FormRequest
{
    public const TIME_PATTERN = '/^([01][0-9]|2[0-3]):[0-5][0-9]$/';

    public function authorize(): bool
    {
        return $this->user() && ($this->user()->isManager() || $this->user()->isSuperadmin());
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
            'province' => ['required', 'string', 'max:100'],
            'barangay' => ['required', 'string', 'max:100'],
            'nearby_landmark' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'map_place_id' => ['nullable', 'string', 'max:255'],
            'location_notes' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'bedrooms' => ['required', 'integer', 'min:0', 'max:50'],
            'beds' => ['required', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'check_in_time' => ['required', 'string', 'regex:'.self::TIME_PATTERN],
            'check_out_time' => ['required', 'string', 'regex:'.self::TIME_PATTERN],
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

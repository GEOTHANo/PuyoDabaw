<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Unit extends Model
{
    use HasFactory;

    /**
     * Amenities a manager can attach to a listing.
     *
     * @var array<string, array{label: string, icon: string}>
     */
    public const AMENITIES = [
        'wifi' => ['label' => 'Wi-Fi', 'icon' => 'fa-wifi'],
        'air_conditioning' => ['label' => 'Air conditioning', 'icon' => 'fa-snowflake'],
        'swimming_pool' => ['label' => 'Swimming pool', 'icon' => 'fa-water'],
        'kitchen' => ['label' => 'Kitchen', 'icon' => 'fa-utensils'],
        'parking' => ['label' => 'Parking', 'icon' => 'fa-car'],
        'television' => ['label' => 'Television', 'icon' => 'fa-tv'],
        'refrigerator' => ['label' => 'Refrigerator', 'icon' => 'fa-temperature-low'],
        'hot_shower' => ['label' => 'Hot shower', 'icon' => 'fa-shower'],
        'outdoor_area' => ['label' => 'Outdoor area', 'icon' => 'fa-sun'],
        'pet_friendly' => ['label' => 'Pet-friendly', 'icon' => 'fa-paw'],
    ];

    public const DEFAULT_CHECK_IN_TIME = '14:00';

    public const DEFAULT_CHECK_OUT_TIME = '12:00';

    protected $table = 'units';

    protected $attributes = [
        'beds' => 1,
        'check_in_time' => self::DEFAULT_CHECK_IN_TIME,
        'check_out_time' => self::DEFAULT_CHECK_OUT_TIME,
    ];

    protected $fillable = [
        'manager_id',
        'unit_type_id',
        'unit_name',
        'description',
        'amenities',
        'custom_amenities',
        'address',
        'city',
        'province',
        'barangay',
        'nearby_landmark',
        'latitude',
        'longitude',
        'map_place_id',
        'location_notes',
        'capacity',
        'bedrooms',
        'beds',
        'bathrooms',
        'price_per_night',
        'check_in_time',
        'check_out_time',
        'cleaning_fee',
        'security_deposit',
        'extra_guest_fee',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'capacity' => 'integer',
            'bedrooms' => 'integer',
            'beds' => 'integer',
            'bathrooms' => 'float',
            'price_per_night' => 'float',
            'cleaning_fee' => 'float',
            'security_deposit' => 'float',
            'extra_guest_fee' => 'float',
            'amenities' => 'array',
        ];
    }

    /**
     * @return list<string>
     */
    public function selectedAmenities(): array
    {
        return array_values(array_intersect(array_keys(self::AMENITIES), $this->amenities ?? []));
    }

    public function getCheckInTimeLabelAttribute(): string
    {
        return Carbon::parse($this->check_in_time ?? self::DEFAULT_CHECK_IN_TIME)->format('g:i A');
    }

    public function getCheckOutTimeLabelAttribute(): string
    {
        return Carbon::parse($this->check_out_time ?? self::DEFAULT_CHECK_OUT_TIME)->format('g:i A');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function unitType(): BelongsTo
    {
        return $this->belongsTo(UnitType::class, 'unit_type_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(UnitImage::class, 'unit_id')->orderBy('sort_order')->orderBy('id');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(UnitImage::class, 'unit_id')->where('is_primary', true);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'unit_id');
    }

    public function availabilityBlocks(): HasMany
    {
        return $this->hasMany(UnitAvailabilityBlock::class, 'unit_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'unit_id')->orderBy('created_at', 'desc');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Check if the unit is available for the given dates.
     * Check-out date is exclusive.
     */
    public function isAvailableForDates(string $checkIn, string $checkOut, ?int $ignoreBookingId = null): bool
    {
        $checkInDate = Carbon::parse($checkIn)->toDateString();
        $checkOutDate = Carbon::parse($checkOut)->toDateString();

        // 1. Check for overlapping bookings that are active holds or confirmed
        // Active hold statuses: pending_review, approved_pending_payment, payment_under_review, confirmed
        $conflictingBooking = $this->bookings()
            ->whereNotIn('booking_status', ['rejected', 'cancelled'])
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->where(function ($query) use ($checkInDate, $checkOutDate) {
                // Overlap condition: check_in < new_checkout AND check_out > new_checkin
                $query->where('check_in_date', '<', $checkOutDate)
                    ->where('check_out_date', '>', $checkInDate);
            })
            ->exists();

        if ($conflictingBooking) {
            return false;
        }

        // 2. Check for overlapping availability blocks (maintenance or personal use)
        $conflictingBlock = $this->availabilityBlocks()
            ->where(function ($query) use ($checkInDate, $checkOutDate) {
                $query->where('start_date', '<', $checkOutDate)
                    ->where('end_date', '>', $checkInDate);
            })
            ->exists();

        return ! $conflictingBlock;
    }

    public function calculateTotalPrice(int $nightCount, int $guestCount = 1): float
    {
        $extraGuests = max(0, $guestCount - $this->capacity);
        $extraGuestCharges = $extraGuests * (float) ($this->extra_guest_fee ?? 0);

        return round(($nightCount * $this->price_per_night) + $this->cleaning_fee + $extraGuestCharges, 2);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $primary = $this->images->firstWhere('is_primary', true) ?? $this->images->first();
        if ($primary) {
            return $primary->url;
        }

        return 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80';
    }
}

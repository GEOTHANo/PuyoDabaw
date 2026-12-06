<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'booking_reference',
        'unit_id',
        'renter_name',
        'renter_email',
        'renter_phone',
        'renter_facebook_url',
        'renter_id_path',
        'renter_id_original_name',
        'renter_id_verified_at',
        'renter_id_verified_by',
        'agreement_accepted',
        'agreement_accepted_at',
        'agreement_version',
        'guest_count',
        'check_in_date',
        'check_out_date',
        'night_count',
        'nightly_rate',
        'cleaning_fee',
        'total_amount',
        'security_deposit',
        'security_deposit_status',
        'security_deposit_deduction',
        'security_deposit_returned',
        'security_deposit_notes',
        'security_deposit_released_at',
        'security_deposit_released_by',
        'checkout_confirmed_at',
        'refund_method',
        'refund_account_name',
        'refund_account_number',
        'refund_notes',
        'booking_status',
        'payment_status',
        'special_requests',
        'unit_code',
        'access_instructions',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'agreement_accepted_at' => 'datetime',
            'renter_id_verified_at' => 'datetime',
            'nightly_rate' => 'decimal:2',
            'cleaning_fee' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'security_deposit_deduction' => 'decimal:2',
            'security_deposit_returned' => 'decimal:2',
            'security_deposit_released_at' => 'datetime',
            'checkout_confirmed_at' => 'datetime',
            'agreement_accepted' => 'boolean',
            'unit_code' => 'encrypted',
            'access_instructions' => 'encrypted',
            'renter_phone' => 'encrypted',
            'special_requests' => 'encrypted',
            'renter_id_path' => 'encrypted',
            'renter_id_original_name' => 'encrypted',
            'refund_account_number' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            if (empty($booking->qr_login_token)) {
                $booking->qr_login_token = static::generateQrLoginToken();
            }
        });
    }

    public const STATUS_PENDING_REVIEW = 'pending_review';

    public const STATUS_APPROVED_PENDING_PAYMENT = 'approved_pending_payment';

    public const STATUS_PAYMENT_UNDER_REVIEW = 'payment_under_review';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_COMPLETED = 'completed';

    public const PAYMENT_STATUS_UNPAID = 'unpaid';

    public const PAYMENT_STATUS_PENDING_VERIFICATION = 'pending_verification';

    public const PAYMENT_STATUS_PAID = 'paid';

    public const PAYMENT_STATUS_FAILED = 'failed';

    public const PAYMENT_STATUS_REFUNDED = 'refunded';

    public const PAYMENT_STATUS_PARTIALLY_REFUNDED = 'partially_refunded';

    /**
     * The unit does not collect a security deposit.
     */
    public const DEPOSIT_STATUS_NOT_REQUIRED = 'not_required';

    /**
     * The deposit is part of the total due but has not been paid yet.
     */
    public const DEPOSIT_STATUS_DUE = 'due';

    /**
     * The deposit was paid and is currently held by the manager.
     */
    public const DEPOSIT_STATUS_HELD = 'held';

    /**
     * The deposit was returned to the renter in full.
     */
    public const DEPOSIT_STATUS_RELEASED = 'released';

    /**
     * Part of the deposit was deducted for damage and the rest was returned.
     */
    public const DEPOSIT_STATUS_PARTIALLY_RELEASED = 'partially_released';

    /**
     * The whole deposit was deducted for damage.
     */
    public const DEPOSIT_STATUS_FORFEITED = 'forfeited';

    /**
     * Refund destinations a renter can choose from.
     *
     * @var array<int, string>
     */
    public const REFUND_METHODS = [
        'gcash',
        'maya',
        'bank',
    ];

    /**
     * Deposit states that mean the manager has already settled the money.
     *
     * @var array<int, string>
     */
    public const SETTLED_DEPOSIT_STATUSES = [
        self::DEPOSIT_STATUS_RELEASED,
        self::DEPOSIT_STATUS_PARTIALLY_RELEASED,
        self::DEPOSIT_STATUS_FORFEITED,
    ];

    /**
     * Booking statuses that hold or occupy the unit.
     *
     * @var array<int, string>
     */
    public const OCCUPYING_STATUSES = [
        self::STATUS_PENDING_REVIEW,
        self::STATUS_APPROVED_PENDING_PAYMENT,
        self::STATUS_PAYMENT_UNDER_REVIEW,
        self::STATUS_CONFIRMED,
        self::STATUS_COMPLETED,
    ];

    /**
     * Version of the renter Damage, Loss & Property Responsibility agreement.
     * Bump this whenever the agreement wording changes.
     */
    public const AGREEMENT_VERSION = '1.1';

    public static function generateReference(): string
    {
        do {
            $reference = 'BK-'.strtoupper(Str::random(8));
        } while (static::where('booking_reference', $reference)->exists());

        return $reference;
    }

    public static function generateQrLoginToken(): string
    {
        return Str::random(48);
    }

    /**
     * URL encoded inside the renter's Quick Access QR code.
     * Visiting it logs the renter straight into this reservation.
     */
    public function qrLoginUrl(): string
    {
        if (empty($this->qr_login_token)) {
            $this->forceFill(['qr_login_token' => static::generateQrLoginToken()])->save();
        }

        return route('bookings.access.qr', ['token' => $this->qr_login_token]);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    /**
     * Other active reservations made by the same renter on the same unit.
     * Used to visually link back-to-back stays that belong to one guest.
     *
     * @return Collection<int, Booking>
     */
    public function siblingBookings(): Collection
    {
        if (! $this->unit_id || ! $this->renter_email) {
            return new Collection;
        }

        return static::query()
            ->where('unit_id', $this->unit_id)
            ->where('renter_email', $this->renter_email)
            ->whereIn('booking_status', self::OCCUPYING_STATUSES)
            ->whereKeyNot($this->getKey())
            ->orderBy('check_in_date')
            ->get();
    }

    public function hasSiblingBookings(): bool
    {
        return $this->siblingBookings()->isNotEmpty();
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function renterIdVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'renter_id_verified_by');
    }

    public function securityDepositReleaser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'security_deposit_released_by');
    }

    /**
     * Whether the renter accepted the damage/loss responsibility agreement.
     */
    public function hasAcceptedAgreement(): bool
    {
        return (bool) $this->agreement_accepted && $this->agreement_accepted_at !== null;
    }

    /**
     * Whether the manager has reviewed and verified the renter's uploaded ID.
     */
    public function isRenterIdVerified(): bool
    {
        return $this->renter_id_verified_at !== null;
    }

    /**
     * Whether this booking carries a refundable security deposit.
     */
    public function hasSecurityDeposit(): bool
    {
        return (float) $this->security_deposit > 0;
    }

    /**
     * The full amount the renter owes: reservation cost plus the refundable deposit.
     */
    public function totalDueAmount(): float
    {
        return round((float) $this->total_amount + (float) $this->security_deposit, 2);
    }

    /**
     * The deposit amount that is still in the manager's custody.
     */
    public function securityDepositBalance(): float
    {
        if (! $this->hasSecurityDeposit()) {
            return 0.0;
        }

        return max(0.0, round((float) $this->security_deposit - (float) $this->security_deposit_deduction, 2));
    }

    /**
     * Whether the renter has confirmed that they finished their stay.
     */
    public function hasCheckedOut(): bool
    {
        return $this->checkout_confirmed_at !== null;
    }

    /**
     * Whether the manager has already settled the deposit for this stay.
     */
    public function isSecurityDepositSettled(): bool
    {
        return in_array($this->security_deposit_status, self::SETTLED_DEPOSIT_STATUSES, true);
    }

    /**
     * The refund account number with everything but the last four digits hidden.
     */
    public function maskedRefundAccountNumber(): string
    {
        $number = (string) ($this->refund_account_number ?? '');

        if ($number === '') {
            return '';
        }

        $digits = preg_replace('/\D/', '', $number) ?? '';
        $lastFour = substr($digits, -4);

        if (strlen($digits) <= 4) {
            return str_repeat('•', max(0, strlen($digits) - 1)).$lastFour;
        }

        return str_repeat('•', min(9, strlen($digits) - 4)).$lastFour;
    }

    /**
     * A human readable label for the refund destination.
     */
    public function refundMethodLabel(): string
    {
        return match ($this->refund_method) {
            'gcash' => 'GCash',
            'maya' => 'Maya',
            'bank' => 'Bank Transfer',
            default => 'Not specified',
        };
    }

    public function accessCodes(): HasMany
    {
        return $this->hasMany(BookingAccessCode::class, 'booking_id');
    }

    public function latestAccessCode(): HasOne
    {
        return $this->hasOne(BookingAccessCode::class, 'booking_id')->latestOfMany();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'booking_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(BookingStatusHistory::class, 'booking_id')->orderBy('created_at', 'desc');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'booking_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(BookingMessage::class, 'booking_id')->orderBy('id');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(BookingMessage::class, 'booking_id')->latestOfMany();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'booking_id');
    }

    /**
     * Check if transition to a new status is allowed
     */
    public function canTransitionTo(string $newStatus): bool
    {
        $allowedTransitions = [
            self::STATUS_PENDING_REVIEW => [
                self::STATUS_APPROVED_PENDING_PAYMENT,
                self::STATUS_REJECTED,
                self::STATUS_CANCELLED,
            ],
            self::STATUS_APPROVED_PENDING_PAYMENT => [
                self::STATUS_PAYMENT_UNDER_REVIEW,
                self::STATUS_CONFIRMED,
                self::STATUS_CANCELLED,
                self::STATUS_REJECTED,
            ],
            self::STATUS_PAYMENT_UNDER_REVIEW => [
                self::STATUS_CONFIRMED,
                self::STATUS_APPROVED_PENDING_PAYMENT, // If payment proof rejected, can re-try
                self::STATUS_CANCELLED,
            ],
            self::STATUS_CONFIRMED => [
                self::STATUS_COMPLETED,
                self::STATUS_CANCELLED,
            ],
            self::STATUS_REJECTED => [],
            self::STATUS_CANCELLED => [],
            self::STATUS_COMPLETED => [],
        ];

        return in_array($newStatus, $allowedTransitions[$this->booking_status] ?? []);
    }
}

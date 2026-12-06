<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'booking_id',
        'manager_payment_method_id',
        'payment_reference',
        'provider_transaction_id',
        'payment_method',
        'amount',
        'payment_status',
        'receipt_path',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'verified_at' => 'datetime',
            'receipt_path' => 'encrypted',
        ];
    }

    public const STATUS_PENDING = 'pending';

    public const STATUS_SUBMITTED = 'submitted';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_REFUNDED = 'refunded';

    public static function generateReference(): string
    {
        do {
            $ref = 'PAY-'.strtoupper(Str::random(10));
        } while (static::where('payment_reference', $ref)->exists());

        return $ref;
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function managerPaymentMethod(): BelongsTo
    {
        return $this->belongsTo(ManagerPaymentMethod::class, 'manager_payment_method_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getReceiptUrlAttribute(): ?string
    {
        if ($this->receipt_path) {
            return asset('storage/'.$this->receipt_path);
        }

        return null;
    }
}

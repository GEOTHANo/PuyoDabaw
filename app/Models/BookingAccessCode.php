<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingAccessCode extends Model
{
    use HasFactory;

    protected $table = 'booking_access_codes';

    protected $fillable = [
        'booking_id',
        'code_hash',
        'purpose',
        'expires_at',
        'used_at',
        'attempt_count',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
            'attempt_count' => 'integer',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isValid(): bool
    {
        return ! $this->used_at && ! $this->isExpired() && $this->attempt_count < 5;
    }

    public function verifyCode(string $code): bool
    {
        $calculatedHash = hash('sha256', trim($code));

        return hash_equals($this->code_hash, $calculatedHash);
    }

    /**
     * Generate and hash a secure access code, invalidating previous codes.
     */
    public static function createForBooking(Booking $booking, string $purpose = 'booking_access', int $expiresInMinutes = 60): array
    {
        // Invalidate previous active codes for this booking
        static::where('booking_id', $booking->id)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        // Generate 6-digit random code
        $plainCode = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $codeHash = hash('sha256', $plainCode);

        $record = static::create([
            'booking_id' => $booking->id,
            'code_hash' => $codeHash,
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes($expiresInMinutes),
            'attempt_count' => 0,
        ]);

        return [
            'record' => $record,
            'plaintext' => $plainCode,
        ];
    }
}

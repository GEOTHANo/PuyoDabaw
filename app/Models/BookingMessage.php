<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingMessage extends Model
{
    use HasFactory;

    protected $table = 'booking_messages';

    public const SENDER_RENTER = 'renter';

    public const SENDER_MANAGER = 'manager';

    protected $fillable = [
        'booking_id',
        'sender_type',
        'sender_user_id',
        'sender_name',
        'body',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'body' => 'encrypted',
            'sender_name' => 'encrypted',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    public function isFromRenter(): bool
    {
        return $this->sender_type === self::SENDER_RENTER;
    }

    public function isFromManager(): bool
    {
        return $this->sender_type === self::SENDER_MANAGER;
    }

    /**
     * Messages that have not yet been read by the given viewer type.
     */
    public function scopeUnreadFor(Builder $query, string $viewerType): Builder
    {
        $counterpart = $viewerType === self::SENDER_MANAGER
            ? self::SENDER_RENTER
            : self::SENDER_MANAGER;

        return $query->where('sender_type', $counterpart)->whereNull('read_at');
    }
}

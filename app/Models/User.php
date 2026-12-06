<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Number of consecutive failed sign-in attempts before a manager account locks.
     */
    public const MAX_FAILED_LOGIN_ATTEMPTS = 5;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'failed_login_attempts',
        'locked_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'email_verification_expires_at' => 'datetime',
            'email_verification_sent_at' => 'datetime',
            'locked_at' => 'datetime',
        ];
    }

    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isLocked(): bool
    {
        return $this->locked_at !== null;
    }

    /**
     * Record a failed sign-in attempt and lock the manager once the limit is reached.
     *
     * @return bool True when this attempt triggered a lock.
     */
    public function registerFailedLoginAttempt(): bool
    {
        if ($this->isSuperadmin() || $this->isLocked()) {
            return false;
        }

        $this->increment('failed_login_attempts');
        $this->refresh();

        if ($this->failed_login_attempts >= self::MAX_FAILED_LOGIN_ATTEMPTS) {
            $this->forceFill([
                'failed_login_attempts' => self::MAX_FAILED_LOGIN_ATTEMPTS,
                'locked_at' => now(),
            ])->save();

            return true;
        }

        return false;
    }

    /**
     * Clear the failed-attempt counter after a successful sign-in.
     */
    public function resetFailedLoginAttempts(): void
    {
        if ((int) $this->failed_login_attempts !== 0) {
            $this->forceFill(['failed_login_attempts' => 0])->save();
        }
    }

    public function lockAccount(): void
    {
        $this->forceFill([
            'failed_login_attempts' => self::MAX_FAILED_LOGIN_ATTEMPTS,
            'locked_at' => now(),
        ])->save();
    }

    public function unlockAccount(): void
    {
        $this->forceFill([
            'failed_login_attempts' => 0,
            'locked_at' => null,
        ])->save();
    }

    /**
     * Remaining attempts before the account locks.
     */
    public function remainingLoginAttempts(): int
    {
        return max(0, self::MAX_FAILED_LOGIN_ATTEMPTS - (int) $this->failed_login_attempts);
    }

    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function managerProfile(): HasOne
    {
        return $this->hasOne(ManagerProfile::class, 'user_id');
    }

    public function managedUnits(): HasMany
    {
        return $this->hasMany(Unit::class, 'manager_id');
    }

    public function managerPaymentMethods(): HasMany
    {
        return $this->hasMany(ManagerPaymentMethod::class, 'manager_id');
    }

    public function approvedBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'approved_by');
    }

    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }

    public function availabilityBlocks(): HasMany
    {
        return $this->hasMany(UnitAvailabilityBlock::class, 'created_by');
    }

    public function supportConversations(): HasMany
    {
        return $this->hasMany(SupportConversation::class, 'user_id');
    }
}

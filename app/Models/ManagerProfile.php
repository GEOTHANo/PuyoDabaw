<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManagerProfile extends Model
{
    use HasFactory;

    protected $table = 'manager_profiles';

    protected $fillable = [
        'user_id',
        'business_name',
        'contact_number',
        'facebook_url',
        'business_email',
        'avatar_path',
        'credential_document_path',
        'verification_status',
    ];

    protected function casts(): array
    {
        return [
            'avatar_path' => 'encrypted',
            'credential_document_path' => 'encrypted',
        ];
    }

    /**
     * Publicly accessible URL of the manager's profile image, if set.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        if (str_starts_with($this->avatar_path, 'http')) {
            return $this->avatar_path;
        }

        return asset('storage/'.$this->avatar_path);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function isPending(): bool
    {
        return $this->verification_status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->verification_status === 'rejected';
    }
}

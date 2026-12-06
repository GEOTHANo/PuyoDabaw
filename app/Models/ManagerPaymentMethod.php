<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManagerPaymentMethod extends Model
{
    use HasFactory;

    protected $table = 'manager_payment_methods';

    protected $fillable = [
        'manager_id',
        'method_name',
        'account_name',
        'account_number',
        'qr_code_path',
        'instructions',
        'status',
    ];

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'manager_payment_method_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function getQrCodeUrlAttribute(): ?string
    {
        if ($this->qr_code_path) {
            return asset('storage/'.$this->qr_code_path);
        }

        return null;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportMessage extends Model
{
    public const SENDER_MANAGER = 'manager';

    public const SENDER_ADMIN = 'admin';

    protected $fillable = [
        'support_conversation_id',
        'sender_type',
        'sender_user_id',
        'sender_name',
        'body',
        'attachment_path',
        'attachment_name',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'body' => 'encrypted',
            'sender_name' => 'encrypted',
            'attachment_name' => 'encrypted',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(SupportConversation::class, 'support_conversation_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    public function isFromManager(): bool
    {
        return $this->sender_type === self::SENDER_MANAGER;
    }

    public function isFromAdmin(): bool
    {
        return $this->sender_type === self::SENDER_ADMIN;
    }

    /**
     * Messages that have not yet been read by the given viewer type.
     */
    public function scopeUnreadFor(Builder $query, string $viewerType): Builder
    {
        $counterpart = $viewerType === self::SENDER_ADMIN
            ? self::SENDER_MANAGER
            : self::SENDER_ADMIN;

        return $query->where('sender_type', $counterpart)->whereNull('read_at');
    }
}

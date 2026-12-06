<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SupportConversation extends Model
{
    public const STATUS_OPEN = 'open';

    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'user_id',
        'locked_account_email',
        'alias',
        'access_token',
        'is_locked',
        'status',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'is_locked' => 'boolean',
            'last_message_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportMessage::class, 'support_conversation_id')->orderBy('id');
    }

    /**
     * A unique, random alias used to anonymise locked-account conversations.
     */
    public static function generateAlias(): string
    {
        do {
            $alias = 'LOCKED_'.strtoupper(Str::random(6));
        } while (static::where('alias', $alias)->exists());

        return $alias;
    }

    public static function generateAccessToken(): string
    {
        return Str::random(64);
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    /**
     * The label shown in the superadmin inbox.
     */
    public function displayLabel(): string
    {
        if ($this->is_locked) {
            return $this->alias;
        }

        return $this->user?->name ?? $this->alias;
    }

    /**
     * How many messages from the counterpart are still unread for this viewer.
     */
    public function unreadCountFor(string $viewer): int
    {
        return $this->messages()->unreadFor($viewer)->count();
    }

    /**
     * Count messages from the manager that the superadmin has not read yet.
     */
    public function unreadForAdmin(): int
    {
        return $this->messages()->unreadFor(SupportMessage::SENDER_ADMIN)->count();
    }

    public function lastMessage(): ?SupportMessage
    {
        return $this->messages()->reorder()->latest('id')->first();
    }
}

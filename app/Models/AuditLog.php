<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public const EVENT_LOGIN_SUCCESS = 'login_success';

    public const EVENT_LOGIN_FAILED = 'login_failed';

    public const EVENT_LOGIN_BLOCKED = 'login_blocked';

    public const EVENT_UNIT_CREATED = 'unit_created';

    public const EVENT_UNIT_STATUS_CHANGED = 'unit_status_changed';

    public const EVENT_UNIT_DELETED = 'unit_deleted';

    public const EVENT_ACCOUNT_LOCKED = 'account_locked';

    public const EVENT_ACCOUNT_UNLOCKED = 'account_unlocked';

    /**
     * Every event type this audit trail understands.
     *
     * @var array<int, string>
     */
    public const EVENTS = [
        self::EVENT_LOGIN_SUCCESS,
        self::EVENT_LOGIN_FAILED,
        self::EVENT_LOGIN_BLOCKED,
        self::EVENT_UNIT_CREATED,
        self::EVENT_UNIT_STATUS_CHANGED,
        self::EVENT_UNIT_DELETED,
        self::EVENT_ACCOUNT_LOCKED,
        self::EVENT_ACCOUNT_UNLOCKED,
    ];

    protected $fillable = [
        'user_id',
        'actor_email',
        'event',
        'description',
        'subject_type',
        'subject_id',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * The manager account this log entry belongs to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeOfEvent(Builder $query, string $event): Builder
    {
        return $query->where('event', $event);
    }

    /**
     * Human readable labels for every event type.
     *
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::EVENT_LOGIN_SUCCESS => 'Login Success',
            self::EVENT_LOGIN_FAILED => 'Login Failed',
            self::EVENT_LOGIN_BLOCKED => 'Login Blocked',
            self::EVENT_UNIT_CREATED => 'Unit Created',
            self::EVENT_UNIT_STATUS_CHANGED => 'Unit Status Changed',
            self::EVENT_UNIT_DELETED => 'Unit Deleted',
            self::EVENT_ACCOUNT_LOCKED => 'Account Locked',
            self::EVENT_ACCOUNT_UNLOCKED => 'Account Unlocked',
        ];
    }

    public function eventLabel(): string
    {
        return self::labels()[$this->event]
            ?? ucwords(str_replace('_', ' ', (string) $this->event));
    }

    public function eventIcon(): string
    {
        return match ($this->event) {
            self::EVENT_LOGIN_SUCCESS => 'fa-right-to-bracket',
            self::EVENT_LOGIN_FAILED => 'fa-user-lock',
            self::EVENT_LOGIN_BLOCKED => 'fa-ban',
            self::EVENT_UNIT_CREATED => 'fa-house-circle-check',
            self::EVENT_UNIT_STATUS_CHANGED => 'fa-toggle-on',
            self::EVENT_UNIT_DELETED => 'fa-trash-can',
            self::EVENT_ACCOUNT_LOCKED => 'fa-lock',
            self::EVENT_ACCOUNT_UNLOCKED => 'fa-lock-open',
            default => 'fa-circle-info',
        };
    }

    public function eventBadgeClasses(): string
    {
        return match ($this->event) {
            self::EVENT_LOGIN_SUCCESS => 'bg-emerald-950 text-emerald-400 border-emerald-800',
            self::EVENT_LOGIN_FAILED => 'bg-rose-950 text-rose-400 border-rose-800',
            self::EVENT_LOGIN_BLOCKED => 'bg-rose-950 text-rose-400 border-rose-800',
            self::EVENT_UNIT_CREATED => 'bg-sky-950 text-sky-400 border-sky-800',
            self::EVENT_UNIT_STATUS_CHANGED => 'bg-amber-950 text-amber-400 border-amber-800',
            self::EVENT_UNIT_DELETED => 'bg-slate-800 text-slate-300 border-slate-700',
            self::EVENT_ACCOUNT_LOCKED => 'bg-rose-950 text-rose-400 border-rose-800',
            self::EVENT_ACCOUNT_UNLOCKED => 'bg-emerald-950 text-emerald-400 border-emerald-800',
            default => 'bg-slate-800 text-slate-300 border-slate-700',
        };
    }
}

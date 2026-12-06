<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogger
{
    /**
     * Persist a single audit trail entry for manager activity.
     *
     * @param  array{event: string, manager: ?User, email?: ?string, description: string, subject?: ?Model, request: Request}  $data
     */
    public function record(array $data): AuditLog
    {
        $manager = $data['manager'];
        $subject = $data['subject'] ?? null;
        $request = $data['request'];

        return AuditLog::create([
            'user_id' => $manager?->getKey(),
            'actor_email' => $data['email'] ?? $manager?->email,
            'event' => $data['event'],
            'description' => $data['description'],
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

    public function loginSucceeded(User $manager, Request $request): AuditLog
    {
        return $this->record([
            'event' => AuditLog::EVENT_LOGIN_SUCCESS,
            'manager' => $manager,
            'description' => "{$manager->name} signed in successfully.",
            'request' => $request,
        ]);
    }

    public function loginFailed(?User $manager, string $email, Request $request): AuditLog
    {
        return $this->record([
            'event' => AuditLog::EVENT_LOGIN_FAILED,
            'manager' => $manager,
            'email' => $email,
            'description' => "Failed sign-in attempt for {$email} (incorrect credentials).",
            'request' => $request,
        ]);
    }

    public function loginBlocked(User $manager, Request $request): AuditLog
    {
        $state = $manager->isLocked() ? 'locked' : $manager->status;

        return $this->record([
            'event' => AuditLog::EVENT_LOGIN_BLOCKED,
            'manager' => $manager,
            'description' => "{$manager->name} tried to sign in while the account was {$state}.",
            'request' => $request,
        ]);
    }

    public function unitCreated(User $manager, Unit $unit, Request $request): AuditLog
    {
        return $this->record([
            'event' => AuditLog::EVENT_UNIT_CREATED,
            'manager' => $manager,
            'description' => "{$manager->name} added a new unit: \"{$unit->unit_name}\".",
            'subject' => $unit,
            'request' => $request,
        ]);
    }

    public function unitStatusChanged(User $manager, Unit $unit, string $from, string $to, Request $request): AuditLog
    {
        return $this->record([
            'event' => AuditLog::EVENT_UNIT_STATUS_CHANGED,
            'manager' => $manager,
            'description' => "{$manager->name} changed \"{$unit->unit_name}\" status from {$from} to {$to}.",
            'subject' => $unit,
            'request' => $request,
        ]);
    }

    public function unitDeleted(User $manager, string $unitName, Request $request): AuditLog
    {
        return $this->record([
            'event' => AuditLog::EVENT_UNIT_DELETED,
            'manager' => $manager,
            'description' => "{$manager->name} deleted the unit \"{$unitName}\".",
            'request' => $request,
        ]);
    }

    public function accountLocked(User $manager, Request $request): AuditLog
    {
        return $this->record([
            'event' => AuditLog::EVENT_ACCOUNT_LOCKED,
            'manager' => $manager,
            'description' => "{$manager->name} was locked after ".User::MAX_FAILED_LOGIN_ATTEMPTS.' failed sign-in attempts.',
            'request' => $request,
        ]);
    }

    public function accountUnlocked(User $manager, Request $request, ?User $admin = null): AuditLog
    {
        $actor = $admin?->name ?? 'A superadmin';

        return $this->record([
            'event' => AuditLog::EVENT_ACCOUNT_UNLOCKED,
            'manager' => $manager,
            'description' => "{$actor} unlocked {$manager->name}'s account.",
            'request' => $request,
        ]);
    }
}

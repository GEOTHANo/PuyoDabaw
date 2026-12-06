<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Throwable;

class EmailVerificationService
{
    public const EXPIRY_MINUTES = 15;

    public const RESEND_COOLDOWN_SECONDS = 60;

    public function __construct(private BrevoService $brevo) {}

    /**
     * Generate, store (hashed), and email a new verification code to the user.
     * Returns the plain code so callers can log it in local development.
     */
    public function issueCodeFor(User $user): string
    {
        $code = (string) random_int(100000, 999999);

        $user->forceFill([
            'email_verification_code' => Hash::make($code),
            'email_verification_expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
            'email_verification_sent_at' => now(),
            'email_verified_at' => null,
        ])->save();

        $this->sendCodeEmail($user, $code);

        return $code;
    }

    /**
     * Re-issue a code if the per-account cooldown has elapsed.
     */
    public function resendCodeFor(User $user): bool
    {
        if ($user->email_verification_sent_at && $user->email_verification_sent_at->gt(now()->subSeconds(self::RESEND_COOLDOWN_SECONDS))) {
            return false;
        }

        $this->issueCodeFor($user);

        return true;
    }

    /**
     * Check a submitted code against the stored hash and expiry.
     */
    public function verifyCode(User $user, string $code): bool
    {
        if (! $user->email_verification_code || ! $user->email_verification_expires_at) {
            return false;
        }

        if ($user->email_verification_expires_at->isPast()) {
            return false;
        }

        if (! Hash::check($code, $user->email_verification_code)) {
            return false;
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'email_verification_code' => null,
            'email_verification_expires_at' => null,
        ])->save();

        return true;
    }

    /**
     * Send the verification code email via Brevo and record the notification.
     */
    private function sendCodeEmail(User $user, string $plainCode): void
    {
        $subject = 'Your Email Verification Code – Puyo Dabaw';

        $notification = Notification::create([
            'booking_id' => null,
            'recipient_email' => $user->email,
            'notification_type' => 'manager_email_verification',
            'subject' => $subject,
            'delivery_status' => 'queued',
        ]);

        try {
            $html = View::make('emails.manager_email_verification', [
                'user' => $user,
                'code' => $plainCode,
                'expiryMinutes' => self::EXPIRY_MINUTES,
            ])->render();

            $sent = $this->brevo->sendEmail(
                toEmail: $user->email,
                toName: $user->name,
                subject: $subject,
                htmlContent: $html,
            );

            $notification->update([
                'delivery_status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : null,
            ]);

            if (! $sent) {
                Log::error("BrevoService failed to send email verification code for {$user->email}");

                if (app()->environment('local', 'testing')) {
                    Log::info("Email verification code for {$user->email}: {$plainCode}");
                }
            }
        } catch (Throwable $e) {
            Log::error('EmailVerificationService::sendCodeEmail exception: '.$e->getMessage());
            $notification->update(['delivery_status' => 'failed']);
        }
    }
}

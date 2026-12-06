<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Throwable;

class BookingNotificationService
{
    public function __construct(private BrevoService $brevo) {}

    /**
     * Render a Blade email view to an HTML string.
     */
    private function renderView(string $view, array $data): string
    {
        return View::make($view, $data)->render();
    }

    /**
     * Send booking access code to renter via Brevo and record notification.
     */
    public function sendAccessCode(Booking $booking, string $plainCode): Notification
    {
        $subject = "Your Booking Access Code [{$booking->booking_reference}] – Puyo Dabaw";
        $accessUrl = route('bookings.access.show', ['reference' => $booking->booking_reference]);

        $notification = Notification::create([
            'booking_id' => $booking->id,
            'recipient_email' => $booking->renter_email,
            'notification_type' => 'booking_code',
            'subject' => $subject,
            'delivery_status' => 'queued',
        ]);

        try {
            $html = $this->renderView('emails.booking_access_code', [
                'booking' => $booking,
                'accessCode' => $plainCode,
                'accessUrl' => $accessUrl,
            ]);

            $sent = $this->brevo->sendEmail(
                toEmail: $booking->renter_email,
                toName: $booking->renter_name,
                subject: $subject,
                htmlContent: $html,
            );

            $notification->update([
                'delivery_status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : null,
            ]);

            if (! $sent) {
                Log::error("BrevoService failed to send access code email for {$booking->booking_reference}");
            }
        } catch (Throwable $e) {
            Log::error('BookingNotificationService::sendAccessCode exception: '.$e->getMessage());
            $notification->update(['delivery_status' => 'failed']);
        }

        return $notification;
    }

    /**
     * Send booking approval notification to renter via Brevo.
     */
    public function sendApproval(Booking $booking): Notification
    {
        $subject = "Your Booking is Approved – Pay to Confirm [{$booking->booking_reference}]";
        $paymentUrl = route('bookings.payment', ['reference' => $booking->booking_reference]);

        $notification = Notification::create([
            'booking_id' => $booking->id,
            'recipient_email' => $booking->renter_email,
            'notification_type' => 'booking_approved',
            'subject' => $subject,
            'delivery_status' => 'queued',
        ]);

        try {
            $html = $this->renderView('emails.booking_approved', [
                'booking' => $booking,
                'paymentUrl' => $paymentUrl,
            ]);

            $sent = $this->brevo->sendEmail(
                toEmail: $booking->renter_email,
                toName: $booking->renter_name,
                subject: $subject,
                htmlContent: $html,
            );

            $notification->update([
                'delivery_status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : null,
            ]);
        } catch (Throwable $e) {
            Log::error('BookingNotificationService::sendApproval exception: '.$e->getMessage());
            $notification->update(['delivery_status' => 'failed']);
        }

        return $notification;
    }

    /**
     * Send booking rejection notification to renter via Brevo.
     */
    public function sendRejection(Booking $booking, ?string $remarks = null): Notification
    {
        $subject = "Update on Your Booking Request [{$booking->booking_reference}] – Puyo Dabaw";

        $notification = Notification::create([
            'booking_id' => $booking->id,
            'recipient_email' => $booking->renter_email,
            'notification_type' => 'booking_rejected',
            'subject' => $subject,
            'delivery_status' => 'queued',
        ]);

        try {
            $html = $this->renderView('emails.booking_rejected', [
                'booking' => $booking,
                'remarks' => $remarks,
            ]);

            $sent = $this->brevo->sendEmail(
                toEmail: $booking->renter_email,
                toName: $booking->renter_name,
                subject: $subject,
                htmlContent: $html,
            );

            $notification->update([
                'delivery_status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : null,
            ]);
        } catch (Throwable $e) {
            Log::error('BookingNotificationService::sendRejection exception: '.$e->getMessage());
            $notification->update(['delivery_status' => 'failed']);
        }

        return $notification;
    }

    /**
     * Send booking confirmation notification to renter via Brevo.
     */
    public function sendConfirmation(Booking $booking): Notification
    {
        $subject = "Booking Confirmed! You're All Set [{$booking->booking_reference}] – Puyo Dabaw";
        $accessUrl = route('bookings.access.show', ['reference' => $booking->booking_reference]);

        $notification = Notification::create([
            'booking_id' => $booking->id,
            'recipient_email' => $booking->renter_email,
            'notification_type' => 'booking_confirmed',
            'subject' => $subject,
            'delivery_status' => 'queued',
        ]);

        try {
            $html = $this->renderView('emails.booking_confirmed', [
                'booking' => $booking,
                'accessUrl' => $accessUrl,
            ]);

            $sent = $this->brevo->sendEmail(
                toEmail: $booking->renter_email,
                toName: $booking->renter_name,
                subject: $subject,
                htmlContent: $html,
            );

            $notification->update([
                'delivery_status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : null,
            ]);
        } catch (Throwable $e) {
            Log::error('BookingNotificationService::sendConfirmation exception: '.$e->getMessage());
            $notification->update(['delivery_status' => 'failed']);
        }

        return $notification;
    }

    /**
     * Tell the renter how their security deposit was settled.
     */
    public function sendDepositRelease(Booking $booking): Notification
    {
        $subject = "Security Deposit Update [{$booking->booking_reference}] – Puyo Dabaw";

        $notification = Notification::create([
            'booking_id' => $booking->id,
            'recipient_email' => $booking->renter_email,
            'notification_type' => 'security_deposit_release',
            'subject' => $subject,
            'delivery_status' => 'queued',
        ]);

        try {
            $html = $this->renderView('emails.booking_deposit_release', [
                'booking' => $booking,
            ]);

            $sent = $this->brevo->sendEmail(
                toEmail: $booking->renter_email,
                toName: $booking->renter_name,
                subject: $subject,
                htmlContent: $html,
            );

            $notification->update([
                'delivery_status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : null,
            ]);

            if (! $sent) {
                Log::error("BookingNotificationService failed to send deposit release email for {$booking->booking_reference}");
            }
        } catch (Throwable $e) {
            Log::error('BookingNotificationService::sendDepositRelease exception: '.$e->getMessage());
            $notification->update(['delivery_status' => 'failed']);
        }

        return $notification;
    }

    /**
     * Notify the host that the renter has checked out and is waiting on the deposit.
     */
    public function sendCheckoutNoticeToHost(Booking $booking): Notification
    {
        $host = $booking->unit->manager;
        $hostName = $host->managerProfile?->business_name ?: $host->name;
        $subject = "Renter checked out [{$booking->booking_reference}] – deposit release pending";

        $notification = Notification::create([
            'booking_id' => $booking->id,
            'recipient_email' => $host->email,
            'notification_type' => 'renter_checkout',
            'subject' => $subject,
            'delivery_status' => 'queued',
        ]);

        try {
            $html = $this->renderView('emails.booking_checkout_notice', [
                'booking' => $booking,
                'hostName' => $hostName,
            ]);

            $sent = $this->brevo->sendEmail(
                toEmail: $host->email,
                toName: $hostName,
                subject: $subject,
                htmlContent: $html,
            );

            $notification->update([
                'delivery_status' => $sent ? 'sent' : 'failed',
                'sent_at' => $sent ? now() : null,
            ]);

            if (! $sent) {
                Log::error("BookingNotificationService failed to send checkout notice for {$booking->booking_reference}");
            }
        } catch (Throwable $e) {
            Log::error('BookingNotificationService::sendCheckoutNoticeToHost exception: '.$e->getMessage());
            $notification->update(['delivery_status' => 'failed']);
        }

        return $notification;
    }
}

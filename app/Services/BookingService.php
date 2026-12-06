<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingAccessCode;
use App\Models\BookingStatusHistory;
use App\Models\ManagerPaymentMethod;
use App\Models\Payment;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        protected BookingNotificationService $notificationService
    ) {}

    /**
     * Create a new booking request with server-side validation and price snapshotting.
     */
    public function createBooking(array $data): array
    {
        return DB::transaction(function () use ($data) {
            // Lock the unit to prevent race conditions during booking
            $unit = Unit::lockForUpdate()->findOrFail($data['unit_id']);

            if ($unit->status !== 'active') {
                throw ValidationException::withMessages([
                    'unit_id' => 'This property is not currently accepting reservations.',
                ]);
            }

            // Check guest capacity
            $guestCount = (int) $data['guest_count'];
            if ($guestCount < 1 || $guestCount > $unit->capacity) {
                throw ValidationException::withMessages([
                    'guest_count' => "Guest count must be between 1 and {$unit->capacity} for this property.",
                ]);
            }

            // Check dates
            $checkIn = Carbon::parse($data['check_in_date'])->startOfDay();
            $checkOut = Carbon::parse($data['check_out_date'])->startOfDay();

            if ($checkIn->isPast()) {
                throw ValidationException::withMessages([
                    'check_in_date' => 'Check-in date must be today or in the future.',
                ]);
            }

            if ($checkOut->lessThanOrEqualTo($checkIn)) {
                throw ValidationException::withMessages([
                    'check_out_date' => 'Check-out date must be at least one day after check-in.',
                ]);
            }

            $nightCount = $checkIn->diffInDays($checkOut);
            if ($nightCount < 1) {
                throw ValidationException::withMessages([
                    'check_out_date' => 'Minimum stay is 1 night.',
                ]);
            }

            // Check availability (both existing bookings and manager blocked dates)
            if (! $unit->isAvailableForDates($checkIn->toDateString(), $checkOut->toDateString())) {
                throw ValidationException::withMessages([
                    'check_in_date' => 'The selected dates are unfortunately no longer available.',
                ]);
            }

            // Calculate prices strictly server-side
            $nightlyRate = (float) $unit->price_per_night;
            $cleaningFee = (float) $unit->cleaning_fee;
            $totalAmount = round(($nightCount * $nightlyRate) + $cleaningFee, 2);
            $securityDeposit = round((float) ($unit->security_deposit ?? 0), 2);

            $booking = Booking::create([
                'booking_reference' => Booking::generateReference(),
                'unit_id' => $unit->id,
                'renter_name' => trim($data['renter_name']),
                'renter_email' => strtolower(trim($data['renter_email'])),
                'renter_phone' => isset($data['renter_phone']) ? trim($data['renter_phone']) : null,
                'renter_facebook_url' => isset($data['renter_facebook_url']) ? trim($data['renter_facebook_url']) : null,
                'renter_id_path' => $data['renter_id_path'] ?? null,
                'renter_id_original_name' => $data['renter_id_original_name'] ?? null,
                'agreement_accepted' => true,
                'agreement_accepted_at' => now(),
                'agreement_version' => Booking::AGREEMENT_VERSION,
                'guest_count' => $guestCount,
                'check_in_date' => $checkIn->toDateString(),
                'check_out_date' => $checkOut->toDateString(),
                'night_count' => $nightCount,
                'nightly_rate' => $nightlyRate,
                'cleaning_fee' => $cleaningFee,
                'total_amount' => $totalAmount,
                'security_deposit' => $securityDeposit,
                'security_deposit_status' => $securityDeposit > 0
                    ? Booking::DEPOSIT_STATUS_DUE
                    : Booking::DEPOSIT_STATUS_NOT_REQUIRED,
                'booking_status' => Booking::STATUS_PENDING_REVIEW,
                'payment_status' => Booking::PAYMENT_STATUS_UNPAID,
                'special_requests' => $data['special_requests'] ?? null,
            ]);

            // Create initial status history entry
            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'changed_by' => null,
                'old_status' => null,
                'new_status' => Booking::STATUS_PENDING_REVIEW,
                'remarks' => 'Booking request submitted by renter.',
                'created_at' => now(),
            ]);

            // Generate secure access code
            $codeData = BookingAccessCode::createForBooking($booking, 'booking_access', 60);

            // Send access code email & record notification
            $this->notificationService->sendAccessCode($booking, $codeData['plaintext']);

            return [
                'booking' => $booking,
                'access_code' => $codeData['plaintext'],
            ];
        });
    }

    /**
     * Manager approves booking request.
     */
    public function approveBooking(Booking $booking, User $user, ?string $remarks = null): Booking
    {
        return DB::transaction(function () use ($booking, $user, $remarks) {
            $lockedBooking = Booking::lockForUpdate()->findOrFail($booking->id);

            if (! $lockedBooking->canTransitionTo(Booking::STATUS_APPROVED_PENDING_PAYMENT)) {
                throw new Exception("Cannot approve booking with status {$lockedBooking->booking_status}.");
            }

            // Verify dates are still free
            if (! $lockedBooking->unit->isAvailableForDates(
                $lockedBooking->check_in_date->toDateString(),
                $lockedBooking->check_out_date->toDateString(),
                $lockedBooking->id
            )) {
                throw new Exception('These dates have a conflicting confirmed booking or block.');
            }

            $oldStatus = $lockedBooking->booking_status;
            $lockedBooking->update([
                'booking_status' => Booking::STATUS_APPROVED_PENDING_PAYMENT,
                'approved_by' => $user->id,
                'approved_at' => now(),
            ]);

            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'changed_by' => $user->id,
                'old_status' => $oldStatus,
                'new_status' => Booking::STATUS_APPROVED_PENDING_PAYMENT,
                'remarks' => $remarks ?: 'Booking approved by manager. Pending payment.',
                'created_at' => now(),
            ]);

            $this->notificationService->sendApproval($lockedBooking);

            return $lockedBooking;
        });
    }

    /**
     * Manager rejects booking request.
     */
    public function rejectBooking(Booking $booking, User $user, ?string $remarks = null): Booking
    {
        return DB::transaction(function () use ($booking, $user, $remarks) {
            $lockedBooking = Booking::lockForUpdate()->findOrFail($booking->id);

            if (! $lockedBooking->canTransitionTo(Booking::STATUS_REJECTED)) {
                throw new Exception("Cannot reject booking with current status {$lockedBooking->booking_status}.");
            }

            $oldStatus = $lockedBooking->booking_status;
            $lockedBooking->update([
                'booking_status' => Booking::STATUS_REJECTED,
            ]);

            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'changed_by' => $user->id,
                'old_status' => $oldStatus,
                'new_status' => Booking::STATUS_REJECTED,
                'remarks' => $remarks ?: 'Booking rejected by manager.',
                'created_at' => now(),
            ]);

            $this->notificationService->sendRejection($lockedBooking, $remarks);

            return $lockedBooking;
        });
    }

    /**
     * Renter submits payment receipt for manual QR verification.
     */
    public function submitPayment(Booking $booking, array $paymentData): Payment
    {
        return DB::transaction(function () use ($booking, $paymentData) {
            $lockedBooking = Booking::lockForUpdate()->findOrFail($booking->id);

            // Method must belong to the manager who owns the unit
            $method = ManagerPaymentMethod::findOrFail($paymentData['manager_payment_method_id']);
            if ($method->manager_id !== $lockedBooking->unit->manager_id) {
                throw ValidationException::withMessages([
                    'manager_payment_method_id' => 'Selected payment method does not belong to this property manager.',
                ]);
            }

            if ($method->status !== 'active') {
                throw ValidationException::withMessages([
                    'manager_payment_method_id' => 'Selected payment method is currently inactive.',
                ]);
            }

            $payment = Payment::create([
                'booking_id' => $lockedBooking->id,
                'manager_payment_method_id' => $method->id,
                'payment_reference' => Payment::generateReference(),
                'provider_transaction_id' => $paymentData['provider_transaction_id'] ?? null,
                'payment_method' => $method->method_name,
                'amount' => $lockedBooking->totalDueAmount(),
                'payment_status' => Payment::STATUS_SUBMITTED,
                'receipt_path' => $paymentData['receipt_path'] ?? null,
            ]);

            $oldStatus = $lockedBooking->booking_status;
            $lockedBooking->update([
                'booking_status' => Booking::STATUS_PAYMENT_UNDER_REVIEW,
                'payment_status' => Booking::PAYMENT_STATUS_PENDING_VERIFICATION,
            ]);

            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'changed_by' => null,
                'old_status' => $oldStatus,
                'new_status' => Booking::STATUS_PAYMENT_UNDER_REVIEW,
                'remarks' => "Payment submitted via {$method->method_name} (Ref: {$payment->payment_reference}). Awaiting manager verification.",
                'created_at' => now(),
            ]);

            return $payment;
        });
    }

    /**
     * Manager verifies payment receipt.
     */
    public function verifyPayment(
        Payment $payment,
        User $verifier,
        bool $approved,
        ?string $remarks = null,
        ?string $unitCode = null,
        ?string $accessInstructions = null
    ): void {
        DB::transaction(function () use ($payment, $verifier, $approved, $remarks, $unitCode, $accessInstructions) {
            $lockedPayment = Payment::lockForUpdate()->findOrFail($payment->id);
            $lockedBooking = Booking::lockForUpdate()->findOrFail($lockedPayment->booking_id);

            // Verify manager owns this booking's unit
            if ($verifier->isManager() && $lockedBooking->unit->manager_id !== $verifier->id) {
                throw new Exception('Unauthorized to verify payments for this booking.');
            }

            if ($approved) {
                $lockedPayment->update([
                    'payment_status' => Payment::STATUS_PAID,
                    'verified_by' => $verifier->id,
                    'verified_at' => now(),
                ]);

                $oldStatus = $lockedBooking->booking_status;
                $updateData = [
                    'booking_status' => Booking::STATUS_CONFIRMED,
                    'payment_status' => Booking::PAYMENT_STATUS_PAID,
                ];
                if ($lockedBooking->hasSecurityDeposit()) {
                    $updateData['security_deposit_status'] = Booking::DEPOSIT_STATUS_HELD;
                }
                if ($unitCode !== null && trim($unitCode) !== '') {
                    $updateData['unit_code'] = trim($unitCode);
                }
                if ($accessInstructions !== null && trim($accessInstructions) !== '') {
                    $updateData['access_instructions'] = trim($accessInstructions);
                }
                $lockedBooking->update($updateData);

                BookingStatusHistory::create([
                    'booking_id' => $lockedBooking->id,
                    'changed_by' => $verifier->id,
                    'old_status' => $oldStatus,
                    'new_status' => Booking::STATUS_CONFIRMED,
                    'remarks' => $remarks ?: "Payment verified and approved by manager (Ref: {$lockedPayment->payment_reference}).",
                    'created_at' => now(),
                ]);

                // Send confirmation notification
                $this->notificationService->sendConfirmation($lockedBooking);
            } else {
                $lockedPayment->update([
                    'payment_status' => Payment::STATUS_REJECTED,
                    'verified_by' => $verifier->id,
                    'verified_at' => now(),
                ]);

                $oldStatus = $lockedBooking->booking_status;
                // Allow renter to re-upload payment proof
                $lockedBooking->update([
                    'booking_status' => Booking::STATUS_APPROVED_PENDING_PAYMENT,
                    'payment_status' => Booking::PAYMENT_STATUS_UNPAID,
                ]);

                BookingStatusHistory::create([
                    'booking_id' => $lockedBooking->id,
                    'changed_by' => $verifier->id,
                    'old_status' => $oldStatus,
                    'new_status' => Booking::STATUS_APPROVED_PENDING_PAYMENT,
                    'remarks' => $remarks ?: 'Payment proof rejected by manager. Renter requested to re-submit payment.',
                    'created_at' => now(),
                ]);
            }
        });
    }

    /**
     * Renter confirms they finished their stay and supplies a refund destination.
     */
    public function confirmCheckout(Booking $booking, array $data): Booking
    {
        return DB::transaction(function () use ($booking, $data) {
            $lockedBooking = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($lockedBooking->booking_status !== Booking::STATUS_CONFIRMED) {
                throw new Exception('Check-out can only be confirmed while the reservation is confirmed.');
            }

            if ($lockedBooking->isSecurityDepositSettled()) {
                throw new Exception('The security deposit for this stay has already been settled.');
            }

            if ($lockedBooking->check_in_date->isFuture()) {
                throw new Exception('Check-out can only be confirmed once the stay has started.');
            }

            $lockedBooking->update([
                'checkout_confirmed_at' => now(),
                'refund_method' => $data['refund_method'],
                'refund_account_name' => trim($data['refund_account_name']),
                'refund_account_number' => trim($data['refund_account_number']),
                'refund_notes' => isset($data['refund_notes']) && trim($data['refund_notes']) !== ''
                    ? trim($data['refund_notes'])
                    : null,
            ]);

            $remarks = 'Renter confirmed check-out. Refund destination: '
                .$lockedBooking->refundMethodLabel().' '.$lockedBooking->maskedRefundAccountNumber().'.';

            if ($lockedBooking->refund_notes) {
                $remarks .= ' '.$lockedBooking->refund_notes;
            }

            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'changed_by' => null,
                'old_status' => $lockedBooking->booking_status,
                'new_status' => $lockedBooking->booking_status,
                'remarks' => $remarks,
                'created_at' => now(),
            ]);

            $this->notificationService->sendCheckoutNoticeToHost($lockedBooking);

            return $lockedBooking;
        });
    }

    /**
     * Manager closes a finished stay and settles the security deposit.
     */
    public function closeStay(Booking $booking, User $manager, float $deduction = 0.0, ?string $notes = null): Booking
    {
        return DB::transaction(function () use ($booking, $manager, $deduction, $notes) {
            $lockedBooking = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($manager->isManager() && $lockedBooking->unit->manager_id !== $manager->id) {
                throw new Exception('Unauthorized to close this stay.');
            }

            if (! $lockedBooking->canTransitionTo(Booking::STATUS_COMPLETED)) {
                throw new Exception("Cannot close a stay with status {$lockedBooking->booking_status}.");
            }

            $deposit = (float) $lockedBooking->security_deposit;

            if ($deduction < 0) {
                throw new Exception('The deduction amount cannot be negative.');
            }

            if ($deduction > $deposit) {
                throw new Exception('The deduction cannot be greater than the security deposit.');
            }

            $returned = round($deposit - $deduction, 2);

            $depositStatus = match (true) {
                $deposit <= 0 => Booking::DEPOSIT_STATUS_NOT_REQUIRED,
                $deduction <= 0 => Booking::DEPOSIT_STATUS_RELEASED,
                $returned <= 0 => Booking::DEPOSIT_STATUS_FORFEITED,
                default => Booking::DEPOSIT_STATUS_PARTIALLY_RELEASED,
            };

            $oldStatus = $lockedBooking->booking_status;

            $lockedBooking->update([
                'booking_status' => Booking::STATUS_COMPLETED,
                'security_deposit_status' => $depositStatus,
                'security_deposit_deduction' => $deduction,
                'security_deposit_returned' => $returned,
                'security_deposit_notes' => $notes !== null && trim($notes) !== '' ? trim($notes) : null,
                'security_deposit_released_at' => $deposit > 0 ? now() : null,
                'security_deposit_released_by' => $deposit > 0 ? $manager->id : null,
            ]);

            BookingStatusHistory::create([
                'booking_id' => $lockedBooking->id,
                'changed_by' => $manager->id,
                'old_status' => $oldStatus,
                'new_status' => Booking::STATUS_COMPLETED,
                'remarks' => $this->buildDepositSettlementRemarks($lockedBooking, $deduction, $returned),
                'created_at' => now(),
            ]);

            $this->notificationService->sendDepositRelease($lockedBooking);

            return $lockedBooking;
        });
    }

    /**
     * Build the audit trail remark describing how the deposit was settled.
     */
    private function buildDepositSettlementRemarks(Booking $booking, float $deduction, float $returned): string
    {
        if (! $booking->hasSecurityDeposit()) {
            return 'Stay closed by the manager. No security deposit was collected for this reservation.';
        }

        if ($deduction <= 0) {
            return sprintf(
                'Stay closed by the manager. Security deposit of PHP %s released in full to the renter.',
                number_format((float) $booking->security_deposit, 2)
            );
        }

        if ($returned <= 0) {
            return sprintf(
                'Stay closed by the manager. The full security deposit of PHP %s was deducted for damage.',
                number_format((float) $booking->security_deposit, 2)
            );
        }

        return sprintf(
            'Stay closed by the manager. PHP %s was deducted from the security deposit for damage; PHP %s refunded to the renter.',
            number_format($deduction, 2),
            number_format($returned, 2)
        );
    }

    /**
     * Validate an access code for a booking.
     */
    public function verifyAccessCode(string $reference, string $plainCode): Booking
    {
        $booking = Booking::where('booking_reference', trim($reference))->first();

        if (! $booking) {
            throw ValidationException::withMessages([
                'booking_reference' => 'No reservation found matching this reference.',
            ]);
        }

        $latestCode = $booking->latestAccessCode;

        if (! $latestCode || $latestCode->used_at || $latestCode->isExpired()) {
            throw ValidationException::withMessages([
                'access_code' => 'This access code has expired or is invalid. Please request a new code.',
            ]);
        }

        if ($latestCode->attempt_count >= 5) {
            throw ValidationException::withMessages([
                'access_code' => 'Too many failed attempts. Please request a new access code.',
            ]);
        }

        $latestCode->increment('attempt_count');

        if (! $latestCode->verifyCode($plainCode)) {
            $remaining = 5 - $latestCode->attempt_count;
            throw ValidationException::withMessages([
                'access_code' => "Incorrect access code. {$remaining} attempts remaining.",
            ]);
        }

        return $booking;
    }

    /**
     * Resend access code to renter.
     */
    public function resendAccessCode(string $reference): void
    {
        $booking = Booking::where('booking_reference', trim($reference))->first();

        if (! $booking) {
            throw ValidationException::withMessages([
                'booking_reference' => 'No reservation found matching this reference.',
            ]);
        }

        $codeData = BookingAccessCode::createForBooking($booking, 'booking_access', 60);
        $this->notificationService->sendAccessCode($booking, $codeData['plaintext']);
    }
}

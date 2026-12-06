<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\SubmitPaymentRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicBookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    /**
     * Submit a new booking request without creating an account.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Store the renter's ID on the private disk; only the owning manager (or
        // superadmin) can retrieve it through a protected download route.
        if ($request->hasFile('renter_id_document')) {
            $file = $request->file('renter_id_document');
            $data['renter_id_path'] = $file->store('renter-ids', 'local');
            $data['renter_id_original_name'] = $file->getClientOriginalName();
        }

        $result = $this->bookingService->createBooking($data);
        $booking = $result['booking'];
        $plainCode = $result['access_code'];

        // Grant session access immediately after creating
        $request->session()->put('renter_authorized_'.$booking->booking_reference, true);

        return redirect()->route('bookings.access.show', ['reference' => $booking->booking_reference])
            ->with('success', "Your reservation request has been submitted! Your access code is {$plainCode}. We have also emailed this access code to {$booking->renter_email}.");
    }

    /**
     * Form to access a booking using reference and emailed code.
     */
    public function accessForm(Request $request): View
    {
        $reference = $request->query('reference', '');

        return view('public.bookings.access_form', compact('reference'));
    }

    /**
     * Verify access code.
     */
    public function verifyAccess(Request $request): RedirectResponse
    {
        $request->validate([
            'booking_reference' => ['required', 'string'],
            'access_code' => ['required', 'string'],
        ]);

        $booking = $this->bookingService->verifyAccessCode(
            $request->input('booking_reference'),
            $request->input('access_code')
        );

        $request->session()->put('renter_authorized_'.$booking->booking_reference, true);

        return redirect()->route('bookings.access.show', ['reference' => $booking->booking_reference])
            ->with('success', 'Access code verified successfully.');
    }

    /**
     * Faster login through the renter's downloadable Quick Access QR code.
     */
    public function qrLogin(Request $request, string $token): RedirectResponse
    {
        $booking = Booking::where('qr_login_token', $token)->first();

        if (! $booking) {
            return redirect()->route('bookings.access')
                ->with('error', 'This QR code is invalid or has been reset. Please log in with your booking reference and 6-digit access code.');
        }

        $request->session()->put('renter_authorized_'.$booking->booking_reference, true);

        return redirect()->route('bookings.access.show', ['reference' => $booking->booking_reference])
            ->with('success', 'QR login successful. Welcome back to your reservation!');
    }

    /**
     * Resend access code to renter email.
     */
    public function resendCode(Request $request): RedirectResponse
    {
        $request->validate([
            'booking_reference' => ['required', 'string'],
        ]);

        $this->bookingService->resendAccessCode($request->input('booking_reference'));

        return back()->with('info', 'A new access code has been generated and sent to your email address.');
    }

    /**
     * Display booking status tracking page.
     */
    public function show(string $reference): View
    {
        $booking = Booking::with([
            'unit.manager.managerProfile',
            'payments.managerPaymentMethod',
            'statusHistories',
            'review',
        ])->where('booking_reference', $reference)->firstOrFail();

        $managerPaymentMethods = $booking->unit->manager->managerPaymentMethods()->active()->get();

        return view('public.bookings.show', compact('booking', 'managerPaymentMethods'));
    }

    /**
     * Display payment submission page.
     */
    public function paymentPage(string $reference): View|RedirectResponse
    {
        $booking = Booking::with(['unit.manager.managerPaymentMethods' => function ($q) {
            $q->where('status', 'active');
        }])->where('booking_reference', $reference)->firstOrFail();

        if ($booking->booking_status !== Booking::STATUS_APPROVED_PENDING_PAYMENT && $booking->booking_status !== Booking::STATUS_PAYMENT_UNDER_REVIEW) {
            return redirect()->route('bookings.access.show', ['reference' => $reference])
                ->with('info', "Payment is only available when a booking is approved and awaiting payment. Current status: {$booking->booking_status}.");
        }

        $paymentMethods = $booking->unit->manager->managerPaymentMethods;

        return view('public.bookings.payment', compact('booking', 'paymentMethods'));
    }

    /**
     * Renter submits payment proof and receipt screenshot.
     */
    public function submitPayment(SubmitPaymentRequest $request, string $reference): RedirectResponse
    {
        $booking = Booking::where('booking_reference', $reference)->firstOrFail();

        if ($booking->booking_status !== Booking::STATUS_APPROVED_PENDING_PAYMENT && $booking->booking_status !== Booking::STATUS_PAYMENT_UNDER_REVIEW) {
            return redirect()->route('bookings.access.show', ['reference' => $reference])
                ->with('error', 'Cannot submit payment for this booking status.');
        }

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('receipts', 'public');
        }

        $paymentData = [
            'manager_payment_method_id' => $request->input('manager_payment_method_id'),
            'provider_transaction_id' => $request->input('provider_transaction_id'),
            'receipt_path' => $receiptPath,
        ];

        $this->bookingService->submitPayment($booking, $paymentData);

        return redirect()->route('bookings.access.show', ['reference' => $reference])
            ->with('success', 'Your payment receipt was submitted successfully! The property manager will review and verify your payment shortly.');
    }
}

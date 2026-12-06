<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingCheckoutRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Exception;
use Illuminate\Http\RedirectResponse;

class PublicBookingCheckoutController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    /**
     * Record the renter's check-out and where the deposit refund should be sent.
     */
    public function store(StoreBookingCheckoutRequest $request, string $reference): RedirectResponse
    {
        $booking = Booking::where('booking_reference', $reference)->firstOrFail();

        try {
            $this->bookingService->confirmCheckout($booking, $request->validated());
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Thank you! Your check-out has been recorded. The property manager will inspect the unit and send your security deposit refund.');
    }
}

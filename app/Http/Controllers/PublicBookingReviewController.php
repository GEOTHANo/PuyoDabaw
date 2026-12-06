<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;

class PublicBookingReviewController extends Controller
{
    /**
     * Store the renter's star rating for a booking whose payment has been verified.
     */
    public function store(StoreReviewRequest $request, string $reference): RedirectResponse
    {
        $booking = Booking::where('booking_reference', $reference)->firstOrFail();

        if ($booking->payment_status !== Booking::PAYMENT_STATUS_PAID) {
            return back()->with('error', 'You can leave a review once your payment has been verified.');
        }

        if (! $booking->hasCheckedOut()) {
            return back()->with('error', 'You can leave a review once you have confirmed your check-out.');
        }

        if ($booking->review()->exists()) {
            return back()->with('warning', 'You have already submitted a review for this booking.');
        }

        $validated = $request->validated();

        $booking->review()->create([
            'unit_id' => $booking->unit_id,
            'renter_name' => $booking->renter_name,
            'rating' => $validated['rating'],
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Thank you! Your review has been posted.');
    }
}

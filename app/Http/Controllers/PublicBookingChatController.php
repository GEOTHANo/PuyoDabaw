<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithBookingChat;
use App\Http\Requests\StoreBookingMessageRequest;
use App\Models\Booking;
use App\Models\BookingMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicBookingChatController extends Controller
{
    use InteractsWithBookingChat;

    /**
     * Return the renter's conversation for a booking (polled by the chat widget).
     */
    public function index(Request $request, string $reference): JsonResponse
    {
        $booking = Booking::where('booking_reference', $reference)->firstOrFail();

        return $this->chatJson($booking, BookingMessage::SENDER_RENTER);
    }

    /**
     * Store a new message sent by the renter.
     */
    public function store(StoreBookingMessageRequest $request, string $reference): JsonResponse
    {
        $booking = Booking::where('booking_reference', $reference)->firstOrFail();

        $this->storeChatMessage(
            $booking,
            BookingMessage::SENDER_RENTER,
            $booking->renter_name,
            null,
            $request->validated()['body']
        );

        $this->markChatRead($booking, BookingMessage::SENDER_RENTER);

        return response()->json([
            'messages' => $this->chatMessagesPayload($booking, BookingMessage::SENDER_RENTER),
        ]);
    }
}

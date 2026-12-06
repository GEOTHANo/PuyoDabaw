<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Booking;
use App\Models\BookingMessage;
use Illuminate\Http\JsonResponse;

trait InteractsWithBookingChat
{
    /**
     * Serialize a booking's conversation for the given viewer type ('renter' or 'manager').
     *
     * @return array<int, array<string, mixed>>
     */
    protected function chatMessagesPayload(Booking $booking, string $viewerType): array
    {
        return $booking->messages()->get()->map(function (BookingMessage $message) use ($viewerType, $booking) {
            return [
                'id' => $message->id,
                'sender_type' => $message->sender_type,
                'sender_name' => $message->sender_name,
                'reference' => $booking->booking_reference,
                'body' => $message->body,
                'is_mine' => $message->sender_type === $viewerType,
                'is_renter' => $message->isFromRenter(),
                'time' => $message->created_at?->format('M d, h:i A'),
                'initial' => mb_strtoupper(mb_substr($message->sender_name, 0, 1)),
            ];
        })->all();
    }

    /**
     * Mark every message from the counterpart as read by the active viewer.
     */
    protected function markChatRead(Booking $booking, string $viewerType): void
    {
        $booking->messages()->unreadFor($viewerType)->update(['read_at' => now()]);
    }

    /**
     * Persist a new message in a booking's conversation.
     */
    protected function storeChatMessage(Booking $booking, string $senderType, string $senderName, ?int $senderUserId, string $body): BookingMessage
    {
        return $booking->messages()->create([
            'sender_type' => $senderType,
            'sender_name' => $senderName,
            'sender_user_id' => $senderUserId,
            'body' => $body,
        ]);
    }

    protected function chatJson(Booking $booking, string $viewerType): JsonResponse
    {
        $this->markChatRead($booking, $viewerType);

        return response()->json([
            'messages' => $this->chatMessagesPayload($booking, $viewerType),
        ]);
    }
}

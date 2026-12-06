<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Concerns\InteractsWithBookingChat;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingMessageRequest;
use App\Models\Booking;
use App\Models\BookingMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerChatController extends Controller
{
    use InteractsWithBookingChat;

    /**
     * List every conversation (one per reservation) for the manager's properties.
     */
    public function list(Request $request): View
    {
        $managedUnitIds = $request->user()->managedUnits()->pluck('id');
        $search = $request->query('search');
        $status = $request->query('status');

        $bookings = Booking::query()
            ->whereIn('unit_id', $managedUnitIds)
            ->with(['unit', 'latestMessage'])
            ->withCount('messages')
            ->withCount(['messages as unread_count' => function ($query) {
                $query->where('sender_type', BookingMessage::SENDER_RENTER)->whereNull('read_at');
            }])
            ->withMax('messages', 'created_at')
            ->when($status, fn ($query) => $query->where('booking_status', $status))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('renter_name', 'like', "%{$search}%")
                        ->orWhere('booking_reference', 'like', "%{$search}%")
                        ->orWhere('renter_email', 'like', "%{$search}%");
                });
            })
            ->orderByRaw('messages_max_created_at IS NULL')
            ->orderByDesc('messages_max_created_at')
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('manager.chat.index', compact('bookings', 'search', 'status'));
    }

    /**
     * Focused conversation view for a single reservation.
     */
    public function conversation(Request $request, Booking $booking): View
    {
        $this->ensureCanManage($request, $booking);

        $booking->load(['unit', 'messages']);
        $this->markChatRead($booking, BookingMessage::SENDER_MANAGER);

        return view('manager.chat.show', compact('booking'));
    }

    /**
     * Return the manager's conversation for a booking (polled by the chat widget).
     */
    public function index(Request $request, Booking $booking): JsonResponse
    {
        $this->ensureCanManage($request, $booking);

        return $this->chatJson($booking, BookingMessage::SENDER_MANAGER);
    }

    /**
     * Store a new message sent by the manager.
     */
    public function store(StoreBookingMessageRequest $request, Booking $booking): JsonResponse
    {
        $this->ensureCanManage($request, $booking);

        $this->storeChatMessage(
            $booking,
            BookingMessage::SENDER_MANAGER,
            $request->user()->name,
            $request->user()->id,
            $request->validated()['body']
        );

        $this->markChatRead($booking, BookingMessage::SENDER_MANAGER);

        return response()->json([
            'messages' => $this->chatMessagesPayload($booking, BookingMessage::SENDER_MANAGER),
        ]);
    }

    /**
     * Abort unless the current user manages the booking's unit (or is a superadmin).
     */
    protected function ensureCanManage(Request $request, Booking $booking): void
    {
        if ($booking->unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403, 'Unauthorized access to this booking.');
        }
    }
}

<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagerBookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    public function index(Request $request): View
    {
        $managedUnitIds = $request->user()->managedUnits()->pluck('id');

        $query = Booking::with(['unit', 'payments'])
            ->whereIn('unit_id', $managedUnitIds);

        if ($request->filled('status')) {
            $query->where('booking_status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                    ->orWhere('renter_name', 'like', "%{$search}%")
                    ->orWhere('renter_email', 'like', "%{$search}%");
            });
        }

        $bookings = $query->latest()->paginate(15)->withQueryString();

        return view('manager.bookings.index', compact('bookings'));
    }

    public function show(Request $request, Booking $booking): View
    {
        if ($booking->unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403, 'Unauthorized access to this booking.');
        }

        $booking->load([
            'unit',
            'payments.managerPaymentMethod',
            'payments.verifier',
            'statusHistories.changer',
            'notifications',
        ]);

        return view('manager.bookings.show', compact('booking'));
    }

    /**
     * Stream the renter's uploaded ID from protected storage to the owning manager.
     */
    public function downloadRenterId(Request $request, Booking $booking): StreamedResponse|RedirectResponse
    {
        $this->ensureCanManage($request, $booking);

        if (! $booking->renter_id_path || ! Storage::disk('local')->exists($booking->renter_id_path)) {
            return back()->with('error', 'No renter ID document was found for this booking.');
        }

        $extension = pathinfo($booking->renter_id_path, PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk('local')->download(
            $booking->renter_id_path,
            'renter-id-'.$booking->booking_reference.'.'.$extension
        );
    }

    /**
     * Mark (or clear) the manager's verification of the renter's uploaded ID.
     */
    public function verifyRenterId(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureCanManage($request, $booking);

        $verified = $request->boolean('verified', true);

        $booking->update([
            'renter_id_verified_at' => $verified ? now() : null,
            'renter_id_verified_by' => $verified ? $request->user()->id : null,
        ]);

        return back()->with('success', $verified
            ? 'Renter ID marked as verified.'
            : 'Renter ID verification cleared.');
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        try {
            $this->bookingService->approveBooking($booking, $request->user(), $request->input('remarks'));

            return back()->with('success', 'Booking approved! The renter has been notified to proceed with payment.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        if ($booking->unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        $request->validate([
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->bookingService->rejectBooking($booking, $request->user(), $request->input('remarks'));

            return back()->with('info', 'Booking declined. Renter has been notified.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Close a finished stay and settle the security deposit.
     */
    public function complete(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureCanManage($request, $booking);

        $validated = $request->validate([
            'deduction_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $deduction = round((float) ($validated['deduction_amount'] ?? 0), 2);

        try {
            $this->bookingService->closeStay(
                $booking,
                $request->user(),
                $deduction,
                $validated['notes'] ?? null
            );

            return back()->with('success', 'Stay closed. The renter has been notified of the security deposit settlement.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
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

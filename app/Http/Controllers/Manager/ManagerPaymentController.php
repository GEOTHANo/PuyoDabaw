<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerPaymentController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {}

    public function index(Request $request): View
    {
        $managedUnitIds = $request->user()->managedUnits()->pluck('id');

        $query = Payment::with(['booking.unit', 'managerPaymentMethod', 'verifier'])
            ->whereHas('booking', function ($q) use ($managedUnitIds) {
                $q->whereIn('unit_id', $managedUnitIds);
            });

        if ($request->filled('status')) {
            $query->where('payment_status', $request->query('status'));
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        return view('manager.payments.index', compact('payments'));
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'remarks' => ['nullable', 'string', 'max:500'],
            'unit_code' => ['nullable', 'string', 'max:100'],
            'access_instructions' => ['nullable', 'string', 'max:2000'],
        ]);

        $isApproved = $request->input('action') === 'approve';

        try {
            $this->bookingService->verifyPayment(
                $payment,
                $request->user(),
                $isApproved,
                $request->input('remarks'),
                $request->input('unit_code'),
                $request->input('access_instructions')
            );

            $msg = $isApproved
                ? 'Payment verified successfully! Reservation is now confirmed and confirmation email sent.'
                : 'Payment proof rejected. The renter has been requested to submit valid payment proof.';

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

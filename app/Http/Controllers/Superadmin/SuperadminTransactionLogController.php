<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuperadminTransactionLogController extends Controller
{
    /**
     * Payment statuses the superadmin can filter the ledger by.
     *
     * @var array<string, string>
     */
    private const STATUS_LABELS = [
        Payment::STATUS_PENDING => 'Pending',
        Payment::STATUS_SUBMITTED => 'Submitted',
        Payment::STATUS_PAID => 'Paid',
        Payment::STATUS_FAILED => 'Failed',
        Payment::STATUS_REJECTED => 'Rejected',
        Payment::STATUS_REFUNDED => 'Refunded',
    ];

    public function index(Request $request): View
    {
        $query = Payment::query()
            ->select('payments.*')
            ->join('bookings', 'payments.booking_id', '=', 'bookings.id')
            ->join('units', 'bookings.unit_id', '=', 'units.id')
            ->join('users as managers', 'units.manager_id', '=', 'managers.id')
            ->with(['booking.unit.manager', 'managerPaymentMethod', 'verifier']);

        if ($request->filled('manager')) {
            $query->where('managers.id', (int) $request->query('manager'));
        }

        if ($request->filled('status') && array_key_exists($request->query('status'), self::STATUS_LABELS)) {
            $query->where('payments.payment_status', $request->query('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('payments.created_at', '>=', $request->query('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('payments.created_at', '<=', $request->query('date_to'));
        }

        if ($request->filled('search')) {
            $search = '%'.$request->query('search').'%';
            $query->where(function ($sub) use ($search) {
                $sub->where('bookings.renter_name', 'like', $search)
                    ->orWhere('bookings.booking_reference', 'like', $search)
                    ->orWhere('payments.payment_reference', 'like', $search);
            });
        }

        $summary = [
            'total_count' => (clone $query)->count(),
            'total_amount' => (float) (clone $query)->sum('payments.amount'),
            'paid_amount' => (float) (clone $query)
                ->where('payments.payment_status', Payment::STATUS_PAID)
                ->sum('payments.amount'),
        ];

        // Sorted per manager so every host's transactions stay grouped together.
        $payments = $query
            ->orderBy('managers.name')
            ->orderByDesc('payments.created_at')
            ->paginate(20)
            ->withQueryString();

        $managers = User::where('role', 'manager')->orderBy('name')->get(['id', 'name', 'email']);
        $statuses = self::STATUS_LABELS;

        return view('superadmin.logs.transactions', compact('payments', 'managers', 'statuses', 'summary'));
    }
}

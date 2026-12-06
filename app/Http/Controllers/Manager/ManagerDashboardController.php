<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = $user->managerProfile;

        $managedUnits = $user->managedUnits()->with('unitType')->get();
        $managedUnitIds = $managedUnits->pluck('id');

        $totalUnits = $managedUnitIds->count();
        $activeUnits = $managedUnits->where('status', 'active')->count();

        $allManagerBookings = Booking::whereIn('unit_id', $managedUnitIds)->get();

        $pendingReviewBookings = $allManagerBookings
            ->where('booking_status', Booking::STATUS_PENDING_REVIEW)
            ->count();

        $pendingPaymentsCount = Payment::whereHas('booking', function ($q) use ($managedUnitIds) {
            $q->whereIn('unit_id', $managedUnitIds);
        })->where('payment_status', Payment::STATUS_SUBMITTED)->count();

        $confirmedBookingsCount = $allManagerBookings
            ->where('booking_status', Booking::STATUS_CONFIRMED)
            ->count();

        $paidBookings = $allManagerBookings->where('payment_status', Booking::PAYMENT_STATUS_PAID);
        $totalEarnings = $paidBookings->sum('total_amount');

        // Refundable security deposits currently held for upcoming or active stays
        $depositsHeld = $allManagerBookings
            ->where('security_deposit_status', Booking::DEPOSIT_STATUS_HELD)
            ->sum('security_deposit');

        // Stays that finished but are still waiting for the deposit to be released
        $pendingDepositReleases = $allManagerBookings
            ->where('security_deposit_status', Booking::DEPOSIT_STATUS_HELD)
            ->whereNotNull('checkout_confirmed_at')
            ->count();

        // ==============================================================
        // MONTHLY EARNINGS BREAKDOWN (per year, switchable)
        // ==============================================================
        $availableYears = $allManagerBookings
            ->map(fn (Booking $b) => Carbon::parse($b->check_in_date)->year)
            ->unique()
            ->sortDesc()
            ->values();

        if ($availableYears->isEmpty()) {
            $availableYears = collect([now()->year]);
        }

        $selectedYear = (int) $request->input('year', (int) now()->year);
        if (! $availableYears->contains($selectedYear)) {
            $selectedYear = (int) $availableYears->first();
        }

        $monthlyEarnings = [];
        $monthlyBookingCounts = [];
        $yearlyEarningsTotal = 0.0;

        for ($month = 1; $month <= 12; $month++) {
            $monthBookings = $paidBookings->filter(function (Booking $b) use ($selectedYear, $month) {
                $checkIn = Carbon::parse($b->check_in_date);

                return $checkIn->year === $selectedYear && $checkIn->month === $month;
            });

            $sum = (float) $monthBookings->sum('total_amount');
            $monthlyEarnings[$month] = $sum;
            $monthlyBookingCounts[$month] = $monthBookings->count();
            $yearlyEarningsTotal += $sum;
        }

        // Additional summary metrics
        $avgBookingValue = $paidBookings->count() > 0 ? ($totalEarnings / $paidBookings->count()) : 0;
        $avgStayLength = $allManagerBookings->count() > 0 ? $allManagerBookings->avg('night_count') : 0;
        $totalNightsBooked = $allManagerBookings->whereIn('booking_status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])->sum('night_count');
        $totalGuestsServed = $allManagerBookings->whereIn('booking_status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])->sum('guest_count');

        // ==============================================================
        // 1. TIME-SERIES TRENDS: WEEKS, MONTHS, YEARS
        // ==============================================================

        // A. WEEKS: Last 8 weeks
        $weeksLabels = [];
        $weeksBookings = [];
        $weeksRevenue = [];
        for ($i = 7; $i >= 0; $i--) {
            $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
            $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();

            $label = $i === 0 ? 'This Week' : $startOfWeek->format('M d');
            $weeksLabels[] = $label;

            $weekItems = $allManagerBookings->filter(function ($b) use ($startOfWeek, $endOfWeek) {
                return $b->created_at >= $startOfWeek && $b->created_at <= $endOfWeek;
            });

            $weeksBookings[] = $weekItems->count();
            $weeksRevenue[] = (float) $weekItems->where('payment_status', Booking::PAYMENT_STATUS_PAID)->sum('total_amount');
        }

        $weeksData = [
            'labels' => $weeksLabels,
            'bookings' => $weeksBookings,
            'revenue' => $weeksRevenue,
        ];

        // B. MONTHS: Last 12 months
        $monthsLabels = [];
        $monthsBookings = [];
        $monthsRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $year = $monthDate->year;
            $month = $monthDate->month;

            $monthsLabels[] = $monthDate->format('M Y');

            $monthItems = $allManagerBookings->filter(function ($b) use ($year, $month) {
                return $b->created_at->year === $year && $b->created_at->month === $month;
            });

            $monthsBookings[] = $monthItems->count();
            $monthsRevenue[] = (float) $monthItems->where('payment_status', Booking::PAYMENT_STATUS_PAID)->sum('total_amount');
        }

        $monthsData = [
            'labels' => $monthsLabels,
            'bookings' => $monthsBookings,
            'revenue' => $monthsRevenue,
        ];

        // C. YEARS: Last 3 years
        $yearsLabels = [];
        $yearsBookings = [];
        $yearsRevenue = [];
        for ($i = 2; $i >= 0; $i--) {
            $year = Carbon::now()->subYears($i)->year;
            $yearsLabels[] = (string) $year;

            $yearItems = $allManagerBookings->filter(function ($b) use ($year) {
                return $b->created_at->year === $year;
            });

            $yearsBookings[] = $yearItems->count();
            $yearsRevenue[] = (float) $yearItems->where('payment_status', Booking::PAYMENT_STATUS_PAID)->sum('total_amount');
        }

        $yearsData = [
            'labels' => $yearsLabels,
            'bookings' => $yearsBookings,
            'revenue' => $yearsRevenue,
        ];

        // ==============================================================
        // 2. PROPERTY PERFORMANCE (Bookings & Revenue per Unit)
        // ==============================================================
        $propLabels = [];
        $propBookings = [];
        $propRevenue = [];
        foreach ($managedUnits as $unit) {
            // Shortened label for clean chart presentation
            $propLabels[] = mb_strimwidth($unit->unit_name, 0, 22, '...');
            $uBookings = $allManagerBookings->where('unit_id', $unit->id);
            $propBookings[] = $uBookings->count();
            $propRevenue[] = (float) $uBookings->where('payment_status', Booking::PAYMENT_STATUS_PAID)->sum('total_amount');
        }

        $propertyData = [
            'labels' => $propLabels,
            'bookings' => $propBookings,
            'revenue' => $propRevenue,
        ];

        // ==============================================================
        // 3. BOOKING STATUS DISTRIBUTION
        // ==============================================================
        $statusLabels = ['Confirmed', 'Pending Review', 'Awaiting Payment', 'Payment Review', 'Cancelled / Other'];
        $statusCounts = [
            $allManagerBookings->where('booking_status', Booking::STATUS_CONFIRMED)->count(),
            $allManagerBookings->where('booking_status', Booking::STATUS_PENDING_REVIEW)->count(),
            $allManagerBookings->where('booking_status', Booking::STATUS_APPROVED_PENDING_PAYMENT)->count(),
            $allManagerBookings->where('booking_status', Booking::STATUS_PAYMENT_UNDER_REVIEW)->count(),
            $allManagerBookings->whereIn('booking_status', [Booking::STATUS_CANCELLED, Booking::STATUS_REJECTED])->count(),
        ];

        $statusData = [
            'labels' => $statusLabels,
            'counts' => $statusCounts,
            'colors' => ['#10B981', '#F59E0B', '#3B82F6', '#8B5CF6', '#EF4444'],
        ];

        // ==============================================================
        // 4. REVENUE BY PAYMENT METHOD
        // ==============================================================
        $managerPayments = Payment::with('booking')
            ->whereHas('booking', function ($q) use ($managedUnitIds) {
                $q->whereIn('unit_id', $managedUnitIds);
            })->where('payment_status', Payment::STATUS_PAID)->get();

        $paymentGrouped = $managerPayments->groupBy('payment_method');
        $paymentLabels = [];
        $paymentAmounts = [];
        $paymentCounts = [];
        foreach ($paymentGrouped as $methodName => $items) {
            $paymentLabels[] = $methodName ?: 'QR Transfer';
            // Sum the reservation cost only - refundable security deposits are not revenue
            $paymentAmounts[] = (float) $items->sum(fn (Payment $payment) => (float) $payment->booking->total_amount);
            $paymentCounts[] = $items->count();
        }

        if (empty($paymentLabels)) {
            $paymentLabels = ['GCash', 'Maya', 'BDO Bank Transfer'];
            $paymentAmounts = [0, 0, 0];
            $paymentCounts = [0, 0, 0];
        }

        $paymentMethodData = [
            'labels' => $paymentLabels,
            'amounts' => $paymentAmounts,
            'counts' => $paymentCounts,
            'colors' => ['#007DFE', '#00D632', '#52796F', '#84A98C', '#F59E0B'],
        ];

        // Feeds
        $recentBookings = Booking::with(['unit'])
            ->whereIn('unit_id', $managedUnitIds)
            ->latest()
            ->take(6)
            ->get();

        $pendingVerifications = Payment::with(['booking.unit', 'managerPaymentMethod'])
            ->whereHas('booking', function ($q) use ($managedUnitIds) {
                $q->whereIn('unit_id', $managedUnitIds);
            })
            ->where('payment_status', Payment::STATUS_SUBMITTED)
            ->latest()
            ->take(5)
            ->get();

        return view('manager.dashboard', compact(
            'user',
            'profile',
            'totalUnits',
            'activeUnits',
            'pendingReviewBookings',
            'pendingPaymentsCount',
            'confirmedBookingsCount',
            'totalEarnings',
            'depositsHeld',
            'pendingDepositReleases',
            'availableYears',
            'selectedYear',
            'monthlyEarnings',
            'monthlyBookingCounts',
            'yearlyEarningsTotal',
            'avgBookingValue',
            'avgStayLength',
            'totalNightsBooked',
            'totalGuestsServed',
            'weeksData',
            'monthsData',
            'yearsData',
            'propertyData',
            'statusData',
            'paymentMethodData',
            'recentBookings',
            'pendingVerifications'
        ));
    }
}

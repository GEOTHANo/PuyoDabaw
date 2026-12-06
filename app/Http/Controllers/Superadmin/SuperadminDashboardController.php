<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\ManagerProfile;
use App\Models\Payment;
use App\Models\Unit;
use App\Models\UnitType;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SuperadminDashboardController extends Controller
{
    public function index(): View
    {
        $totalManagers = User::where('role', 'manager')->count();
        $pendingVerifications = ManagerProfile::where('verification_status', 'pending')->count();
        $totalUnits = Unit::count();
        $activeUnits = Unit::where('status', 'active')->count();
        $totalRevenue = Booking::where('payment_status', Booking::PAYMENT_STATUS_PAID)->sum('total_amount');

        $pendingManagers = User::where('role', 'manager')
            ->whereHas('managerProfile', function ($query) {
                $query->where('verification_status', 'pending');
            })
            ->with('managerProfile')
            ->get();

        $recentManagers = User::with('managerProfile')->where('role', 'manager')->latest()->take(5)->get();

        [$chartLabels, $managerGrowthData, $platformEarningsData, $bookingsTrendData] = $this->monthlySeries();
        $bookingStatusData = $this->bookingStatusDistribution();
        $propertyTypeData = $this->propertyTypeMetrics();
        $paymentMethodData = $this->paymentChannelMetrics();
        $topManagersData = $this->topManagersMetrics();
        $securityActivityData = $this->securityActivityMetrics();

        return view('superadmin.dashboard', compact(
            'totalManagers',
            'pendingVerifications',
            'pendingManagers',
            'totalUnits',
            'activeUnits',
            'totalRevenue',
            'recentManagers',
            'chartLabels',
            'managerGrowthData',
            'platformEarningsData',
            'bookingsTrendData',
            'bookingStatusData',
            'propertyTypeData',
            'paymentMethodData',
            'topManagersData',
            'securityActivityData'
        ));
    }

    /**
     * Monthly series for the last 12 months.
     *
     * @return array{
     *     0: Collection<int, string>,
     *     1: Collection<int, int>,
     *     2: Collection<int, float>,
     *     3: array{total: Collection<int, int>, confirmed: Collection<int, int>}
     * }
     */
    private function monthlySeries(): array
    {
        $months = collect(range(11, 0))->map(fn (int $offset) => now()->subMonths($offset)->startOfMonth());
        $windowStart = $months->first()->copy()->startOfMonth();
        $windowEnd = $months->last()->copy()->endOfMonth();

        $labels = $months->map(fn ($month) => $month->format('M y'));

        $managersByMonth = User::where('role', 'manager')
            ->whereBetween('created_at', [$windowStart, $windowEnd])
            ->get(['id', 'created_at'])
            ->groupBy(fn (User $user) => $user->created_at->format('Y-m'));

        $paidBookingsByMonth = Booking::where('payment_status', Booking::PAYMENT_STATUS_PAID)
            ->whereBetween('check_in_date', [$windowStart->toDateString(), $windowEnd->toDateString()])
            ->get(['id', 'check_in_date', 'total_amount'])
            ->groupBy(fn (Booking $booking) => $booking->check_in_date->format('Y-m'));

        $createdBookingsByMonth = Booking::whereBetween('created_at', [$windowStart, $windowEnd])
            ->get(['id', 'created_at', 'booking_status'])
            ->groupBy(fn (Booking $booking) => $booking->created_at->format('Y-m'));

        $managerGrowth = $months->map(function ($month) use ($managersByMonth): int {
            return ($managersByMonth->get($month->format('Y-m')) ?? collect())->count();
        });

        $platformEarnings = $months->map(function ($month) use ($paidBookingsByMonth): float {
            return (float) ($paidBookingsByMonth->get($month->format('Y-m')) ?? collect())->sum('total_amount');
        });

        $totalBookings = $months->map(function ($month) use ($createdBookingsByMonth): int {
            return ($createdBookingsByMonth->get($month->format('Y-m')) ?? collect())->count();
        });

        $confirmedBookings = $months->map(function ($month) use ($createdBookingsByMonth): int {
            return ($createdBookingsByMonth->get($month->format('Y-m')) ?? collect())
                ->whereIn('booking_status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED])
                ->count();
        });

        return [
            $labels,
            $managerGrowth,
            $platformEarnings,
            [
                'total' => $totalBookings,
                'confirmed' => $confirmedBookings,
            ],
        ];
    }

    /**
     * Platform-wide reservation status counts.
     *
     * @return array{labels: list<string>, counts: list<int>, colors: list<string>}
     */
    private function bookingStatusDistribution(): array
    {
        $countsByStatus = Booking::query()
            ->selectRaw('booking_status, COUNT(*) as aggregate')
            ->groupBy('booking_status')
            ->pluck('aggregate', 'booking_status');

        return [
            'labels' => [
                'Confirmed',
                'Completed',
                'Pending Review',
                'Awaiting Payment',
                'Payment Review',
                'Cancelled / Rejected',
            ],
            'counts' => [
                (int) ($countsByStatus[Booking::STATUS_CONFIRMED] ?? 0),
                (int) ($countsByStatus[Booking::STATUS_COMPLETED] ?? 0),
                (int) ($countsByStatus[Booking::STATUS_PENDING_REVIEW] ?? 0),
                (int) ($countsByStatus[Booking::STATUS_APPROVED_PENDING_PAYMENT] ?? 0),
                (int) ($countsByStatus[Booking::STATUS_PAYMENT_UNDER_REVIEW] ?? 0),
                (int) (($countsByStatus[Booking::STATUS_CANCELLED] ?? 0) + ($countsByStatus[Booking::STATUS_REJECTED] ?? 0)),
            ],
            'colors' => ['#10B981', '#84A98C', '#F59E0B', '#3B82F6', '#8B5CF6', '#EF4444'],
        ];
    }

    /**
     * Listed properties and bookings grouped by property category.
     *
     * @return array{labels: list<string>, units: list<int>, bookings: list<int>}
     */
    private function propertyTypeMetrics(): array
    {
        $unitTypes = UnitType::withCount('units')
            ->orderBy('type_name')
            ->get(['id', 'type_name']);

        $bookingsByType = Booking::query()
            ->join('units', 'bookings.unit_id', '=', 'units.id')
            ->selectRaw('units.unit_type_id, COUNT(bookings.id) as bookings_count')
            ->groupBy('units.unit_type_id')
            ->pluck('bookings_count', 'units.unit_type_id');

        $labels = [];
        $units = [];
        $bookings = [];

        foreach ($unitTypes as $unitType) {
            $labels[] = Str::limit($unitType->type_name, 22);
            $units[] = (int) $unitType->units_count;
            $bookings[] = (int) ($bookingsByType[$unitType->id] ?? 0);
        }

        return [
            'labels' => $labels,
            'units' => $units,
            'bookings' => $bookings,
        ];
    }

    /**
     * Verified paid platform revenue grouped by payment channel.
     *
     * @return array{labels: list<string>, amounts: list<float>, counts: list<int>, colors: list<string>}
     */
    private function paymentChannelMetrics(): array
    {
        $paidPayments = Payment::with(['booking:id,total_amount'])
            ->where('payment_status', Payment::STATUS_PAID)
            ->get(['id', 'booking_id', 'payment_method', 'amount']);

        $grouped = $paidPayments->groupBy(fn (Payment $payment) => $payment->payment_method ?: 'QR Transfer');

        $labels = [];
        $amounts = [];
        $counts = [];

        foreach ($grouped as $method => $items) {
            $labels[] = (string) $method;
            // Count reservation revenue only; refundable security deposits are excluded.
            $amounts[] = (float) $items->sum(fn (Payment $payment) => (float) ($payment->booking?->total_amount ?? $payment->amount));
            $counts[] = $items->count();
        }

        if ($labels === []) {
            $labels = ['GCash', 'Maya', 'Bank Transfer'];
            $amounts = [0.0, 0.0, 0.0];
            $counts = [0, 0, 0];
        }

        return [
            'labels' => $labels,
            'amounts' => $amounts,
            'counts' => $counts,
            'colors' => ['#007DFE', '#00D632', '#52796F', '#84A98C', '#F59E0B', '#8B5CF6'],
        ];
    }

    /**
     * Top performing host managers ranked by verified paid booking revenue.
     *
     * @return array{labels: list<string>, revenue: list<float>, bookings: list<int>}
     */
    private function topManagersMetrics(): array
    {
        $rows = Booking::query()
            ->join('units', 'bookings.unit_id', '=', 'units.id')
            ->join('users', 'units.manager_id', '=', 'users.id')
            ->leftJoin('manager_profiles', 'users.id', '=', 'manager_profiles.user_id')
            ->where('bookings.payment_status', Booking::PAYMENT_STATUS_PAID)
            ->selectRaw('users.id, users.name, manager_profiles.business_name, COUNT(bookings.id) as bookings_count, SUM(bookings.total_amount) as revenue')
            ->groupBy('users.id', 'users.name', 'manager_profiles.business_name')
            ->orderByDesc('revenue')
            ->limit(6)
            ->get();

        $labels = [];
        $revenue = [];
        $bookings = [];

        foreach ($rows as $row) {
            $displayName = $row->business_name ?: $row->name;
            $labels[] = Str::limit((string) $displayName, 22);
            $revenue[] = (float) $row->revenue;
            $bookings[] = (int) $row->bookings_count;
        }

        return [
            'labels' => $labels,
            'revenue' => $revenue,
            'bookings' => $bookings,
        ];
    }

    /**
     * Daily audit trail counts over the last 14 days.
     *
     * @return array{labels: list<string>, logins: list<int>, alerts: list<int>, changes: list<int>}
     */
    private function securityActivityMetrics(): array
    {
        $days = collect(range(13, 0))->map(fn (int $offset) => now()->subDays($offset)->startOfDay());
        $windowStart = $days->first()->copy()->startOfDay();

        $logsByDay = AuditLog::where('created_at', '>=', $windowStart)
            ->get(['id', 'event', 'created_at'])
            ->groupBy(fn (AuditLog $log) => $log->created_at->format('Y-m-d'));

        $labels = [];
        $logins = [];
        $alerts = [];
        $changes = [];

        foreach ($days as $day) {
            $labels[] = $day->format('M d');
            $dayLogs = $logsByDay->get($day->format('Y-m-d')) ?? collect();

            $logins[] = $dayLogs->where('event', AuditLog::EVENT_LOGIN_SUCCESS)->count();
            $alerts[] = $dayLogs->whereIn('event', [
                AuditLog::EVENT_LOGIN_FAILED,
                AuditLog::EVENT_LOGIN_BLOCKED,
                AuditLog::EVENT_ACCOUNT_LOCKED,
            ])->count();
            $changes[] = $dayLogs->whereIn('event', [
                AuditLog::EVENT_UNIT_CREATED,
                AuditLog::EVENT_UNIT_STATUS_CHANGED,
                AuditLog::EVENT_UNIT_DELETED,
                AuditLog::EVENT_ACCOUNT_UNLOCKED,
            ])->count();
        }

        return [
            'labels' => $labels,
            'logins' => $logins,
            'alerts' => $alerts,
            'changes' => $changes,
        ];
    }
}

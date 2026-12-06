<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $managedUnits = $user->managedUnits()->get();
        $managedUnitIds = $managedUnits->pluck('id');

        // Selected month & year (default to current)
        $year = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);

        // Validate bounds
        if ($month < 1 || $month > 12) {
            $month = (int) now()->month;
        }
        if ($year < 2020 || $year > 2040) {
            $year = (int) now()->year;
        }

        $currentDate = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $prevMonthDate = $currentDate->copy()->subMonth();
        $nextMonthDate = $currentDate->copy()->addMonth();

        // Optional filter by specific unit
        $selectedUnitId = $request->input('unit_id');
        $activeUnitIds = $selectedUnitId ? collect([(int) $selectedUnitId]) : $managedUnitIds;

        $startOfMonth = $currentDate->copy()->startOfMonth();
        $endOfMonth = $currentDate->copy()->endOfMonth();

        // Query bookings overlapping with this month
        $bookings = Booking::with(['unit.unitType'])
            ->whereIn('unit_id', $activeUnitIds)
            ->whereIn('booking_status', Booking::OCCUPYING_STATUSES)
            ->where('check_in_date', '<', $endOfMonth->copy()->addDay()->toDateString())
            ->where('check_out_date', '>', $startOfMonth->toDateString())
            ->get();

        // Track which (unit, renter) pairs repeat inside this month so the
        // calendar can visually connect stays that belong to the same guest.
        $renterGroupCounts = $bookings
            ->groupBy(fn (Booking $b) => $b->unit_id.'|'.$b->renter_email)
            ->map->count();

        $bookings->each(function (Booking $b) use ($renterGroupCounts) {
            $b->setAttribute('renter_stay_count', $renterGroupCounts[$b->unit_id.'|'.$b->renter_email] ?? 1);
            $b->setAttribute('has_linked_stay', ($renterGroupCounts[$b->unit_id.'|'.$b->renter_email] ?? 1) > 1);
        });

        // Calendar Grid computation (Starting Sunday)
        $startOfGrid = $startOfMonth->copy()->startOfWeek(Carbon::SUNDAY);
        $endOfGrid = $endOfMonth->copy()->endOfWeek(Carbon::SATURDAY);

        // One colour per unit so a manager with several units can tell them
        // apart at a glance; every stay on the same unit shares that colour.
        $palette = ['#8B5CF6', '#0EA5E9', '#F59E0B', '#EC4899', '#10B981', '#EF4444', '#6366F1', '#14B8A6', '#F97316', '#A855F7'];
        $legendItems = [];
        $groupColors = [];
        $colorIndex = 0;

        foreach ($bookings as $b) {
            $unitKey = (string) $b->unit_id;

            // One colour per unit so a manager with several units can tell them
            // apart at a glance; every stay on the same unit shares that colour.
            if (! isset($groupColors[$unitKey])) {
                $groupColors[$unitKey] = $palette[$colorIndex % count($palette)];
                $colorIndex++;

                $legendItems[$unitKey] = [
                    'unit_id' => $b->unit->id,
                    'unit_name' => $b->unit->unit_name,
                    'color' => $groupColors[$unitKey],
                ];
            }

            $b->setAttribute('line_color', $groupColors[$unitKey]);
        }

        // A stay spans from its check-in day through its check-out day
        // (inclusive), so a 2-night stay Oct 5-7 covers 3 day cells.
        // Build the weeks matrix (each week = 7 day columns) so the view can
        // place a single bar across multiple columns/rows using grid coordinates.
        $weeks = [];
        $cursor = $startOfGrid->copy();

        while ($cursor->lte($endOfGrid)) {
            $week = [];

            for ($col = 0; $col < 7; $col++) {
                $dateKey = $cursor->format('Y-m-d');

                $dayBookings = $bookings->filter(function ($b) use ($cursor) {
                    $checkIn = Carbon::parse($b->check_in_date)->startOfDay();
                    $checkOut = Carbon::parse($b->check_out_date)->startOfDay();

                    return $cursor->gte($checkIn) && $cursor->lt($checkOut);
                })->values();

                $checkIns = $bookings->filter(
                    fn ($b) => Carbon::parse($b->check_in_date)->isSameDay($cursor)
                )->values();

                $checkOuts = $bookings->filter(
                    fn ($b) => Carbon::parse($b->check_out_date)->isSameDay($cursor)
                )->values();

                $week[] = [
                    'date' => $cursor->copy(),
                    'dateKey' => $dateKey,
                    'dayNumber' => $cursor->day,
                    'isCurrentMonth' => $cursor->month === $month,
                    'isToday' => $cursor->isToday(),
                    'bookings' => $dayBookings,
                    'bookingCount' => $dayBookings->count(),
                    'checkIns' => $checkIns,
                    'checkOuts' => $checkOuts,
                ];

                $cursor->addDay();
            }

            $weeks[] = $week;
        }

        // Assign each booking a lane per week so overlapping stays stack instead
        // of covering each other, and compute its start/end column within the week.
        $bookingBars = [];

        foreach ($weeks as $rowIndex => $week) {
            $weekStart = $week[0]['date']->copy();
            $weekEnd = $week[6]['date']->copy();

            // Lane occupancy: lane index => set of occupied column indexes.
            $laneColumns = [];

            // Sort so longer / earlier stays claim the first lanes consistently.
            $weekBookings = $bookings->filter(function ($b) use ($weekStart, $weekEnd) {
                $checkIn = Carbon::parse($b->check_in_date)->startOfDay();

                return $checkIn->lte($weekEnd) && Carbon::parse($b->check_out_date)->startOfDay()->gte($weekStart);
            })->sortBy(fn ($b) => Carbon::parse($b->check_in_date))->values();

            foreach ($weekBookings as $b) {
                $checkIn = Carbon::parse($b->check_in_date)->startOfDay();
                $checkOut = Carbon::parse($b->check_out_date)->startOfDay();

                // Clamp the stay into this week's visible range.
                $barStart = $checkIn->lt($weekStart) ? $weekStart->copy() : $checkIn->copy();
                $barEnd = $checkOut->gt($weekEnd) ? $weekEnd->copy() : $checkOut->copy();

                $colStart = (int) $weekStart->diffInDays($barStart) + 1;
                $colEnd = (int) $weekStart->diffInDays($barEnd) + 2;

                // Find the first lane with no column overlap.
                $lane = 0;
                while (true) {
                    $occupied = $laneColumns[$lane] ?? [];
                    $conflict = false;

                    for ($c = $colStart; $c < $colEnd; $c++) {
                        if (in_array($c, $occupied, true)) {
                            $conflict = true;
                            break;
                        }
                    }

                    if (! $conflict) {
                        break;
                    }

                    $lane++;
                }

                for ($c = $colStart; $c < $colEnd; $c++) {
                    $laneColumns[$lane][] = $c;
                }

                $bookingBars[] = [
                    'row' => $rowIndex + 1,
                    'colStart' => $colStart,
                    'colEnd' => $colEnd,
                    'lane' => $lane,
                    'continuesLeft' => $checkIn->lt($weekStart),
                    'continuesRight' => $checkOut->gt($weekEnd),
                    'linked' => $b->has_linked_stay ?? false,
                    'stayCount' => $b->renter_stay_count ?? 1,
                    'color' => $b->line_color,
                    'booking' => $b,
                ];
            }
        }

        // Summary metrics for the selected month
        $monthBookings = $bookings->filter(function ($b) use ($startOfMonth, $endOfMonth) {
            return Carbon::parse($b->check_in_date)->lte($endOfMonth) && Carbon::parse($b->check_out_date)->gte($startOfMonth);
        });

        $confirmedMonthBookings = $monthBookings->whereIn('booking_status', [Booking::STATUS_CONFIRMED, Booking::STATUS_COMPLETED]);
        $totalRevenue = $confirmedMonthBookings->sum('total_amount');
        $totalNights = $confirmedMonthBookings->sum('night_count');

        return view('manager.calendar.index', compact(
            'managedUnits',
            'selectedUnitId',
            'currentDate',
            'prevMonthDate',
            'nextMonthDate',
            'weeks',
            'bookingBars',
            'legendItems',
            'monthBookings',
            'totalRevenue',
            'totalNights'
        ));
    }
}

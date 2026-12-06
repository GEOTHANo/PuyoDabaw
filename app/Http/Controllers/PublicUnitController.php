<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\UnitType;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicUnitController extends Controller
{
    public function index(Request $request): View
    {
        $categories = UnitType::active()->get();

        $filtersApplied = $request->anyFilled(['category', 'city', 'check_in', 'check_out', 'guests']);
        $browseAll = $request->boolean('all');

        // Search / browse mode: filtered, paginated catalog grid
        if ($filtersApplied || $browseAll) {
            $query = Unit::with(['images', 'unitType', 'manager.managerProfile'])
                ->where('status', 'active');

            // Filter by category
            if ($request->filled('category')) {
                $query->where('unit_type_id', $request->query('category'));
            }

            // Filter by destination / city
            if ($request->filled('city')) {
                $query->where('city', 'like', '%'.$request->query('city').'%');
            }

            // Filter by guests capacity
            if ($request->filled('guests')) {
                $query->where('capacity', '>=', (int) $request->query('guests'));
            }

            // Filter by date availability
            if ($request->filled('check_in') && $request->filled('check_out')) {
                $checkIn = $request->query('check_in');
                $checkOut = $request->query('check_out');

                $query->whereDoesntHave('bookings', function ($bQuery) use ($checkIn, $checkOut) {
                    $bQuery->whereNotIn('booking_status', ['rejected', 'cancelled'])
                        ->where('check_in_date', '<', $checkOut)
                        ->where('check_out_date', '>', $checkIn);
                })->whereDoesntHave('availabilityBlocks', function ($aQuery) use ($checkIn, $checkOut) {
                    $aQuery->where('start_date', '<', $checkOut)
                        ->where('end_date', '>', $checkIn);
                });
            }

            $units = $query->latest()->paginate(12)->withQueryString();

            return view('public.units.index', compact('units', 'categories'));
        }

        // Landing mode: curated sections (only sections with matching properties)
        $popular = Unit::with(['images', 'unitType', 'manager.managerProfile'])
            ->active()
            ->where(function ($q) {
                $q->where('city', 'like', '%Davao%')
                    ->orWhere('province', 'like', '%Davao%');
            })
            ->withCount(['bookings as active_bookings_count' => function ($bQuery) {
                $bQuery->whereNotIn('booking_status', ['rejected', 'cancelled']);
            }])
            ->orderByDesc('active_bookings_count')
            ->latest()
            ->take(8)
            ->get();

        $recentlyAdded = Unit::with(['images', 'unitType', 'manager.managerProfile'])
            ->active()
            ->when($popular->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $popular->pluck('id')))
            ->latest()
            ->take(4)
            ->get();

        $totalActive = Unit::active()->count();

        return view('public.units.index', compact('categories', 'popular', 'recentlyAdded', 'totalActive'));
    }

    public function show(Unit $unit): View
    {
        if ($unit->status !== 'active') {
            abort(404, 'Property is currently not listed.');
        }

        $unit->load(['images', 'unitType', 'manager.managerProfile', 'reviews']);

        // Load booked dates and blocks to disable in calendar
        $disabledRanges = [];

        foreach ($unit->bookings()->whereNotIn('booking_status', ['rejected', 'cancelled'])->get() as $b) {
            $disabledRanges[] = [
                'from' => $b->check_in_date->toDateString(),
                'to' => $b->check_out_date->toDateString(),
            ];
        }

        foreach ($unit->availabilityBlocks as $block) {
            $disabledRanges[] = [
                'from' => $block->start_date->toDateString(),
                'to' => $block->end_date->toDateString(),
            ];
        }

        $googleMapsApiKey = config('services.google.maps_api_key', env('GOOGLE_MAPS_API_KEY'));

        $reviewCount = $unit->reviews->count();
        $averageRating = $reviewCount > 0 ? round($unit->reviews->avg('rating'), 1) : null;

        return view('public.units.show', compact('unit', 'disabledRanges', 'googleMapsApiKey', 'reviewCount', 'averageRating'));
    }

    public function map(): View
    {
        $units = Unit::with('images')
            ->active()
            ->get()
            ->map(fn (Unit $unit): array => [
                'id' => $unit->id,
                'name' => $unit->unit_name,
                'city' => $unit->city,
                'price' => (float) $unit->price_per_night,
                'capacity' => $unit->capacity,
                'image' => $unit->primary_image_url,
                'url' => route('units.show', $unit),
                'lat' => $unit->latitude,
                'lng' => $unit->longitude,
            ])
            ->values();

        return view('public.units.map', compact('units'));
    }

    public function checkAvailability(Request $request, Unit $unit): JsonResponse
    {
        $request->validate([
            'check_in' => ['required', 'date'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guests' => ['nullable', 'integer', 'min:1'],
        ]);

        $checkIn = Carbon::parse($request->check_in);
        $checkOut = Carbon::parse($request->check_out);

        if ($request->filled('guests') && $request->guests > $unit->capacity) {
            return response()->json([
                'available' => false,
                'message' => "Maximum capacity for this unit is {$unit->capacity} guests.",
            ], 422);
        }

        $isAvailable = $unit->isAvailableForDates($checkIn->toDateString(), $checkOut->toDateString());

        if (! $isAvailable) {
            return response()->json([
                'available' => false,
                'message' => 'Selected dates are already booked or reserved.',
            ]);
        }

        $nightCount = $checkIn->diffInDays($checkOut);
        $nightlyTotal = $nightCount * $unit->price_per_night;
        $cleaningFee = $unit->cleaning_fee;
        $grandTotal = $nightlyTotal + $cleaningFee;

        return response()->json([
            'available' => true,
            'night_count' => $nightCount,
            'nightly_rate' => $unit->price_per_night,
            'nightly_total' => $nightlyTotal,
            'cleaning_fee' => $cleaningFee,
            'total_amount' => $grandTotal,
        ]);
    }
}

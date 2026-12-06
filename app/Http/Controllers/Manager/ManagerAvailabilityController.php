<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAvailabilityBlockRequest;
use App\Models\Unit;
use App\Models\UnitAvailabilityBlock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerAvailabilityController extends Controller
{
    public function index(Request $request, Unit $unit): View
    {
        if ($unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        $blocks = $unit->availabilityBlocks()->latest()->get();

        return view('manager.availability.index', compact('unit', 'blocks'));
    }

    public function store(StoreAvailabilityBlockRequest $request, Unit $unit): RedirectResponse
    {
        if ($unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        $startDate = $request->validated('start_date');
        $endDate = $request->validated('end_date');

        // Check for conflicting confirmed bookings
        $hasOverlap = $unit->bookings()
            ->whereNotIn('booking_status', ['rejected', 'cancelled'])
            ->where(function ($q) use ($startDate, $endDate) {
                $q->where('check_in_date', '<', $endDate)
                    ->where('check_out_date', '>', $startDate);
            })->exists();

        if ($hasOverlap) {
            return back()->with('error', 'Cannot block these dates because an active or confirmed booking exists within this range.');
        }

        UnitAvailabilityBlock::create([
            'unit_id' => $unit->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reason' => $request->validated('reason'),
            'created_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Date block added successfully.');
    }

    public function destroy(Request $request, Unit $unit, UnitAvailabilityBlock $block): RedirectResponse
    {
        if ($unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        if ($block->unit_id !== $unit->id) {
            abort(400);
        }

        $block->delete();

        return back()->with('success', 'Date block removed.');
    }
}

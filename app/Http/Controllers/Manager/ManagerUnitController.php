<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUnitRequest;
use App\Http\Requests\UpdateUnitRequest;
use App\Models\Booking;
use App\Models\Unit;
use App\Models\UnitImage;
use App\Models\UnitType;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ManagerUnitController extends Controller
{
    public function __construct(
        protected AuditLogger $auditLogger
    ) {}

    public function index(Request $request): View
    {
        $units = $request->user()
            ->managedUnits()
            ->with(['unitType', 'primaryImage'])
            ->withCount('bookings')
            ->latest()
            ->paginate(10);

        return view('manager.units.index', compact('units'));
    }

    public function create(): View
    {
        $unitTypes = UnitType::active()->get();
        $amenities = Unit::AMENITIES;
        $googleMapsApiKey = config('services.google.maps_api_key', env('GOOGLE_MAPS_API_KEY'));

        return view('manager.units.create', compact('unitTypes', 'amenities', 'googleMapsApiKey'));
    }

    public function store(StoreUnitRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['manager_id'] = $request->user()->id;

        $unit = DB::transaction(function () use ($request, $validated) {
            $unit = Unit::create($validated);

            if ($request->hasFile('images')) {
                $isFirst = true;
                foreach ($request->file('images') as $index => $imageFile) {
                    $path = $imageFile->store('units', 'public');
                    UnitImage::create([
                        'unit_id' => $unit->id,
                        'image_path' => $path,
                        'caption' => null,
                        'is_primary' => $isFirst,
                        'sort_order' => $index,
                    ]);
                    $isFirst = false;
                }
            }

            return $unit;
        });

        $this->auditLogger->unitCreated($request->user(), $unit, $request);

        return redirect()->route('manager.units.index')->with('success', 'Rental property created successfully!');
    }

    public function edit(Request $request, Unit $unit): View
    {
        if ($unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403, 'Unauthorized access to this unit.');
        }

        $unitTypes = UnitType::active()->get();
        $amenities = Unit::AMENITIES;
        $googleMapsApiKey = config('services.google.maps_api_key', env('GOOGLE_MAPS_API_KEY'));

        return view('manager.units.edit', compact('unit', 'unitTypes', 'amenities', 'googleMapsApiKey'));
    }

    public function update(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
        if ($unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403, 'Unauthorized access to this unit.');
        }

        $previousStatus = $unit->status;

        DB::transaction(function () use ($request, $unit) {
            $unit->update($request->validated());

            if ($request->hasFile('images')) {
                $hasExistingPrimary = $unit->images()->where('is_primary', true)->exists();
                $existingCount = $unit->images()->count();

                foreach ($request->file('images') as $idx => $imageFile) {
                    $path = $imageFile->store('units', 'public');
                    UnitImage::create([
                        'unit_id' => $unit->id,
                        'image_path' => $path,
                        'is_primary' => ! $hasExistingPrimary && $idx === 0,
                        'sort_order' => $existingCount + $idx,
                    ]);
                }
            }
        });

        if ($request->user()->isManager() && $previousStatus !== $unit->status) {
            $this->auditLogger->unitStatusChanged(
                $request->user(),
                $unit,
                (string) $previousStatus,
                (string) $unit->status,
                $request
            );
        }

        return redirect()->route('manager.units.index')->with('success', 'Rental property updated successfully!');
    }

    public function setPrimaryImage(Request $request, Unit $unit, UnitImage $image): RedirectResponse
    {
        if ($unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        if ($image->unit_id !== $unit->id) {
            abort(400, 'Image does not belong to this unit.');
        }

        $unit->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Primary photo updated.');
    }

    public function destroyImage(Request $request, Unit $unit, UnitImage $image): RedirectResponse
    {
        if ($unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403);
        }

        if ($image->unit_id !== $unit->id) {
            abort(400, 'Image does not belong to this unit.');
        }

        if (! str_starts_with($image->image_path, 'http')) {
            Storage::disk('public')->delete($image->image_path);
        }

        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            $newPrimary = $unit->images()->first();
            if ($newPrimary) {
                $newPrimary->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Photo removed.');
    }

    public function destroy(Request $request, Unit $unit): RedirectResponse
    {
        if ($unit->manager_id !== $request->user()->id && ! $request->user()->isSuperadmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Prevent deletion if active or confirmed bookings exist
        $hasActiveBookings = $unit->bookings()
            ->whereIn('booking_status', [
                Booking::STATUS_PENDING_REVIEW,
                Booking::STATUS_APPROVED_PENDING_PAYMENT,
                Booking::STATUS_PAYMENT_UNDER_REVIEW,
                Booking::STATUS_CONFIRMED,
            ])->exists();

        if ($hasActiveBookings) {
            return back()->with('error', 'Cannot delete this property because it has active or confirmed reservations. Please complete or cancel them first, or change property status to Inactive/Maintenance.');
        }

        $unitName = $unit->unit_name;

        DB::transaction(function () use ($unit) {
            // Delete associated local image files from disk
            foreach ($unit->images as $img) {
                if (! str_starts_with($img->image_path, 'http')) {
                    Storage::disk('public')->delete($img->image_path);
                }
            }

            // Clean up any historical/cancelled bookings and their dependent records
            foreach ($unit->bookings as $booking) {
                $booking->payments()->delete();
                $booking->statusHistories()->delete();
                $booking->accessCodes()->delete();
                $booking->notifications()->delete();
                $booking->delete();
            }

            // Delete availability blocks and images records
            $unit->availabilityBlocks()->delete();
            $unit->images()->delete();

            // Delete unit
            $unit->delete();
        });

        if ($request->user()->isManager()) {
            $this->auditLogger->unitDeleted($request->user(), $unitName, $request);
        }

        return redirect()->route('manager.units.index')->with('success', "Property \"{$unitName}\" deleted successfully.");
    }
}

<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUnitTypeRequest;
use App\Models\UnitType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SuperadminUnitTypeController extends Controller
{
    public function index(): View
    {
        $types = UnitType::withCount('units')->latest()->get();

        return view('superadmin.unit_types.index', compact('types'));
    }

    public function store(StoreUnitTypeRequest $request): RedirectResponse
    {
        UnitType::create($request->validated());

        return back()->with('success', 'Property category created successfully.');
    }

    public function update(StoreUnitTypeRequest $request, UnitType $unitType): RedirectResponse
    {
        $unitType->update($request->validated());

        return back()->with('success', 'Property category updated successfully.');
    }

    public function toggleActive(UnitType $unitType): RedirectResponse
    {
        $unitType->update(['is_active' => ! $unitType->is_active]);
        $status = $unitType->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Property category {$status}.");
    }

    public function destroy(UnitType $unitType): RedirectResponse
    {
        // Prevent deletion of categories referenced by existing properties
        if ($unitType->units()->exists()) {
            return back()->with('error', "Cannot delete category '{$unitType->type_name}' because {$unitType->units()->count()} properties are currently assigned to it. Deactivate the category instead or reassign the properties first.");
        }

        $unitType->delete();

        return back()->with('success', 'Property category deleted successfully.');
    }
}

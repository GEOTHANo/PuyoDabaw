@extends('layouts.portal')

@section('title', 'Manage Properties - Airbnb')
@section('header_title', 'My Rental Properties')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Your Listed Properties</h1>
            <p class="text-xs text-slate-400 mt-0.5">Manage your vacation units, photo galleries, map coordinates, and availability blocks.</p>
        </div>

        <a href="{{ route('manager.units.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md shadow-rose-950 transition-all shrink-0">
            <i class="fa-solid fa-plus"></i>
            <span>Add Property</span>
        </a>
    </div>

    <!-- Properties Grid / Table -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden">
        @if($units->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 uppercase tracking-wider text-[10px] text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-6">Property</th>
                            <th class="py-3 px-6">Category</th>
                            <th class="py-3 px-6">Location</th>
                            <th class="py-3 px-6">Capacity</th>
                            <th class="py-3 px-6">Nightly Rate</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($units as $unit)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-14 h-11 rounded-lg overflow-hidden bg-slate-800 shrink-0 border border-slate-700">
                                            <img src="{{ $unit->primary_image_url }}" alt="{{ $unit->unit_name }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <a href="{{ route('units.show', $unit) }}" target="_blank" class="font-bold text-white hover:text-rose-400 transition-colors text-sm">
                                                {{ $unit->unit_name }}
                                            </a>
                                            <div class="text-[11px] text-slate-400 mt-0.5">
                                                {{ $unit->bookings_count }} bookings &bull; {{ $unit->images->count() }} photos
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-800 text-slate-300 border border-slate-700">
                                        {{ $unit->unitType->type_name }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-slate-200">{{ $unit->city }}</div>
                                    <div class="text-[10px] text-slate-500 truncate max-w-xs">{{ $unit->address }}</div>
                                </td>
                                <td class="py-4 px-6 font-medium">
                                    {{ $unit->capacity }} guests ({{ $unit->bedrooms }} bd, {{ $unit->bathrooms }} ba)
                                </td>
                                <td class="py-4 px-6 font-bold text-white">
                                    ₱{{ number_format($unit->price_per_night, 2) }}
                                    @if($unit->cleaning_fee > 0)
                                        <div class="text-[10px] text-slate-400 font-normal">+ ₱{{ number_format($unit->cleaning_fee, 0) }} clean</div>
                                    @endif
                                    @if($unit->security_deposit > 0)
                                        <div class="text-[10px] text-slate-400 font-normal">+ ₱{{ number_format($unit->security_deposit, 0) }} deposit</div>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $unit->status === 'active' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : ($unit->status === 'draft' ? 'bg-amber-950 text-amber-400 border border-amber-800' : 'bg-slate-800 text-slate-400 border border-slate-700') }}">
                                        {{ $unit->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('manager.units.availability.index', $unit) }}" title="Manage Calendar / Block Dates" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition-colors">
                                            <i class="fa-regular fa-calendar-xmark"></i>
                                        </a>

                                        <a href="{{ route('manager.units.edit', $unit) }}" title="Edit Property" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition-colors">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form method="POST" action="{{ route('manager.units.destroy', $unit) }}" class="inline" data-confirm="Delete property &quot;{{ addslashes($unit->unit_name) }}&quot;? This cannot be undone." onsubmit="return showConfirmModal(this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete Property" class="p-2 rounded-lg bg-rose-950/60 hover:bg-rose-900 text-rose-300 transition-colors cursor-pointer">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-800">
                {{ $units->links() }}
            </div>
        @else
            <div class="p-16 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-house-chimney text-4xl mb-3 text-slate-600 block"></i>
                <h3 class="text-sm font-bold text-white mb-1">No properties listed yet</h3>
                <p class="mb-4">Start by adding your first vacation rental property with Google Maps location and photos.</p>
                <a href="{{ route('manager.units.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold">
                    <i class="fa-solid fa-plus"></i> Add Property
                </a>
            </div>
        @endif
    </div>

</div>
@endsection

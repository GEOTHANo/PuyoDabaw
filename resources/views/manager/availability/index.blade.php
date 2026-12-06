@extends('layouts.portal')

@section('title', 'Manage Availability - ' . $unit->unit_name)
@section('header_title', 'Property Availability & Date Holds')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-white">Blocked Dates & Maintenance</h1>
            <p class="text-xs text-slate-400 mt-0.5">Block dates for personal use or renovations. Renters cannot reserve dates within these ranges.</p>
        </div>
        <a href="{{ route('manager.units.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800">
            <i class="fa-solid fa-arrow-left"></i> Back to Properties
        </a>
    </div>

    <!-- Unit Preview Header -->
    <div class="p-4 rounded-2xl bg-slate-900/60 border border-slate-800 flex items-center gap-4">
        <div class="w-14 h-12 rounded-xl overflow-hidden bg-slate-800 shrink-0 border border-slate-700">
            <img src="{{ $unit->primary_image_url }}" alt="{{ $unit->unit_name }}" class="w-full h-full object-cover">
        </div>
        <div>
            <h3 class="font-bold text-white text-sm">{{ $unit->unit_name }}</h3>
            <span class="text-xs text-slate-400">{{ $unit->city }} &bull; {{ $unit->capacity }} guests max</span>
        </div>
    </div>

    <!-- Add Date Block Form -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
        <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
            <i class="fa-solid fa-calendar-plus"></i> Block New Date Range
        </h3>

        <form method="POST" action="{{ route('manager.units.availability.store', $unit) }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="start_date" class="block text-xs font-semibold text-slate-300 mb-1">Start Date (Check-in block) *</label>
                    <input type="date" id="start_date" name="start_date" required min="{{ date('Y-m-d') }}" value="{{ old('start_date') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-semibold text-slate-300 mb-1">End Date (Exclusive) *</label>
                    <input type="date" id="end_date" name="end_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('end_date') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="reason" class="block text-xs font-semibold text-slate-300 mb-1">Reason (Optional)</label>
                    <input type="text" id="reason" name="reason" value="{{ old('reason') }}" placeholder="e.g. Deep cleaning, personal family stay" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>
            </div>

            <div class="flex items-center justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow-md transition-all cursor-pointer">
                    Add Availability Block
                </button>
            </div>
        </form>
    </div>

    <!-- Active Blocks List -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden">
        <div class="p-6 border-b border-slate-800">
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">Active Blocked Dates</h3>
        </div>

        @if($blocks->count() > 0)
            <div class="divide-y divide-slate-800">
                @foreach($blocks as $block)
                    <div class="p-4 px-6 flex items-center justify-between text-xs hover:bg-slate-800/30 transition-colors">
                        <div>
                            <div class="font-bold text-white text-sm">
                                {{ $block->start_date->format('M d, Y') }} &rarr; {{ $block->end_date->format('M d, Y') }}
                            </div>
                            <div class="text-slate-400 mt-0.5">
                                Reason: <span class="text-slate-300">{{ $block->reason ?: 'No reason stated' }}</span> &bull; 
                                Created {{ $block->created_at->diffForHumans() }}
                            </div>
                        </div>

                        <form method="POST" action="{{ route('manager.units.availability.destroy', ['unit' => $unit, 'block' => $block]) }}" data-confirm="Remove this date block?" onsubmit="return showConfirmModal(this)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg bg-rose-950/60 hover:bg-rose-900 text-rose-300 text-xs transition-colors cursor-pointer" title="Remove block">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-12 text-center text-slate-400 text-xs">
                No active date blocks. All non-reserved dates are available for public reservation.
            </div>
        @endif
    </div>

</div>
@endsection

@extends('layouts.portal')

@section('title', 'Reservation Calendar - Airbnb')
@section('header_title', 'Reservation Calendar')

@section('content')
<div class="space-y-6">

    <!-- Top Navigation & Controls Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-900/60 p-5 rounded-2xl border border-slate-800">
        
        <!-- Month Title & Previous/Next Navigation -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center text-[#84A98C] shrink-0">
                <i class="fa-solid fa-calendar-days text-lg"></i>
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight flex items-center gap-2">
                    {{ $currentDate->format('F Y') }}
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">
                    Rental schedule and booked units across your properties
                </p>
            </div>
        </div>

        <!-- Month Navigation Buttons & Property Filter -->
        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Property Filter Dropdown -->
            <form method="GET" action="{{ route('manager.calendar.index') }}" class="inline-flex items-center">
                <input type="hidden" name="year" value="{{ $currentDate->year }}">
                <input type="hidden" name="month" value="{{ $currentDate->month }}">
                <select name="unit_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-slate-200 focus:ring-2 focus:ring-[#52796F] focus:outline-hidden cursor-pointer">
                    <option value="">All Listed Properties ({{ $managedUnits->count() }})</option>
                    @foreach($managedUnits as $unit)
                        <option value="{{ $unit->id }}" {{ (string)$selectedUnitId === (string)$unit->id ? 'selected' : '' }}>
                            Unit #{{ $unit->id }} - {{ Str::limit($unit->unit_name, 26) }}
                        </option>
                    @endforeach
                </select>
            </form>

            <!-- Month Controls: Prev, Today, Next -->
            <div class="inline-flex items-center rounded-xl bg-slate-950 p-1 border border-slate-800">
                <a href="{{ route('manager.calendar.index', ['year' => $prevMonthDate->year, 'month' => $prevMonthDate->month, 'unit_id' => $selectedUnitId]) }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-800 text-slate-300 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1.5" title="Previous Month">
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    <span class="hidden sm:inline">{{ $prevMonthDate->format('M') }}</span>
                </a>

                <a href="{{ route('manager.calendar.index', ['year' => now()->year, 'month' => now()->month, 'unit_id' => $selectedUnitId]) }}" class="px-3 py-1.5 rounded-lg {{ $currentDate->isCurrentMonth() ? 'bg-[#52796F] text-white font-bold' : 'hover:bg-slate-800 text-slate-300 hover:text-white' }} text-xs font-semibold transition-all" title="Current Month">
                    This Month
                </a>

                <a href="{{ route('manager.calendar.index', ['year' => $nextMonthDate->year, 'month' => $nextMonthDate->month, 'unit_id' => $selectedUnitId]) }}" class="px-3 py-1.5 rounded-lg hover:bg-slate-800 text-slate-300 hover:text-white text-xs font-semibold transition-colors flex items-center gap-1.5" title="Next Month">
                    <span class="hidden sm:inline">{{ $nextMonthDate->format('M') }}</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- Month Snapshot Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-slate-900/60 p-4 rounded-2xl border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-400 font-medium">Booked Nights ({{ $currentDate->format('M') }})</span>
                <div class="text-xl font-bold text-white mt-1">{{ $totalNights }} Nights</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center text-base border border-blue-500/20">
                <i class="fa-solid fa-moon"></i>
            </div>
        </div>

        <div class="bg-slate-900/60 p-4 rounded-2xl border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-400 font-medium">Confirmed Revenue</span>
                <div class="text-xl font-bold text-emerald-400 mt-1">₱{{ number_format($totalRevenue, 2) }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-base border border-emerald-500/20">
                <i class="fa-solid fa-peso-sign"></i>
            </div>
        </div>

        <div class="bg-slate-900/60 p-4 rounded-2xl border border-slate-800 flex items-center justify-between">
            <div>
                <span class="text-xs text-slate-400 font-medium">Total Reservations Active</span>
                <div class="text-xl font-bold text-purple-400 mt-1">{{ $monthBookings->count() }} Stays</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-base border border-purple-500/20">
                <i class="fa-solid fa-tags"></i>
            </div>
        </div>
    </div>

    <!-- Legend -->
    <div class="flex flex-wrap items-center gap-4 text-xs text-slate-400 px-1">
        <span class="font-bold text-slate-300 uppercase tracking-wider text-[10px]">Calendar Legend:</span>
        <div class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-md bg-emerald-950 border border-emerald-600 inline-block"></span>
            <span>Confirmed Booking</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-md bg-amber-950 border border-amber-600 inline-block"></span>
            <span>Under Review / Pending</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>
            <span>Check-in Day</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded-full bg-slate-500 inline-block"></span>
            <span>Check-out Day</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-4 h-3 rounded-sm bg-slate-800 border-l-4 border-[#8B5CF6] inline-block"></span>
            <span>Connected Stay (same renter)</span>
        </div>
    </div>

    @if(!empty($legendItems))
        <!-- Unit Colour Key -->
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-400 px-1">
            <span class="font-bold text-slate-300 uppercase tracking-wider text-[10px]">Units:</span>
            @foreach($legendItems as $item)
                <div class="flex items-center gap-1.5">
                    <span class="w-4 h-3 rounded-sm bg-slate-800 inline-block" style="border-left: 4px solid {{ $item['color'] }};"></span>
                    <span class="text-slate-300">Unit #{{ $item['unit_id'] }}</span>
                    <span class="text-slate-500">&bull; {{ $item['unit_name'] }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Calendar 7-Day Matrix -->
    <div class="bg-slate-900/70 rounded-2xl border border-slate-800 overflow-hidden shadow-2xl">
        
        <!-- Day of Week Headers -->
        <div class="grid grid-cols-7 bg-slate-950 border-b border-slate-800 text-center py-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
            <div class="text-rose-400">Sun</div>
            <div>Mon</div>
            <div>Tue</div>
            <div>Wed</div>
            <div>Thu</div>
            <div>Fri</div>
            <div class="text-blue-400">Sat</div>
        </div>

        <!-- Days + Spanning Bookings (overlay shares the same grid) -->
        @php
            $rowHeight = 130;      // px per week row (cell height)
            $barHeight = 26;       // px per booking bar
            $barGap = 4;           // px gap between stacked bars
        @endphp
        <div class="relative bg-slate-900/40" style="--row-h: {{ $rowHeight }}px;">
            <!-- Layer 1: day cells (background grid + date numbers + markers) -->
            <div class="grid grid-cols-7 divide-x divide-y divide-slate-800/80">
                @foreach($weeks as $week)
                    @foreach($week as $day)
                        @php
                            $isWeekend = in_array($day['date']->dayOfWeek, [0, 6]);
                        @endphp
                        <div class="p-0 flex flex-col transition-colors relative group {{ $day['isCurrentMonth'] ? ($isWeekend ? 'bg-slate-900/40' : 'bg-slate-900/20') : 'bg-slate-950/60 opacity-40' }} hover:bg-slate-800/40"
                             style="height: var(--row-h);"
                             onclick="openDayDetailModal('{{ $day['date']->format('l, F j, Y') }}', {{ json_encode($day['bookings']) }}, {{ json_encode($day['checkIns']) }}, {{ json_encode($day['checkOuts']) }})">

                            <!-- Date Number & Day Markers -->
                            <div class="relative flex items-center justify-between p-2 pb-1">
                                <span class="text-xs font-bold {{ $day['isToday'] ? 'w-6 h-6 rounded-full bg-[#52796F] text-white flex items-center justify-center font-black shadow-xs' : ($day['isCurrentMonth'] ? 'text-slate-200' : 'text-slate-600') }}">
                                    {{ $day['dayNumber'] }}
                                </span>

                                <div class="flex items-center gap-1">
                                    @if($day['checkIns']->count() > 0)
                                        <span class="w-2 h-2 rounded-full bg-rose-500" title="{{ $day['checkIns']->count() }} Check-in(s)"></span>
                                    @endif
                                    @if($day['checkOuts']->count() > 0)
                                        <span class="w-2 h-2 rounded-full bg-slate-500" title="{{ $day['checkOuts']->count() }} Check-out(s)"></span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>

            <!-- Layer 2: spanning booking bars (one card per stay, stretched) -->
            <div class="absolute inset-0 grid grid-cols-7 pointer-events-none"
                 style="grid-auto-rows: {{ $rowHeight }}px;">
                @foreach($bookingBars as $bar)
                    @php
                        $b = $bar['booking'];
                        $isConfirmed = in_array($b->booking_status, ['confirmed', 'completed']);
                        $top = 34 + $bar['lane'] * ($barHeight + $barGap);
                    @endphp
                    <button type="button"
                            class="pointer-events-auto text-left rounded-md text-[10px] leading-tight border px-2 flex flex-col justify-center overflow-hidden transition-shadow hover:shadow-lg hover:z-20 {{ $isConfirmed ? 'bg-emerald-950/80 border-emerald-700/60 text-emerald-200' : 'bg-amber-950/80 border-amber-700/60 text-amber-200' }} {{ $bar['linked'] ? 'ring-1 ring-purple-500/70' : '' }}"
                            style="grid-column: {{ $bar['colStart'] }} / {{ $bar['colEnd'] }};
                                   grid-row: {{ $bar['row'] }};
                                   margin-top: {{ $top }}px;
                                   height: {{ $barHeight }}px;
                                   border-left: 4px solid {{ $bar['color'] }};"
                            onclick="event.stopPropagation(); openDayDetailModal('{{ $b->check_in_date->format('l, F j, Y') }}', {{ json_encode(collect([$b])) }}, {{ json_encode(collect([$b])) }}, {{ json_encode(collect()) }})"
                            title="{{ $b->unit->unit_name }} &bull; {{ $b->renter_name }}{{ $bar['linked'] ? ' • Same guest, '.$bar['stayCount'].' stays' : '' }} ({{ $b->check_in_date->format('M j') }} - {{ $b->check_out_date->format('M j') }})">
                        <div class="font-bold truncate flex items-center gap-1">
                            <span class="px-1 rounded bg-black/40 font-mono font-black text-[9px]">#{{ $b->unit->id }}</span>
                            <span class="truncate">{{ $b->unit->unit_name }}</span>
                            @if($bar['linked'])
                                <i class="fa-solid fa-link text-purple-300 text-[8px] shrink-0" title="Same guest &bull; {{ $bar['stayCount'] }} stays"></i>
                            @endif
                        </div>
                        <div class="text-[9px] truncate text-slate-300 flex items-center gap-1">
                            <span class="truncate">{{ $b->renter_name }}</span>
                            @if($bar['linked'])
                                <span class="text-purple-300 font-semibold shrink-0">&bull; {{ $bar['stayCount'] }} stays</span>
                            @endif
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

    </div>

</div>

<!-- Modal: Day Detail Inspection Modal -->
<div id="dayDetailModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-sm" style="display:none !important;">
    <div class="relative bg-slate-900 border border-slate-700 rounded-2xl shadow-2xl p-6 sm:p-7 max-w-lg w-full mx-auto animate-fade-in text-left">
        <div class="flex items-start justify-between gap-3 mb-4 border-b border-slate-800 pb-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center text-[#84A98C] shrink-0">
                    <i class="fa-solid fa-calendar-check text-lg"></i>
                </div>
                <div>
                    <h3 id="modalDayTitle" class="text-base font-bold text-white tracking-tight">Day Details</h3>
                    <p id="modalDaySubtitle" class="text-xs text-slate-400 mt-0.5">Units & reservations scheduled on this date.</p>
                </div>
            </div>
            <button type="button" onclick="closeDayDetailModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div id="modalBookingsList" class="space-y-3 max-h-[60vh] overflow-y-auto pr-1">
            <!-- Injected via JavaScript -->
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800 mt-4">
            <button type="button" onclick="closeDayDetailModal()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors cursor-pointer">
                Close
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openDayDetailModal(dayTitle, bookings, checkIns, checkOuts) {
    const modal = document.getElementById('dayDetailModal');
    const titleEl = document.getElementById('modalDayTitle');
    const listEl = document.getElementById('modalBookingsList');
    if (!modal || !listEl) return;

    titleEl.textContent = dayTitle;

    if (!bookings || bookings.length === 0) {
        listEl.innerHTML = `
            <div class="p-8 text-center text-slate-400 text-xs bg-slate-950/40 rounded-xl border border-slate-800">
                <i class="fa-solid fa-calendar-plus text-3xl mb-2 text-slate-600 block"></i>
                <p class="font-bold text-white text-sm">No reservations on this date</p>
                <p class="text-slate-500 mt-0.5">All your listed properties are free and open for rent.</p>
            </div>
        `;
    } else {
        let html = '';
        bookings.forEach((b) => {
            const isConfirmed = b.booking_status === 'confirmed' || b.booking_status === 'completed';
            const statusClass = isConfirmed 
                ? 'bg-emerald-950/80 text-emerald-300 border-emerald-700' 
                : 'bg-amber-950/80 text-amber-300 border-amber-700';

            const checkInFormatted = new Date(b.check_in_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            const checkOutFormatted = new Date(b.check_out_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

            const linked = b.has_linked_stay === true;
            const stayCount = b.renter_stay_count || 1;

            html += `
                <div class="p-4 rounded-xl bg-slate-950 border space-y-2 ${linked ? 'border-purple-600/60 ring-1 ring-purple-500/30' : 'border-slate-800'}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-1.5 py-0.5 rounded bg-[#52796F]/20 text-[#84A98C] font-mono text-[10px] font-bold border border-[#52796F]/30">
                                    Unit #${b.unit.id}
                                </span>
                                <h4 class="font-bold text-white text-sm">${b.unit.unit_name}</h4>
                            </div>
                            <div class="text-xs text-slate-400 mt-1">
                                Guest: <span class="text-slate-200 font-semibold">${b.renter_name}</span> &bull; ${b.guest_count} guests
                            </div>
                            ${linked ? `
                                <div class="mt-1.5 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-purple-950/70 border border-purple-700/60 text-purple-200 text-[10px] font-bold">
                                    <i class="fa-solid fa-link text-[9px]"></i>
                                    Same guest &bull; ${stayCount} stays on this unit
                                </div>
                            ` : ''}
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border ${statusClass}">
                            ${b.booking_status.replace('_', ' ')}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-[11px] bg-slate-900/60 p-2.5 rounded-lg border border-slate-800/80 text-slate-300">
                        <div>
                            <span class="text-slate-500 block text-[9px] uppercase font-bold">Check-in</span>
                            <span>${checkInFormatted}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block text-[9px] uppercase font-bold">Check-out</span>
                            <span>${checkOutFormatted} (${b.night_count} nights)</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <span class="font-bold text-white text-xs font-mono">
                            Total: ₱${Number(b.total_amount).toLocaleString('en-US', { minimumFractionDigits: 2 })}
                        </span>
                        <a href="/manager/bookings/${b.id}" class="text-xs text-[#84A98C] hover:text-white font-semibold hover:underline flex items-center gap-1">
                            <span>View Reservation</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                        </a>
                    </div>
                </div>
            `;
        });
        listEl.innerHTML = html;
    }

    modal.style.setProperty('display', 'flex', 'important');
    document.body.style.overflow = 'hidden';
}

function closeDayDetailModal() {
    const modal = document.getElementById('dayDetailModal');
    if (modal) {
        modal.style.setProperty('display', 'none', 'important');
        document.body.style.overflow = '';
    }
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDayDetailModal();
});
</script>
@endpush
@endsection

@extends('layouts.portal')

@section('title', 'Reservations - Airbnb')
@section('header_title', 'Guest Reservations')

@section('content')
<div class="space-y-6">

    <!-- Top Summary & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Property Reservations</h1>
            <p class="text-xs text-slate-400 mt-0.5">Review incoming booking requests, approve dates, and track guest payment statuses.</p>
        </div>

        <form method="GET" action="{{ route('manager.bookings.index') }}" class="flex items-center gap-2">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search ref or guest..." class="pl-8 pr-3 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-white placeholder-slate-500 focus:outline-hidden focus:ring-1 focus:ring-rose-500">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-[10px] text-slate-500"></i>
            </div>
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <button type="submit" class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200">
                Search
            </button>
        </form>
    </div>

    <!-- Status Tabs Filter -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 text-xs">
        @php
            $statuses = [
                '' => 'All',
                'pending_review' => 'Pending Review',
                'approved_pending_payment' => 'Approved (Awaiting Pay)',
                'payment_under_review' => 'Payment Verification',
                'confirmed' => 'Confirmed',
                'completed' => 'Completed',
                'rejected' => 'Rejected',
            ];
        @endphp
        @foreach($statuses as $key => $label)
            <a href="{{ route('manager.bookings.index', array_merge(request()->query(), ['status' => $key])) }}" 
               class="px-3.5 py-1.5 rounded-full font-medium whitespace-nowrap transition-colors {{ request('status', '') === $key ? 'bg-rose-600 text-white font-bold' : 'bg-slate-900/80 text-slate-400 hover:bg-slate-800 hover:text-white border border-slate-800' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Bookings Table -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden">
        @if($bookings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 uppercase tracking-wider text-[10px] text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-6">Reference</th>
                            <th class="py-3 px-6">Property</th>
                            <th class="py-3 px-6">Renter Details</th>
                            <th class="py-3 px-6">Stay Dates</th>
                            <th class="py-3 px-6">Total Due</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($bookings as $booking)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="py-4 px-6 font-mono font-bold text-white">
                                    <a href="{{ route('manager.bookings.show', $booking) }}" class="hover:text-rose-400 transition-colors">
                                        {{ $booking->booking_reference }}
                                    </a>
                                </td>
                                <td class="py-4 px-6 font-medium text-slate-200">
                                    {{ Str::limit($booking->unit->unit_name, 25) }}
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-white">{{ $booking->renter_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $booking->renter_email }}</div>
                                    @if($booking->renter_phone)
                                        <div class="text-[10px] text-slate-500 font-mono">{{ $booking->renter_phone }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-medium text-slate-200">
                                        {{ $booking->check_in_date->format('M d') }} &rarr; {{ $booking->check_out_date->format('M d, Y') }}
                                    </div>
                                    <span class="text-[10px] text-slate-400 block">{{ $booking->night_count }} nights &bull; {{ $booking->guest_count }} guests</span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="font-bold text-white text-sm">₱{{ number_format($booking->total_amount, 2) }}</span>
                                    <div class="text-[10px] uppercase font-bold text-slate-400">{{ $booking->payment_status }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    @php
                                        $badgeClass = match($booking->booking_status) {
                                            'confirmed' => 'bg-emerald-950 text-emerald-400 border-emerald-800',
                                            'pending_review' => 'bg-amber-950 text-amber-400 border-amber-800',
                                            'approved_pending_payment' => 'bg-blue-950 text-blue-400 border-blue-800',
                                            'payment_under_review' => 'bg-indigo-950 text-indigo-400 border-indigo-800',
                                            'rejected', 'cancelled' => 'bg-rose-950 text-rose-400 border-rose-800',
                                            default => 'bg-slate-800 text-slate-400 border-slate-700'
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $badgeClass }}">
                                        {{ str_replace('_', ' ', $booking->booking_status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if($booking->booking_status === 'pending_review')
                                            <!-- Approve Form -->
                                            <form method="POST" action="{{ route('manager.bookings.approve', $booking) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-bold transition-colors cursor-pointer" title="Approve Request">
                                                    Approve
                                                </button>
                                            </form>

                                            <!-- Decline Button opens confirmation modal -->
                                            <form method="POST" action="{{ route('manager.bookings.reject', $booking) }}" class="inline">
                                                @csrf
                                                <button type="button" onclick="openDeclineBookingModal(this.form)" class="px-2 py-1 rounded-lg bg-rose-900/60 hover:bg-rose-800 text-rose-300 text-[11px] font-bold transition-colors cursor-pointer" title="Decline Request">
                                                    Decline
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('manager.bookings.show', $booking) }}" class="p-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition-colors" title="View Details">
                                            <i class="fa-solid fa-arrow-right text-xs"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-800">
                {{ $bookings->links() }}
            </div>
        @else
            <div class="p-16 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-calendar-xmark text-4xl mb-3 text-slate-600 block"></i>
                <h3 class="text-sm font-bold text-white mb-1">No reservations found</h3>
                <p>No bookings match the selected status filter.</p>
            </div>
        @endif
    </div>

</div>

@include('partials.decline-booking-modal')
@endsection

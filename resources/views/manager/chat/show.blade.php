@extends('layouts.portal')

@section('title', 'Chat with ' . $booking->renter_name . ' - Puyo Dabaw')
@section('header_title', 'Conversation')

@section('content')
@php
    $statusMap = [
        'pending_review' => ['label' => 'Pending Review', 'class' => 'bg-amber-950 text-amber-400 border-amber-800'],
        'approved_pending_payment' => ['label' => 'Awaiting Payment', 'class' => 'bg-indigo-950 text-indigo-300 border-indigo-800'],
        'payment_under_review' => ['label' => 'Payment Review', 'class' => 'bg-sky-950 text-sky-300 border-sky-800'],
        'confirmed' => ['label' => 'Confirmed', 'class' => 'bg-emerald-950 text-emerald-400 border-emerald-800'],
        'completed' => ['label' => 'Completed', 'class' => 'bg-slate-800 text-slate-300 border-slate-700'],
        'rejected' => ['label' => 'Declined', 'class' => 'bg-rose-950 text-rose-400 border-rose-800'],
        'cancelled' => ['label' => 'Cancelled', 'class' => 'bg-slate-800 text-slate-400 border-slate-700'],
    ];
    $badge = $statusMap[$booking->booking_status] ?? ['label' => ucfirst(str_replace('_', ' ', $booking->booking_status)), 'class' => 'bg-slate-800 text-slate-300 border-slate-700'];
@endphp

<div class="max-w-6xl mx-auto space-y-4">

    <div class="flex items-center justify-between">
        <a href="{{ route('manager.chats.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> All Chats
        </a>
        <a href="{{ route('manager.bookings.show', $booking) }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800">
            <i class="fa-solid fa-file-invoice"></i> View Reservation
        </a>
    </div>

    <!-- Guest / Reservation header -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-4 flex items-center gap-4">
        <div class="w-12 h-12 rounded-full bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center font-bold text-[#84A98C] shrink-0">
            {{ strtoupper(mb_substr($booking->renter_name, 0, 1)) }}
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="text-sm font-bold text-white truncate">{{ $booking->renter_name }}</span>
                <span class="text-[10px] font-mono font-bold text-slate-500">#{{ $booking->booking_reference }}</span>
                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border {{ $badge['class'] }}">
                    {{ $badge['label'] }}
                </span>
            </div>
            <div class="text-[11px] text-slate-500 mt-0.5 truncate">
                <i class="fa-solid fa-house text-[9px]"></i> {{ $booking->unit->unit_name }}
                <span class="mx-1.5">&bull;</span>
                {{ $booking->check_in_date->format('M d') }} &rarr; {{ $booking->check_out_date->format('M d, Y') }}
            </div>
        </div>
    </div>

    @include('partials.booking-chat', [
        'booking' => $booking,
        'viewer' => 'manager',
        'theme' => 'dark',
        'sendUrl' => route('manager.bookings.messages.store', $booking),
        'pollUrl' => route('manager.bookings.messages', $booking),
        'counterpartName' => $booking->renter_name,
        'counterpartSubtitle' => 'Booking #' . $booking->booking_reference . ' · ' . $booking->unit->unit_name,
    ])

</div>
@endsection

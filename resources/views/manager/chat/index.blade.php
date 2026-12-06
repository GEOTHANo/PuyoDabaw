@extends('layouts.portal')

@section('title', 'Chats - Puyo Dabaw')
@section('header_title', 'Chats')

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
@endphp

<div class="max-w-8xl mx-auto space-y-5">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-comments text-[#84A98C]"></i> Chats
            </h1>
            <p class="text-xs text-slate-400 mt-1">Conversations with your guests across every reservation.</p>
        </div>
        <span class="text-xs font-semibold text-slate-400 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800">
            {{ $bookings->total() }} {{ \Illuminate\Support\Str::plural('conversation', $bookings->total()) }}
        </span>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('manager.chats.index') }}" class="flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by guest name, email or reference..."
                   class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-900 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
        </div>
        <select name="status" class="px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-900 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
            <option value="">All statuses</option>
            @foreach($statusMap as $key => $meta)
                <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold transition-all cursor-pointer">
            Filter
        </button>
    </form>

    <!-- Conversation List -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 divide-y divide-slate-800 overflow-hidden">
        @forelse($bookings as $booking)
            @php
                $badge = $statusMap[$booking->booking_status] ?? ['label' => ucfirst(str_replace('_', ' ', $booking->booking_status)), 'class' => 'bg-slate-800 text-slate-300 border-slate-700'];
                $lastMessage = $booking->latestMessage;
            @endphp
            <a href="{{ route('manager.chats.show', $booking) }}" class="flex items-start gap-4 p-4 hover:bg-slate-800/50 transition-colors">
                <div class="w-11 h-11 rounded-full bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center font-bold text-[#84A98C] shrink-0">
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
                    </div>

                    <p class="text-xs mt-1.5 truncate {{ $booking->unread_count > 0 ? 'text-slate-200 font-semibold' : 'text-slate-400' }}">
                        @if($lastMessage)
                            @if($lastMessage->isFromRenter())
                                <span class="text-[#84A98C] font-semibold">{{ $lastMessage->sender_name }}:</span>
                            @else
                                <span class="text-slate-500 font-semibold">You:</span>
                            @endif
                            {{ $lastMessage->body }}
                        @else
                            <span class="italic text-slate-500">No messages yet &mdash; start the conversation.</span>
                        @endif
                    </p>
                </div>

                <div class="flex flex-col items-end gap-2 shrink-0">
                    <span class="text-[10px] text-slate-500 font-mono">
                        {{ $lastMessage?->created_at?->diffForHumans() ?? $booking->created_at->diffForHumans() }}
                    </span>
                    @if($booking->unread_count > 0)
                        <span class="min-w-5 h-5 px-1.5 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center">
                            {{ $booking->unread_count > 99 ? '99+' : $booking->unread_count }}
                        </span>
                    @else
                        <i class="fa-solid fa-chevron-right text-xs text-slate-600"></i>
                    @endif
                </div>
            </a>
        @empty
            <div class="p-10 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-800 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-comments text-slate-500 text-xl"></i>
                </div>
                <p class="text-sm font-semibold text-slate-300">No conversations found</p>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $search || $status ? 'Try adjusting your filters.' : 'Chats with your guests will appear here.' }}
                </p>
            </div>
        @endforelse
    </div>

    @if($bookings->hasPages())
        <div>{{ $bookings->links() }}</div>
    @endif

</div>
@endsection

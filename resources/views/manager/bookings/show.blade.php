@extends('layouts.portal')

@section('title', 'Booking ' . $booking->booking_reference . ' - Airbnb')
@section('header_title', 'Reservation Details')

@section('content')
<div class="max-w-8xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-xl font-bold text-white font-mono">{{ $booking->booking_reference }}</h1>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-950 text-rose-400 border border-rose-800">
                    {{ str_replace('_', ' ', $booking->booking_status) }}
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Submitted on {{ $booking->created_at->format('M d, Y \a\t h:i A') }}</p>
        </div>

        <a href="{{ route('manager.bookings.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800">
            <i class="fa-solid fa-arrow-left"></i> Back to Reservations
        </a>
    </div>

    <!-- Action Bar for Pending Review -->
    @if($booking->booking_status === 'pending_review')
        <div class="p-6 rounded-2xl bg-amber-950/40 border border-amber-800/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-amber-300">New Reservation Request Pending Approval</h3>
                <p class="text-xs text-amber-400/90 mt-0.5">Please review the dates and guest count. Once approved, the renter will be sent payment instructions.</p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <form method="POST" action="{{ route('manager.bookings.approve', $booking) }}">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md transition-all cursor-pointer">
                        Approve Booking
                    </button>
                </form>

                <form method="POST" action="{{ route('manager.bookings.reject', $booking) }}">
                    @csrf
                    <button type="button" onclick="openDeclineBookingModal(this.form)" class="px-4 py-2.5 rounded-xl bg-rose-950/80 hover:bg-rose-900 text-rose-300 border border-rose-800 font-bold text-xs transition-all cursor-pointer">
                        Decline
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- 2 Column Overview Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Left: Renter & Property Details -->
        <div class="md:col-span-2 space-y-6">
            
            <!-- Renter Card -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                    <i class="fa-solid fa-user"></i> Guest Information
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block">Full Name:</span>
                        <span class="text-sm font-bold text-white">{{ $booking->renter_name }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block">Email Address:</span>
                        <a href="mailto:{{ $booking->renter_email }}" class="text-xs font-semibold text-rose-400 hover:underline">
                            {{ $booking->renter_email }}
                        </a>
                    </div>

                    <div>
                        <span class="text-slate-400 block">Phone Number:</span>
                        <span class="text-xs font-mono text-slate-200">{{ $booking->renter_phone ?: 'Not provided' }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block">Party Size:</span>
                        <span class="text-xs font-semibold text-slate-200">{{ $booking->guest_count }} guests</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block">Facebook Profile:</span>
                        @if($booking->renter_facebook_url)
                            <a href="{{ $booking->renter_facebook_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-[#1877F2] hover:underline inline-flex items-center gap-1.5 mt-0.5">
                                <i class="fa-brands fa-facebook"></i> View Profile
                                <i class="fa-solid fa-arrow-up-right-from-square text-[9px] opacity-70"></i>
                            </a>
                        @else
                            <span class="text-xs text-slate-500">Not provided</span>
                        @endif
                    </div>

                    <!-- Renter ID Verification -->
                    <div class="sm:col-span-2 p-3 bg-slate-950 rounded-xl border border-slate-800">
                        <div class="flex items-center justify-between gap-3 flex-wrap">
                            <span class="text-slate-400 text-[10px] uppercase font-bold flex items-center gap-1.5">
                                <i class="fa-solid fa-id-card text-rose-400"></i> Uploaded Renter ID
                            </span>

                            @if($booking->renter_id_path)
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('manager.bookings.renter-id', $booking) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs flex items-center gap-1.5">
                                        <i class="fa-solid fa-file-arrow-down"></i> View / Download ID
                                    </a>

                                    @if($booking->isRenterIdVerified())
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-950 text-emerald-400 border border-emerald-800 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-check"></i> Verified
                                        </span>
                                        <form method="POST" action="{{ route('manager.bookings.renter-id.verify', $booking) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="verified" value="0">
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-400 text-[11px] font-semibold transition-colors">Clear</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('manager.bookings.renter-id.verify', $booking) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="verified" value="1">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-colors flex items-center gap-1.5">
                                                <i class="fa-solid fa-check"></i> Mark Verified
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @else
                                <span class="text-xs text-amber-400 font-semibold">No ID uploaded</span>
                            @endif
                        </div>

                        @if($booking->isRenterIdVerified())
                            <p class="text-[10px] text-slate-500 mt-2">
                                Verified by {{ $booking->renterIdVerifier?->name ?? 'Manager' }}
                                @if($booking->renter_id_verified_at)
                                    on {{ $booking->renter_id_verified_at->format('M d, Y h:i A') }}
                                @endif
                            </p>
                        @endif
                    </div>

                    <!-- Digital Agreement Acceptance -->
                    <div class="sm:col-span-2 p-3 bg-slate-950 rounded-xl border border-slate-800">
                        <span class="text-slate-400 text-[10px] uppercase font-bold flex items-center gap-1.5">
                            <i class="fa-solid fa-file-shield text-rose-400"></i> Damage, Loss &amp; Property Responsibility Agreement
                        </span>
                        @if($booking->hasAcceptedAgreement())
                            <p class="text-emerald-400 text-[11px] font-semibold mt-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-check"></i>
                                Accepted (v{{ $booking->agreement_version }}) on {{ $booking->agreement_accepted_at->format('M d, Y h:i A') }}
                            </p>
                        @else
                            <p class="text-amber-400 text-[11px] font-semibold mt-1">Not accepted</p>
                        @endif
                    </div>

                    @if($booking->special_requests)
                        <div class="sm:col-span-2 p-3 bg-slate-950 rounded-xl border border-slate-800">
                            <span class="text-slate-400 block text-[10px] uppercase font-bold">Special Requests</span>
                            <p class="text-slate-300 mt-1 leading-relaxed">{{ $booking->special_requests }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Property Card -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                    <i class="fa-solid fa-house"></i> Booked Property
                </h3>

                <div class="flex items-center gap-4">
                    <div class="w-16 h-14 rounded-xl overflow-hidden bg-slate-800 shrink-0 border border-slate-700">
                        <img src="{{ $booking->unit->primary_image_url }}" alt="{{ $booking->unit->unit_name }}" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h4 class="font-bold text-white text-sm">{{ $booking->unit->unit_name }}</h4>
                        <div class="text-xs text-slate-400">{{ $booking->unit->address }}, {{ $booking->unit->city }}</div>
                    </div>
                </div>
            </div>

            <!-- Payments Queue -->
            @if($booking->payments->count() > 0)
                <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                        <i class="fa-solid fa-receipt"></i> Payment Records ({{ $booking->payments->count() }})
                    </h3>

                    <div class="space-y-3">
                        @foreach($booking->payments as $payment)
                            <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-white text-sm">₱{{ number_format($payment->amount, 2) }}</span>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-800 text-slate-300 text-xs">{{ $payment->payment_method }}</span>
                                        <span class="font-mono text-slate-400">Ref: {{ $payment->payment_reference }}</span>
                                    </div>
                                    @if($payment->provider_transaction_id)
                                        <div class="text-[11px] text-slate-400 mt-1 font-mono">Txn ID: {{ $payment->provider_transaction_id }}</div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2">
                                    @if($payment->receipt_path)
                                        <a href="{{ asset('storage/' . $payment->receipt_path) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs flex items-center gap-1.5">
                                            <i class="fa-solid fa-receipt"></i> View Receipt
                                        </a>
                                    @endif

                                    @if($payment->payment_status === 'submitted')
                                        <button type="button" onclick="openApprovePaymentModal('{{ route('manager.payments.verify', $payment) }}', '{{ addslashes($booking->renter_name) }}', '{{ addslashes($booking->unit->unit_name) }}', '{{ number_format($payment->amount, 2) }}', '{{ $payment->payment_reference }}', '{{ addslashes($booking->unit_code ?? '') }}', '{{ addslashes($booking->access_instructions ?? ($booking->unit->location_notes ?? '')) }}')" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs cursor-pointer flex items-center gap-1.5">
                                            <i class="fa-solid fa-circle-check"></i> Verify & Confirm
                                        </button>

                                        <form method="POST" action="{{ route('manager.payments.verify', $payment) }}">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-950 text-rose-300 hover:bg-rose-900 font-bold text-xs cursor-pointer">
                                                Reject
                                            </button>
                                        </form>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $payment->payment_status === 'paid' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : 'bg-slate-800 text-slate-400' }}">
                                            {{ $payment->payment_status }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Conversation with the Guest -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                    <i class="fa-solid fa-comments"></i> Messages with {{ $booking->renter_name }}
                </h3>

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

        </div>

        <!-- Right: Pricing Snapshot & Audit History -->
        <div class="space-y-6">
            
            <!-- Dates & Pricing Card -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400">Reservation Terms</h3>

                <div class="p-3 bg-slate-950 rounded-xl border border-slate-800 text-xs space-y-1">
                    <div class="text-slate-400">Dates:</div>
                    <div class="font-bold text-white text-sm">
                        {{ $booking->check_in_date->format('M d') }} &rarr; {{ $booking->check_out_date->format('M d, Y') }}
                    </div>
                    <div class="text-[11px] text-slate-500">{{ $booking->night_count }} nights</div>
                </div>

                <div class="space-y-2 text-xs text-slate-400 pt-2 border-t border-slate-800">
                    <div class="flex items-center justify-between">
                        <span>Rate: ₱{{ number_format($booking->nightly_rate, 2) }} &times; {{ $booking->night_count }}n</span>
                        <span class="text-slate-200">₱{{ number_format($booking->nightly_rate * $booking->night_count, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Cleaning Fee:</span>
                        <span class="text-slate-200">₱{{ number_format($booking->cleaning_fee, 2) }}</span>
                    </div>
                    @if($booking->hasSecurityDeposit())
                        <div class="flex items-center justify-between">
                            <span>Security Deposit:</span>
                            <span class="text-slate-200">₱{{ number_format($booking->security_deposit, 2) }}</span>
                        </div>
                    @endif
                    <div class="pt-2 border-t border-slate-800 flex items-center justify-between text-sm font-bold text-white">
                        <span>Total:</span>
                        <span class="text-base text-rose-400 font-black">₱{{ number_format($booking->total_amount, 2) }}</span>
                    </div>
                    @if($booking->hasSecurityDeposit())
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-400">Total collected (incl. deposit):</span>
                            <span class="font-bold text-slate-200">₱{{ number_format($booking->totalDueAmount(), 2) }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between pt-1">
                        <span>Payment Status:</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $booking->payment_status === 'paid' ? 'bg-emerald-950 text-emerald-400' : 'bg-amber-950 text-amber-400' }}">
                            {{ $booking->payment_status }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Security Deposit Settlement -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved"></i> Security Deposit
                </h3>

                @if(! $booking->hasSecurityDeposit())
                    <p class="text-xs text-slate-500">No security deposit was collected for this reservation.</p>
                @else
                    @php
                        $depositState = match ($booking->security_deposit_status) {
                            'due' => ['bg' => 'bg-amber-950', 'text' => 'text-amber-400', 'label' => 'Awaiting Payment'],
                            'held' => ['bg' => 'bg-blue-950', 'text' => 'text-blue-400', 'label' => 'Held'],
                            'released' => ['bg' => 'bg-emerald-950', 'text' => 'text-emerald-400', 'label' => 'Refunded in Full'],
                            'partially_released' => ['bg' => 'bg-amber-950', 'text' => 'text-amber-400', 'label' => 'Partially Refunded'],
                            'forfeited' => ['bg' => 'bg-rose-950', 'text' => 'text-rose-400', 'label' => 'Forfeited'],
                            default => ['bg' => 'bg-slate-800', 'text' => 'text-slate-400', 'label' => 'Not Applicable'],
                        };
                    @endphp

                    <div class="space-y-2 text-xs text-slate-400">
                        <div class="flex items-center justify-between">
                            <span>Deposit amount:</span>
                            <span class="text-slate-200">₱{{ number_format($booking->security_deposit, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Status:</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $depositState['bg'] }} {{ $depositState['text'] }}">{{ $depositState['label'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Renter checked out:</span>
                            <span class="text-slate-200">{{ $booking->hasCheckedOut() ? $booking->checkout_confirmed_at->format('M d, Y g:i A') : 'Not yet' }}</span>
                        </div>
                        @if($booking->refund_method)
                            <div class="flex items-center justify-between">
                                <span>Refund destination:</span>
                                <span class="text-slate-200">{{ $booking->refundMethodLabel() }} &bull; {{ $booking->maskedRefundAccountNumber() }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span>Account name:</span>
                                <span class="text-slate-200">{{ $booking->refund_account_name }}</span>
                            </div>
                        @endif
                        @if((float) $booking->security_deposit_deduction > 0)
                            <div class="flex items-center justify-between">
                                <span>Damage deduction:</span>
                                <span class="text-rose-400">− ₱{{ number_format($booking->security_deposit_deduction, 2) }}</span>
                            </div>
                        @endif
                        @if($booking->isSecurityDepositSettled())
                            <div class="flex items-center justify-between">
                                <span>Refunded to renter:</span>
                                <span class="text-emerald-400">₱{{ number_format($booking->security_deposit_returned, 2) }}</span>
                            </div>
                        @endif
                        @if($booking->security_deposit_released_at)
                            <div class="flex items-center justify-between">
                                <span>Settled on:</span>
                                <span class="text-slate-200">{{ $booking->security_deposit_released_at->format('M d, Y g:i A') }}</span>
                            </div>
                        @endif
                        @if($booking->security_deposit_notes)
                            <p class="p-3 bg-slate-950 rounded-xl border border-slate-800 text-[11px] text-slate-400 leading-relaxed">
                                <strong class="text-slate-200">Note:</strong> {{ $booking->security_deposit_notes }}
                            </p>
                        @endif
                    </div>

                    @if(! $booking->isSecurityDepositSettled() && $booking->booking_status === 'confirmed')
                        <form method="POST" action="{{ route('manager.bookings.complete', $booking) }}" class="pt-4 border-t border-slate-800 space-y-3">
                            @csrf
                            <div>
                                <label for="deduction_amount" class="block text-xs font-semibold text-slate-300 mb-1">Damage Deduction (PHP)</label>
                                <input type="number" step="0.01" id="deduction_amount" name="deduction_amount" min="0" max="{{ $booking->security_deposit }}" value="{{ old('deduction_amount', 0) }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                                <p class="text-[10px] text-slate-500 mt-1">Enter 0 to refund the full ₱{{ number_format($booking->security_deposit, 2) }} deposit. The remainder is refunded to the renter.</p>
                                @error('deduction_amount')
                                    <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="notes" class="block text-xs font-semibold text-slate-300 mb-1">Settlement Note <span class="font-normal text-slate-500">(optional)</span></label>
                                <textarea id="notes" name="notes" rows="2" maxlength="1000" placeholder="Explain any deduction, damage, or the condition of the unit on return..." class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white placeholder:text-slate-500 focus:ring-2 focus:ring-rose-500 focus:outline-hidden resize-none">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <p class="text-[10px] text-rose-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs transition-colors cursor-pointer flex items-center justify-center gap-2">
                                <i class="fa-solid fa-flag-checkered"></i>
                                <span>Close Stay &amp; Settle Deposit</span>
                            </button>
                        </form>
                    @elseif(! $booking->isSecurityDepositSettled())
                        <p class="p-3 bg-slate-950 rounded-xl border border-slate-800 text-[11px] text-slate-500 leading-relaxed">
                            <i class="fa-solid fa-circle-info"></i>
                            The deposit can be settled once this reservation reaches the confirmed stage.
                        </p>
                    @endif
                @endif
            </div>

            <!-- Audit Trail -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left"></i> Audit History
                </h3>

                <div class="space-y-4 text-xs">
                    @forelse($booking->statusHistories as $hist)
                        <div class="p-3 bg-slate-950 rounded-xl border border-slate-800 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-white uppercase text-[10px]">{{ str_replace('_', ' ', $hist->new_status) }}</span>
                                <span class="text-[10px] text-slate-500 font-mono">{{ $hist->created_at ? $hist->created_at->format('M d H:i') : '' }}</span>
                            </div>
                            @if($hist->remarks)
                                <p class="text-[11px] text-slate-400">{{ $hist->remarks }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-slate-500 text-xs">No audit logs.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Modal: Approve Payment & Set Unit Access Instructions -->
<div id="approvePaymentModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" style="display:none !important;">
    <div class="relative bg-slate-900 border border-slate-700/80 rounded-2xl shadow-2xl p-6 sm:p-7 max-w-lg w-full mx-auto animate-fade-in text-left">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-950/70 border border-emerald-800 flex items-center justify-center text-emerald-400 shrink-0">
                    <i class="fa-solid fa-key text-lg"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white tracking-tight">Approve Payment & Set Instructions</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Provide entry code & instructions for the renter.</p>
                </div>
            </div>
            <button type="button" onclick="closeApprovePaymentModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="approvePaymentForm" method="POST" action="" class="space-y-4">
            @csrf
            <input type="hidden" name="action" value="approve">

            <div class="p-3 bg-slate-950/70 rounded-xl border border-slate-800 text-xs flex items-center justify-between">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Renter & Unit</span>
                    <span id="modalRenterUnit" class="font-bold text-white"></span>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Amount Paid</span>
                    <span id="modalAmount" class="font-bold text-emerald-400 font-mono"></span>
                </div>
            </div>

            <div>
                <label for="modal_unit_code" class="block text-xs font-semibold text-slate-300 mb-1">
                    Unit Access Code / Keypad PIN / Lockbox Password <span class="text-slate-500 font-normal">(Optional)</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </span>
                    <input type="text" id="modal_unit_code" name="unit_code" placeholder="e.g. PIN: 4829, Lockbox: BLUE-42, or keyword: SUNSET" class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs font-mono font-bold text-white focus:ring-2 focus:ring-emerald-500 focus:outline-hidden">
                </div>
                <span class="text-[10px] text-slate-400 mt-1 block">Numbers or letters are fine. If provided, this code will immediately display in the renter's confirmed access card.</span>
            </div>

            <div>
                <label for="modal_access_instructions" class="block text-xs font-semibold text-slate-300 mb-1">
                    Check-in & Stay Instructions for Renter <span class="text-slate-500 font-normal">(Optional)</span>
                </label>
                <textarea id="modal_access_instructions" name="access_instructions" rows="3" placeholder="e.g. Keypad is located on front door. WiFi: PuyoDabaw_Guest / Pass: stay123. Gate buzzer is #4B. Trash bin behind unit." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-emerald-500 focus:outline-hidden"></textarea>
                <span class="text-[10px] text-slate-400 mt-1 block">Provide WiFi credentials, door access steps, or parking instructions.</span>
            </div>

            <div>
                <label for="modal_remarks" class="block text-xs font-semibold text-slate-400 mb-1">
                    Internal Payment Verification Remarks (Optional)
                </label>
                <input type="text" id="modal_remarks" name="remarks" placeholder="e.g. Verified via GCash / Bank reference" class="w-full px-3 py-2 rounded-xl border border-slate-800 bg-slate-950 text-xs text-slate-300">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeApprovePaymentModal()" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-all shadow-md shadow-emerald-950 cursor-pointer flex items-center gap-1.5">
                    <i class="fa-solid fa-check"></i> Approve & Save Instructions
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openApprovePaymentModal(actionUrl, renterName, unitName, amount, ref, existingCode, existingInstructions) {
    const modal = document.getElementById('approvePaymentModal');
    const form = document.getElementById('approvePaymentForm');
    if (!modal || !form) return;

    form.action = actionUrl;
    document.getElementById('modalRenterUnit').textContent = renterName + ' • ' + unitName;
    document.getElementById('modalAmount').textContent = '₱' + amount;
    
    const codeInput = document.getElementById('modal_unit_code');
    const instructionsInput = document.getElementById('modal_access_instructions');
    
    if (codeInput) {
        codeInput.value = existingCode || '';
    }
    if (instructionsInput) {
        instructionsInput.value = existingInstructions || '';
    }

    modal.style.setProperty('display', 'flex', 'important');
    document.body.style.overflow = 'hidden';
    setTimeout(() => { if (codeInput) codeInput.focus(); }, 100);
}

function closeApprovePaymentModal() {
    const modal = document.getElementById('approvePaymentModal');
    if (modal) {
        modal.style.setProperty('display', 'none', 'important');
        document.body.style.overflow = '';
    }
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeApprovePaymentModal();
});
</script>

@include('partials.decline-booking-modal')
@endsection

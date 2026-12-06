@extends('layouts.app')

@section('title', 'Reservation ' . $booking->booking_reference . ' - Puyo Dabaw')

@section('content')
<div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

    <!-- Top Action Breadcrumb -->
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-500 hover:text-[#26332F] flex items-center gap-1.5 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back to Explore
        </a>
        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-400">Reference:</span>
            <span class="px-2.5 py-1 rounded-lg bg-[#F5F7F5] text-[#26332F] font-mono text-xs font-bold border border-[#E3E9E5]">
                {{ $booking->booking_reference }}
            </span>
        </div>
    </div>

    <!-- Main Booking Summary Card -->
    <div class="bg-white rounded-3xl border border-[#E3E9E5] shadow-xs overflow-hidden mb-6">
        
        <!-- Status Banner -->
        @php
            $statusConfig = match($booking->booking_status) {
                'pending_review' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-800', 'border' => 'border-amber-200', 'icon' => 'fa-clock', 'label' => 'Under Host Review'],
                'approved_pending_payment' => ['bg' => 'bg-[#52796F]/10', 'text' => 'text-[#26332F]', 'border' => 'border-[#52796F]/20', 'icon' => 'fa-credit-card', 'label' => 'Approved - Payment Required'],
                'payment_under_review' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-800', 'border' => 'border-blue-200', 'icon' => 'fa-spinner', 'label' => 'Payment Receipt Under Review'],
                'confirmed' => ['bg' => 'bg-[#52796F]', 'text' => 'text-white', 'border' => 'border-[#416259]', 'icon' => 'fa-circle-check', 'label' => 'Reservation Confirmed!'],
                'rejected' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-800', 'border' => 'border-rose-200', 'icon' => 'fa-circle-xmark', 'label' => 'Booking Request Declined'],
                'cancelled' => ['bg' => 'bg-slate-50', 'text' => 'text-slate-800', 'border' => 'border-slate-200', 'icon' => 'fa-ban', 'label' => 'Booking Cancelled'],
                'completed' => ['bg' => 'bg-[#26332F]', 'text' => 'text-white', 'border' => 'border-black', 'icon' => 'fa-flag-checkered', 'label' => 'Stay Completed'],
                default => ['bg' => 'bg-slate-50', 'text' => 'text-slate-800', 'border' => 'border-slate-200', 'icon' => 'fa-info', 'label' => ucfirst($booking->booking_status)]
            };
        @endphp

        <div class="p-6 {{ $statusConfig['bg'] }} {{ $statusConfig['text'] }} border-b {{ $statusConfig['border'] }} flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center text-xl bg-white/20">
                    <i class="fa-solid {{ $statusConfig['icon'] }}"></i>
                </div>
                <div>
                    <h2 class="text-base font-extrabold tracking-tight">{{ $statusConfig['label'] }}</h2>
                    <p class="text-xs opacity-90 mt-0.5">
                        @if($booking->booking_status === 'pending_review')
                            Your booking request has been submitted. The host will review and approve your dates shortly.
                        @elseif($booking->booking_status === 'approved_pending_payment')
                            Your stay dates are approved! Please submit payment to guarantee and lock in your reservation.
                        @elseif($booking->booking_status === 'payment_under_review')
                            You have submitted your payment proof. The host is currently verifying your receipt.
                        @elseif($booking->booking_status === 'confirmed')
                            Your payment is verified. Your stay is 100% booked and confirmed!
                        @elseif($booking->booking_status === 'rejected')
                            The host was unable to accept this booking request.
                        @endif
                    </p>
                </div>
            </div>

            <!-- Dynamic CTA Button -->
            @if($booking->booking_status === 'approved_pending_payment')
                <a href="{{ route('bookings.payment', ['reference' => $booking->booking_reference]) }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-xs hover:shadow-md transition-all shrink-0">
                    <i class="fa-solid fa-qrcode"></i>
                    <span>Proceed to Payment</span>
                </a>
            @elseif($booking->booking_status === 'confirmed')
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
                    @if(! $booking->hasCheckedOut())
                        <button type="button" onclick="openRenterCheckoutModal('{{ route('bookings.checkout.store', ['reference' => $booking->booking_reference]) }}')" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#26332F] hover:bg-slate-50 text-xs font-bold border border-[#E3E9E5] shadow-xs hover:shadow-md transition-all">
                            <i class="fa-solid fa-sign-out-alt text-[#52796F]"></i>
                            <span>Confirm Check-Out</span>
                        </button>
                    @elseif(! $booking->isSecurityDepositSettled())
                        <button type="button" onclick="openRenterCheckoutModal('{{ route('bookings.checkout.store', ['reference' => $booking->booking_reference]) }}')" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-[#26332F] hover:bg-slate-50 text-xs font-bold border border-[#E3E9E5] shadow-xs hover:shadow-md transition-all">
                            <i class="fa-solid fa-pen text-[#52796F]"></i>
                            <span>Update Refund Details</span>
                        </button>
                    @else
                        <span class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white/90 text-[#26332F] text-xs font-bold border border-[#E3E9E5]">
                            <i class="fa-solid fa-circle-check text-[#52796F]"></i>
                            <span>Checked Out</span>
                        </span>
                    @endif
                    <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white text-[#26332F] hover:bg-slate-50 text-xs font-bold border border-[#E3E9E5] shadow-xs hover:shadow-md transition-all">
                        <i class="fa-solid fa-print"></i>
                        <span>Print Confirmation</span>
                    </button>
                </div>
            @endif
        </div>

        <!-- 4-Step Visual Progress Bar -->
        <div class="p-6 bg-[#F5F7F5]/50 border-b border-[#E3E9E5]">
            @php
                $steps = [
                    ['label' => 'Requested', 'icon' => 'fa-file-signature', 'done' => true],
                    ['label' => 'Approved', 'icon' => 'fa-thumbs-up', 'done' => in_array($booking->booking_status, ['approved_pending_payment', 'payment_under_review', 'confirmed', 'completed'])],
                    ['label' => 'Payment Sent', 'icon' => 'fa-receipt', 'done' => in_array($booking->booking_status, ['payment_under_review', 'confirmed', 'completed'])],
                    ['label' => 'Confirmed', 'icon' => 'fa-circle-check', 'done' => in_array($booking->booking_status, ['confirmed', 'completed'])],
                ];
                $activeCount = count(array_filter($steps, fn ($step) => $step['done']));
                $progressWidth = max(0, $activeCount - 1) * 25;
            @endphp

            <div class="relative">
                <div class="absolute top-[19px] left-[12.5%] right-[12.5%] h-[3px] rounded-full bg-[#E3E9E5]"></div>
                <div class="absolute top-[19px] left-[12.5%] h-[3px] rounded-full bg-[#52796F] transition-all duration-700 ease-out" style="width: {{ $progressWidth }}%"></div>

                <div class="relative grid grid-cols-4 text-center">
                    @foreach($steps as $index => $step)
                        @php
                            $isDone = $step['done'];
                            $isCurrent = $index === $activeCount - 1;
                            $isFinal = $index === count($steps) - 1;
                        @endphp
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm border-2 transition-all duration-300
                                {{ $isFinal && $isDone
                                    ? 'bg-emerald-600 border-emerald-600 text-white shadow-md shadow-emerald-600/25'
                                    : ($isDone
                                        ? 'bg-[#52796F] border-[#52796F] text-white shadow-sm'
                                        : 'bg-white border-[#E3E9E5] text-slate-400')
                                }} {{ $isCurrent ? ($isFinal && $isDone ? 'status-glow status-glow--emerald' : 'status-glow status-glow--sage') : '' }}">
                                <i class="fa-solid {{ $step['icon'] }}"></i>
                            </div>
                            <span class="mt-2 text-[11px] font-bold {{ $isDone ? 'text-[#26332F]' : 'text-slate-400' }}">{{ $step['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Confirmed Unit Access Instructions & Real-time Stay Timer -->
        @if(in_array($booking->booking_status, ['confirmed', 'completed']))
            <div class="p-6 sm:p-7 bg-gradient-to-br from-[#26332F] via-[#2D3C37] to-[#1C2723] text-white border-b border-[#E3E9E5]">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
                    
                    <!-- Left: Access Code & Keypad PIN & Host Instructions -->
                    <div class="space-y-4 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 text-xs font-bold uppercase tracking-wider">
                                <i class="fa-solid fa-key"></i> Confirmed Unit Access
                            </span>
                            <span class="text-xs text-slate-300">&bull; Authorized for {{ $booking->renter_name }}</span>
                        </div>

                        <!-- Big Access Code Box -->
                        <div>
                            <span class="text-xs text-slate-300 block mb-1.5 font-semibold">Unit Door Code / Keypad PIN / Lockbox Password:</span>
                            <div class="inline-flex items-center gap-3 p-3.5 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shadow-inner">
                                <i class="fa-solid fa-lock text-emerald-400 text-xl pl-1"></i>
                                <span class="font-mono text-2xl sm:text-3xl font-black tracking-widest text-emerald-300 select-all" id="renterUnitCodeDisplay">
                                    {{ $booking->unit_code ?: 'KEYPAD-ACTIVE' }}
                                </span>
                                <button type="button" onclick="copyUnitCode('{{ addslashes($booking->unit_code ?: 'KEYPAD-ACTIVE') }}')" id="copyCodeBtn" class="px-3 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold transition-all flex items-center gap-1.5 cursor-pointer border border-white/10">
                                    <i class="fa-regular fa-copy"></i>
                                    <span>Copy</span>
                                </button>
                            </div>
                        </div>

                        <!-- Check-in & Host Instructions -->
                        @if($booking->access_instructions || $booking->unit->location_notes)
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 text-xs space-y-1.5 max-w-xl">
                                <div class="font-bold uppercase tracking-wider text-emerald-400 flex items-center gap-1.5 text-[11px]">
                                    <i class="fa-solid fa-circle-info"></i> Host Check-in & Stay Instructions:
                                </div>
                                <p class="text-slate-200 leading-relaxed whitespace-pre-line text-xs font-medium">
                                    {{ $booking->access_instructions ?: $booking->unit->location_notes }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Right: Live Stay Timer Component -->
                    <div class="lg:w-80 shrink-0 bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/15 space-y-3.5 shadow-lg">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-300 flex items-center gap-1.5" id="timerStatusLabel">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Renter Stay Timer
                            </span>
                            <span class="text-[10px] px-2.5 py-0.5 rounded-full font-bold uppercase" id="timerBadge">
                                Live
                            </span>
                        </div>

                        <!-- Big Clock Display -->
                        <div class="text-center py-2 bg-black/20 rounded-xl border border-white/10">
                            <div id="stayTimerDisplay" class="font-mono text-2xl sm:text-3xl font-black tracking-tight text-white">
                                --:--:--
                            </div>
                            <span id="timerSubtext" class="text-[11px] text-slate-300 block mt-1 font-medium">
                                Initializing stay schedule...
                            </span>
                        </div>

                        <!-- Stay Progress Bar -->
                        <div class="space-y-1.5">
                            <div class="w-full bg-white/15 h-2 rounded-full overflow-hidden">
                                <div id="stayProgressBar" class="bg-gradient-to-r from-emerald-400 to-[#84A98C] h-full transition-all duration-1000" style="width: 0%"></div>
                            </div>
                            <div class="space-y-1 text-[10px] text-slate-300">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="flex items-center gap-1.5 shrink-0"><i class="fa-solid fa-right-to-bracket text-emerald-400"></i> Start</span>
                                    <span class="font-semibold text-white text-right">{{ $booking->check_in_date->format('D, M j, Y') }} &bull; {{ $booking->unit->check_in_time_label }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="flex items-center gap-1.5 shrink-0"><i class="fa-solid fa-right-from-bracket text-emerald-400"></i> End</span>
                                    <span class="font-semibold text-white text-right">{{ $booking->check_out_date->format('D, M j, Y') }} &bull; {{ $booking->unit->check_out_time_label }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="text-[10px] text-slate-400 text-center border-t border-white/10 pt-2">
                            Stay duration: {{ $booking->night_count }} {{ Str::plural('night', $booking->night_count) }}
                        </div>
                    </div>

                </div>
            </div>
        @endif

        <!-- Property & Stay Information Details -->
        <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Unit Card Overview -->
            <div class="md:col-span-1 space-y-4">
                @php
                    $unitImages = $booking->unit->images;
                    if ($unitImages->isEmpty()) {
                        $galleryList = collect([
                            (object) [
                                'url' => $booking->unit->primary_image_url,
                                'caption' => $booking->unit->unit_name,
                            ],
                        ]);
                    } else {
                        $primaryImage = $unitImages->firstWhere('is_primary', true) ?? $unitImages->first();
                        $galleryList = collect([$primaryImage])->concat($unitImages->reject(fn ($img) => $img->id === $primaryImage->id))->values();
                    }
                @endphp

                <div id="stay-photo-carousel" class="relative aspect-4/3 rounded-2xl overflow-hidden bg-slate-100 shadow-xs border border-[#E3E9E5] group">
                    @if($galleryList->count() > 1)
                        <div class="absolute top-2.5 left-2.5 z-20 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/50 backdrop-blur-md border border-white/15 text-[10px] font-semibold text-white pointer-events-none">
                            <i class="fa-regular fa-images"></i>
                            <span id="stay-slide-counter">1 / {{ $galleryList->count() }}</span>
                        </div>
                    @endif

                    @foreach($galleryList as $index => $image)
                        <img src="{{ $image->url }}"
                             alt="{{ $booking->unit->unit_name }}"
                             class="stay-slide absolute inset-0 w-full h-full object-cover transition-all duration-1000 ease-in-out group-hover:scale-105 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                             data-slide-index="{{ $index }}">
                    @endforeach
                </div>

                <div>
                    <h3 class="font-bold text-[#26332F] text-base leading-snug">{{ $booking->unit->unit_name }}</h3>
                    <p class="text-xs text-[#52796F] font-semibold mt-1">
                        <i class="fa-solid fa-location-dot"></i> {{ $booking->unit->city }}, Philippines
                    </p>
                    
                    @if($booking->booking_status === 'confirmed')
                        <div class="mt-3 p-3 bg-[#F5F7F5] rounded-xl border border-[#E3E9E5] text-xs text-[#26332F]">
                            <strong>Full Address:</strong><br>
                            {{ $booking->unit->address }}
                        </div>
                    @endif
                </div>

                <!-- Host Contact -->
                <div class="p-4 bg-[#F5F7F5] rounded-2xl border border-[#E3E9E5] text-xs space-y-2">
                    <div class="font-bold text-[#26332F] uppercase tracking-wider text-[10px]">Your Host</div>
                    <div class="font-semibold text-[#26332F]">{{ $booking->unit->manager->managerProfile?->business_name ?: $booking->unit->manager->name }}</div>
                    @if($booking->unit->manager->managerProfile?->contact_number)
                        <div class="text-slate-600 flex items-center gap-1.5">
                            <i class="fa-solid fa-phone text-[#52796F]"></i> {{ $booking->unit->manager->managerProfile->contact_number }}
                        </div>
                    @endif
                    <div class="text-slate-600 flex items-center gap-1.5">
                        <i class="fa-solid fa-envelope text-[#52796F]"></i> {{ $booking->unit->manager->email }}
                    </div>
                </div>
            </div>

            <!-- Booking Details & Pricing -->
            <div class="md:col-span-2 space-y-6">
                
                <!-- Stay Schedule -->
                <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-[#F5F7F5] border border-[#E3E9E5]">
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Check-in</span>
                        <span class="text-sm font-bold text-[#26332F]">{{ $booking->check_in_date->format('D, M j, Y') }}</span>
                        <span class="text-xs text-slate-500 block">After {{ $booking->unit->check_in_time_label }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Check-out</span>
                        <span class="text-sm font-bold text-[#26332F]">{{ $booking->check_out_date->format('D, M j, Y') }}</span>
                        <span class="text-xs text-slate-500 block">Before {{ $booking->unit->check_out_time_label }}</span>
                    </div>
                </div>

                <!-- Guest & Special Requests -->
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block font-medium">Guest Name:</span>
                        <span class="font-semibold text-[#26332F]">{{ $booking->renter_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-medium">Party Size:</span>
                        <span class="font-semibold text-[#26332F]">{{ $booking->guest_count }} guests ({{ $booking->night_count }} nights)</span>
                    </div>
                </div>

                @if($booking->special_requests)
                    <div class="p-3 bg-[#F5F7F5] rounded-xl border border-[#E3E9E5] text-xs">
                        <span class="font-bold text-[#26332F]">Special Requests:</span>
                        <p class="text-slate-600 mt-0.5">{{ $booking->special_requests }}</p>
                    </div>
                @endif

                <!-- Digital Agreement Acknowledgement -->
                <div class="rounded-2xl border border-[#E3E9E5] bg-[#F5F7F5] overflow-hidden">
                    <div class="flex items-center justify-between gap-3 px-4 py-3">
                        <span class="flex items-center gap-2 text-xs font-bold text-[#26332F]">
                            <i class="fa-solid fa-file-shield text-[#52796F]"></i> Damage, Loss &amp; Property Responsibility Agreement
                        </span>
                        @if($booking->hasAcceptedAgreement())
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200 flex items-center gap-1 shrink-0">
                                <i class="fa-solid fa-circle-check"></i> Accepted
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-800 border border-amber-200 shrink-0">
                                Not Accepted
                            </span>
                        @endif
                    </div>
                    @if($booking->hasAcceptedAgreement())
                        <p class="px-4 pb-2 text-[11px] text-slate-500">
                            You accepted version {{ $booking->agreement_version }} on {{ $booking->agreement_accepted_at->format('M j, Y \a\t g:i A') }}.
                        </p>
                    @endif
                    <details class="group border-t border-[#E3E9E5] bg-white/60">
                        <summary class="px-4 py-2.5 cursor-pointer list-none flex items-center justify-between text-[11px] font-semibold text-[#52796F]">
                            View agreement terms
                            <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform text-[10px]"></i>
                        </summary>
                        <div class="px-4 pb-4 pt-1 max-h-72 overflow-y-auto border-t border-[#E3E9E5]">
                            @include('partials.renter-agreement')
                        </div>
                    </details>
                </div>

                <!-- Pricing Breakdown -->
                <div class="p-5 rounded-2xl bg-[#F5F7F5] border border-[#E3E9E5] space-y-2.5 text-xs">
                    <div class="font-bold text-[#26332F] uppercase tracking-wider text-[10px] pb-1 border-b border-[#E3E9E5]">
                        Price Snapshot Breakdown
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>₱{{ number_format($booking->nightly_rate, 2) }} &times; {{ $booking->night_count }} nights</span>
                        <span class="font-semibold text-[#26332F]">₱{{ number_format($booking->nightly_rate * $booking->night_count, 2) }}</span>
                    </div>
                    @if($booking->cleaning_fee > 0)
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Cleaning fee</span>
                            <span class="font-semibold text-[#26332F]">₱{{ number_format($booking->cleaning_fee, 2) }}</span>
                        </div>
                    @endif
                    @if($booking->hasSecurityDeposit())
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="flex items-center gap-1.5">Security deposit <span class="text-[10px] font-bold uppercase tracking-wider text-[#52796F] bg-[#52796F]/10 px-1.5 py-0.5 rounded">Refundable</span></span>
                            <span class="font-semibold text-[#26332F]">₱{{ number_format($booking->security_deposit, 2) }}</span>
                        </div>
                    @endif
                    <div class="pt-2 border-t border-[#E3E9E5] flex items-center justify-between text-sm font-bold text-[#26332F]">
                        <span>Total Reservation Cost</span>
                        <span class="text-base font-black text-[#52796F]">₱{{ number_format($booking->total_amount, 2) }}</span>
                    </div>
                    @if($booking->hasSecurityDeposit())
                        <div class="flex items-center justify-between text-sm font-bold text-[#26332F]">
                            <span>Total Due (incl. deposit)</span>
                            <span class="text-base font-black text-[#52796F]">₱{{ number_format($booking->totalDueAmount(), 2) }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between pt-1 text-[11px]">
                        <span class="text-slate-500">Payment Status:</span>
                        <span class="px-2 py-0.5 rounded-full font-bold uppercase tracking-wider text-[10px] {{ $booking->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($booking->payment_status === 'pending_verification' ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-700') }}">
                            {{ str_replace('_', ' ', $booking->payment_status) }}
                        </span>
                    </div>
                </div>

                <!-- Security Deposit Status -->
                @if($booking->hasSecurityDeposit())
                    @php
                        $depositState = match ($booking->security_deposit_status) {
                            'due' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-800', 'border' => 'border-amber-200', 'icon' => 'fa-hourglass-half', 'label' => 'Awaiting Payment'],
                            'held' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'border' => 'border-blue-200', 'icon' => 'fa-shield-halved', 'label' => 'Held by the Host'],
                            'released' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-800', 'border' => 'border-emerald-200', 'icon' => 'fa-circle-check', 'label' => 'Refunded in Full'],
                            'partially_released' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-800', 'border' => 'border-amber-200', 'icon' => 'fa-scale-balanced', 'label' => 'Partially Refunded'],
                            'forfeited' => ['bg' => 'bg-rose-100', 'text' => 'text-rose-800', 'border' => 'border-rose-200', 'icon' => 'fa-circle-exclamation', 'label' => 'Applied to Damage'],
                            default => ['bg' => 'bg-slate-200', 'text' => 'text-slate-700', 'border' => 'border-slate-300', 'icon' => 'fa-info', 'label' => 'Not Applicable'],
                        };
                    @endphp
                    <div class="rounded-2xl border border-[#E3E9E5] bg-white overflow-hidden">
                        <div class="flex items-center justify-between gap-3 px-4 py-3 bg-[#F5F7F5] border-b border-[#E3E9E5]">
                            <span class="flex items-center gap-2 text-xs font-bold text-[#26332F]">
                                <i class="fa-solid fa-shield-halved text-[#52796F]"></i> Security Deposit
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $depositState['bg'] }} {{ $depositState['text'] }} border {{ $depositState['border'] }} flex items-center gap-1 shrink-0">
                                <i class="fa-solid {{ $depositState['icon'] }}"></i> {{ $depositState['label'] }}
                            </span>
                        </div>
                        <div class="p-4 space-y-2.5 text-xs">
                            <div class="flex items-center justify-between text-slate-600">
                                <span>Deposit collected</span>
                                <span class="font-semibold text-[#26332F]">₱{{ number_format($booking->security_deposit, 2) }}</span>
                            </div>
                            @if((float) $booking->security_deposit_deduction > 0)
                                <div class="flex items-center justify-between text-slate-600">
                                    <span>Damage deduction</span>
                                    <span class="font-semibold text-rose-700">− ₱{{ number_format($booking->security_deposit_deduction, 2) }}</span>
                                </div>
                            @endif
                            @if($booking->isSecurityDepositSettled())
                                <div class="flex items-center justify-between text-slate-600">
                                    <span>Refunded to you</span>
                                    <span class="font-semibold text-emerald-700">₱{{ number_format($booking->security_deposit_returned, 2) }}</span>
                                </div>
                            @else
                                <div class="flex items-center justify-between text-slate-600">
                                    <span>Refundable to you</span>
                                    <span class="font-semibold text-[#26332F]">₱{{ number_format($booking->securityDepositBalance(), 2) }}</span>
                                </div>
                            @endif

                            @if($booking->hasCheckedOut())
                                <div class="pt-2.5 border-t border-[#E3E9E5] space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-500">Checked out</span>
                                        <span class="font-semibold text-[#26332F]">{{ $booking->checkout_confirmed_at->format('M j, Y g:i A') }}</span>
                                    </div>
                                    @if($booking->refund_method)
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500">Refund destination</span>
                                            <span class="font-semibold text-[#26332F]">{{ $booking->refundMethodLabel() }} &bull; {{ $booking->maskedRefundAccountNumber() }}</span>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <p class="pt-2.5 border-t border-[#E3E9E5] text-[11px] text-slate-500 leading-relaxed">
                                    <i class="fa-solid fa-circle-info text-[#52796F]"></i>
                                    Your deposit is returned to you once you check out and the host inspects the unit. You will be able to choose where to receive the refund.
                                </p>
                            @endif

                            @if($booking->security_deposit_notes)
                                <p class="p-3 rounded-xl bg-[#F5F7F5] border border-[#E3E9E5] text-[11px] text-slate-600 leading-relaxed">
                                    <strong class="text-[#26332F]">Host note:</strong> {{ $booking->security_deposit_notes }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Payment Attempts / Receipts Submitted -->
                @if($booking->payments->count() > 0)
                    <div class="pt-4 border-t border-[#E3E9E5]">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Submitted Payment Proofs</h4>
                        <div class="space-y-3">
                            @foreach($booking->payments as $payment)
                                <div class="p-3.5 rounded-xl border border-[#E3E9E5] bg-white flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-3">
                                        <i class="fa-solid fa-receipt text-[#52796F] text-lg"></i>
                                        <div>
                                            <span class="font-bold text-[#26332F]">{{ $payment->payment_method }}</span>
                                            <span class="text-slate-400 ml-2 font-mono">Ref: {{ $payment->payment_reference }}</span>
                                            @if($payment->provider_transaction_id)
                                                <div class="text-[11px] text-slate-500">Txn: {{ $payment->provider_transaction_id }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $payment->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($payment->payment_status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-800') }}">
                                            {{ $payment->payment_status }}
                                        </span>
                                        @if($payment->receipt_path)
                                            <a href="{{ asset('storage/' . $payment->receipt_path) }}" target="_blank" class="block text-[11px] text-[#52796F] hover:underline mt-1">
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Receipt
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </div>

    <!-- Quick Access QR: faster login for your next visit -->
    <div class="bg-white rounded-3xl border border-[#E3E9E5] shadow-xs p-6 sm:p-8 mb-8">
        <div class="flex flex-col sm:flex-row items-center gap-6 sm:gap-8">

            <div class="shrink-0 p-3 bg-white rounded-2xl border border-[#E3E9E5] shadow-xs">
                <canvas id="bookingQrCanvas" width="240" height="240" class="w-[240px] h-[240px] rounded-lg" aria-label="Reservation Quick Access QR code"></canvas>
            </div>

            <div class="flex-1 text-center sm:text-left">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#26332F] flex items-center gap-2 justify-center sm:justify-start">
                    <i class="fa-solid fa-qrcode text-[#52796F]"></i> Quick Access QR
                </h3>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Download or screenshot this QR to log in to this reservation faster next time.
                    Just scan it with your phone camera &mdash; there is no need to type your reference or 6-digit access code again.
                </p>

                <div class="flex flex-wrap items-center gap-2.5 mt-4 justify-center sm:justify-start">
                    <button type="button" id="downloadQrPng" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-xs hover:shadow-md transition-all cursor-pointer">
                        <i class="fa-solid fa-download"></i>
                        <span>Download PNG</span>
                    </button>
                    <button type="button" id="downloadQrJpg" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#84A98C] hover:bg-[#6f9480] text-white text-xs font-bold shadow-xs hover:shadow-md transition-all cursor-pointer">
                        <i class="fa-solid fa-download"></i>
                        <span>Download JPG</span>
                    </button>
                    <span class="inline-flex items-center gap-2 px-3 py-2.5 rounded-xl bg-[#F5F7F5] border border-[#E3E9E5] text-[11px] font-semibold text-[#26332F]">
                        <i class="fa-solid fa-hashtag text-[#52796F]"></i> {{ $booking->booking_reference }}
                    </span>
                </div>

                <p class="text-[11px] text-slate-400 mt-3 flex items-center gap-1.5 justify-center sm:justify-start">
                    <i class="fa-solid fa-shield-halved"></i>
                    Keep this QR private &mdash; anyone who scans it can open this reservation.
                </p>
            </div>

        </div>
    </div>

    <!-- Optional rating card: rendered only for paid bookings that have checked out -->
    @if($booking->payment_status === 'paid' && $booking->hasCheckedOut())
        <div class="bg-white rounded-3xl border border-[#E3E9E5] shadow-xs p-6 sm:p-8 mb-8">
            @if($booking->review)
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#26332F] flex items-center gap-2">
                    <i class="fa-solid fa-star text-amber-400"></i> Thank You for Your Review
                </h3>
                <p class="text-xs text-slate-500 mt-1">Your rating helps future guests choose with confidence.</p>

                <div class="mt-4 p-4 rounded-2xl bg-[#F5F7F5] border border-[#E3E9E5] max-w-xl">
                    @include('partials.stars', ['rating' => $booking->review->rating, 'iconSize' => 'text-base'])
                    @if($booking->review->description)
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $booking->review->description }}</p>
                    @endif
                </div>
            @else
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#26332F] flex items-center gap-2">
                    <i class="fa-solid fa-star text-[#52796F]"></i> Review Your Stay
                </h3>
                <p class="text-xs text-slate-500 mt-1">How was your stay at {{ $booking->unit->unit_name }}? A rating takes one tap and helps future guests &mdash; leaving a review is optional.</p>

                <form method="POST" action="{{ route('bookings.review.store', ['reference' => $booking->booking_reference]) }}" class="mt-5 space-y-4 max-w-xl">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Your Rating</label>
                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <input type="radio" id="star-{{ $i }}" name="rating" value="{{ $i }}" required class="peer sr-only" {{ old('rating') == $i ? 'checked' : '' }}>
                                <label for="star-{{ $i }}" class="cursor-pointer text-2xl text-slate-300 peer-checked:text-amber-400 hover:text-amber-300 transition-colors" title="{{ $i }} star{{ $i > 1 ? 's' : '' }}">
                                    <i class="fa-solid fa-star"></i>
                                </label>
                            @endfor
                        </div>
                        @error('rating')
                            <p class="text-[11px] text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="review-description" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">
                            Your Review <span class="normal-case font-medium text-slate-400">(optional)</span>
                        </label>
                        <textarea id="review-description" name="description" rows="3" maxlength="2000" placeholder="Share a few words about your stay..." class="w-full rounded-xl border border-[#E3E9E5] bg-[#F5F7F5] px-3.5 py-3 text-xs text-[#26332F] placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#52796F]/30 focus:border-[#52796F] resize-none transition-all">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-[11px] text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-xs hover:shadow-md transition-all cursor-pointer">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Submit Review</span>
                    </button>
                </form>
            @endif
        </div>
    @endif

    <!-- Review prompt: available once the stay is over -->
    @if($booking->payment_status === 'paid' && ! $booking->hasCheckedOut())
        <div class="bg-white rounded-3xl border border-[#E3E9E5] shadow-xs p-6 sm:p-8 mb-8">
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#26332F] flex items-center gap-2">
                <i class="fa-solid fa-star text-amber-400"></i> Review Your Stay
            </h3>
            <p class="text-xs text-slate-500 mt-1">Confirm your check-out first, then tell us how your stay at {{ $booking->unit->unit_name }} went.</p>
            <button type="button" onclick="openRenterCheckoutModal('{{ route('bookings.checkout.store', ['reference' => $booking->booking_reference]) }}')" class="mt-5 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-xs hover:shadow-md transition-all cursor-pointer">
                <i class="fa-solid fa-sign-out-alt"></i>
                <span>Confirm Check-Out</span>
            </button>
        </div>
    @endif

    <!-- Booking Status Audit History -->
    <div class="bg-white rounded-3xl border border-[#E3E9E5] shadow-xs p-6 sm:p-8">
        <h3 class="text-sm font-bold uppercase tracking-wider text-[#26332F] mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-[#52796F]"></i> Reservation Activity & Audit Trail
        </h3>
        
        <div class="relative pl-6 space-y-6 before:content-[''] before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-[#E3E9E5]">
            @forelse($booking->statusHistories as $history)
                <div class="relative">
                    <div class="absolute -left-6 top-1 w-3.5 h-3.5 rounded-full bg-[#52796F] border-2 border-white shadow-xs"></div>
                    <div class="text-xs">
                        <span class="font-bold text-[#26332F] uppercase tracking-wide">
                            {{ str_replace('_', ' ', $history->new_status) }}
                        </span>
                        <span class="text-slate-400 ml-2 font-mono text-[11px]">
                            {{ $history->created_at ? $history->created_at->format('M d, Y h:i A') : '' }}
                        </span>
                        @if($history->remarks)
                            <p class="text-slate-600 mt-1 bg-[#F5F7F5] p-2.5 rounded-xl border border-[#E3E9E5] text-xs">{{ $history->remarks }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No activity recorded yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Renter & Host Conversation -->
    @php
        $hostName = $booking->unit->manager->managerProfile?->business_name ?: $booking->unit->manager->name;
    @endphp
    <div class="mt-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#26332F] flex items-center gap-2">
                <i class="fa-solid fa-comments text-[#52796F]"></i> Messages with your Host
            </h3>
            <span class="text-[11px] text-slate-400 flex items-center gap-1.5">
                <i class="fa-solid fa-lock text-[#52796F]"></i> Private &mdash; only you and the host
            </span>
        </div>
        @include('partials.booking-chat', [
            'booking' => $booking,
            'viewer' => 'renter',
            'theme' => 'light',
            'sendUrl' => route('bookings.access.messages.store', ['reference' => $booking->booking_reference]),
            'pollUrl' => route('bookings.access.messages', ['reference' => $booking->booking_reference]),
            'counterpartName' => $hostName,
            'counterpartSubtitle' => 'Your host for ' . $booking->unit->unit_name,
        ])
    </div>

    <!-- Unit Location Map -->
    <div class="mt-6 bg-white rounded-3xl border border-[#E3E9E5] shadow-xs overflow-hidden">
        <div class="p-6 border-b border-[#E3E9E5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-[#26332F] flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-[#52796F]"></i> Where you'll be
                </h3>
                <p class="text-xs text-slate-500 mt-1">{{ $booking->unit->city }}, Philippines &bull; approximate neighborhood preview</p>
            </div>
            <button type="button" id="stay-locate-btn" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-xs transition-all shrink-0">
                <i class="fa-solid fa-location-crosshairs"></i>
                <span>Check my location</span>
            </button>
        </div>

        <div id="stay-unit-map" class="w-full h-80 z-10"></div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-6 py-4 text-xs text-slate-500 border-t border-[#E3E9E5]">
            <span><i class="fa-solid fa-lock text-slate-400 mr-1"></i> Exact street address is provided with your confirmed booking.</span>
            <span id="stay-locate-status" class="hidden font-semibold"></span>
        </div>
    </div>

    {{-- Check-out modal: shown on confirmed stays that still need a refund destination --}}
    @if($booking->booking_status === 'confirmed' && ! $booking->isSecurityDepositSettled())
        @include('partials.renter-checkout-modal')
    @endif

</div>
@endsection

@push('scripts')
<script>
function copyUnitCode(text) {
    if (!navigator.clipboard) {
        const el = document.createElement('textarea');
        el.value = text;
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
    } else {
        navigator.clipboard.writeText(text);
    }
    const btn = document.getElementById('copyCodeBtn');
    if (btn) {
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-check text-emerald-300"></i> <span>Copied!</span>';
        btn.classList.add('bg-emerald-600/40');
        setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.classList.remove('bg-emerald-600/40');
        }, 2000);
    }
}

// Live Stay Timer Functionality
// The clock stays frozen until the renter's exact check-in date/time begins,
// then it counts down the time remaining until check-out.
(function initStayTimer() {
    const checkInDateStr = @json($booking->check_in_date->format('Y-m-d'));
    const checkOutDateStr = @json($booking->check_out_date->format('Y-m-d'));
    const checkInTimeValue = @json($booking->unit->check_in_time ?? \App\Models\Unit::DEFAULT_CHECK_IN_TIME);
    const checkOutTimeValue = @json($booking->unit->check_out_time ?? \App\Models\Unit::DEFAULT_CHECK_OUT_TIME);
    const startLabel = @json($booking->check_in_date->format('D, M j, Y') . ' - ' . $booking->unit->check_in_time_label);
    const endLabel = @json($booking->check_out_date->format('D, M j, Y') . ' - ' . $booking->unit->check_out_time_label);

    // Check-in starts at the unit's check-in time (default 14:00) in the renter's local timezone
    const checkInTime = new Date(checkInDateStr + 'T' + checkInTimeValue + ':00').getTime();
    // Check-out ends at the unit's check-out time (default 12:00) in the renter's local timezone
    const checkOutTime = new Date(checkOutDateStr + 'T' + checkOutTimeValue + ':00').getTime();

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    function formatSpan(ms) {
        const totalSeconds = Math.max(0, Math.floor(ms / 1000));
        const days = Math.floor(totalSeconds / 86400);
        const hours = Math.floor((totalSeconds % 86400) / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;
        return (days > 0 ? days + 'd ' : '') + pad(hours) + ':' + pad(minutes) + ':' + pad(seconds);
    }

    function setBadge(badge, cls, text) {
        if (!badge) return;
        badge.className = 'text-[10px] px-2.5 py-0.5 rounded-full font-bold uppercase ' + cls;
        badge.textContent = text;
    }

    function tick() {
        const now = new Date().getTime();
        const display = document.getElementById('stayTimerDisplay');
        const subtext = document.getElementById('timerSubtext');
        const badge = document.getElementById('timerBadge');
        const progressBar = document.getElementById('stayProgressBar');

        if (!display) return;

        if (now < checkInTime) {
            // Clock is frozen - it does not move before the exact check-in date/time
            display.textContent = '--:--:--';
            if (subtext) {
                subtext.innerHTML = '<i class="fa-solid fa-pause mr-1"></i> Timer starts ' + startLabel;
            }
            setBadge(badge, 'bg-amber-400/20 text-amber-300 border border-amber-400/30', 'Upcoming');
            if (progressBar) progressBar.style.width = '0%';
        } else if (now < checkOutTime) {
            // Stay has started - show the time remaining until check-out
            const remaining = checkOutTime - now;
            const elapsed = now - checkInTime;
            const totalDuration = checkOutTime - checkInTime;

            display.textContent = formatSpan(remaining);

            const rDays = Math.floor(remaining / (1000 * 60 * 60 * 24));
            const rHours = Math.floor((remaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const rMinutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));

            if (subtext) {
                subtext.innerHTML = '<span class="text-emerald-300 font-semibold"><i class="fa-solid fa-hourglass-half mr-1"></i> Time remaining</span> (' + (rDays > 0 ? rDays + 'd ' : '') + rHours + 'h ' + rMinutes + 'm until check-out)';
            }
            setBadge(badge, 'bg-emerald-500/30 text-emerald-300 border border-emerald-400/50 animate-pulse', 'Active Stay');

            const progress = Math.min(100, Math.max(0, (elapsed / totalDuration) * 100));
            if (progressBar) progressBar.style.width = progress.toFixed(1) + '%';
        } else {
            // Stay completed
            display.textContent = 'Completed';
            if (subtext) {
                subtext.innerHTML = 'Checked out ' + endLabel;
            }
            setBadge(badge, 'bg-slate-400/20 text-slate-300 border border-slate-400/30', 'Checked Out');
            if (progressBar) progressBar.style.width = '100%';
        }
    }

    tick();
    setInterval(tick, 1000);
})();
</script>
@endpush

@push('scripts')
<script src="{{ asset('vendor/qrcode.min.js') }}"></script>
<script>
(function initBookingQr() {
    const canvas = document.getElementById('bookingQrCanvas');
    if (!canvas) {
        return;
    }

    if (typeof QRCode === 'undefined') {
        const wrap = canvas.parentElement;
        if (wrap) {
            wrap.innerHTML = '<div class="w-[240px] h-[240px] flex items-center justify-center text-center text-[11px] text-slate-400 p-3">QR code could not be loaded. Please refresh the page.</div>';
        }
        return;
    }

    const qrData = @json($booking->qrLoginUrl());
    const qrSize = 480;

    QRCode.toCanvas(canvas, qrData, {
        width: qrSize,
        margin: 4,
        errorCorrectionLevel: 'M',
        color: { dark: '#26332F', light: '#FFFFFF' },
    }, function (error) {
        if (error) {
            console.error('QR generation failed:', error);
        }
    });

    function downloadQr(extension, mimeType) {
        try {
            const link = document.createElement('a');
            link.download = 'PuyoDabaw-{{ $booking->booking_reference }}-QR.' + extension;
            link.href = canvas.toDataURL(mimeType, 0.95);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        } catch (e) {
            console.error('QR download failed:', e);
        }
    }

    const pngBtn = document.getElementById('downloadQrPng');
    if (pngBtn) {
        pngBtn.addEventListener('click', function () {
            downloadQr('png', 'image/png');
        });
    }

    const jpgBtn = document.getElementById('downloadQrJpg');
    if (jpgBtn) {
        jpgBtn.addEventListener('click', function () {
            downloadQr('jpg', 'image/jpeg');
        });
    }
})();
</script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Auto-changing unit photo showcase
    (function initStayPhotoCarousel() {
        const slides = document.querySelectorAll('.stay-slide');
        const counter = document.getElementById('stay-slide-counter');
        const container = document.getElementById('stay-photo-carousel');

        if (!slides || slides.length <= 1) return;

        let currentIndex = 0;
        let timer = null;
        const intervalMs = 3500;

        function showSlide(index) {
            if (index < 0) index = slides.length - 1;
            if (index >= slides.length) index = 0;

            slides.forEach((slide, i) => {
                slide.classList.toggle('opacity-100', i === index);
                slide.classList.toggle('opacity-0', i !== index);
            });

            if (counter) {
                counter.textContent = (index + 1) + ' / ' + slides.length;
            }

            currentIndex = index;
        }

        function stopTimer() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        function startTimer() {
            stopTimer();
            timer = setInterval(() => showSlide(currentIndex + 1), intervalMs);
        }

        startTimer();

        if (container) {
            container.addEventListener('mouseenter', stopTimer);
            container.addEventListener('mouseleave', startTimer);
        }
    })();
});
</script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Unit location map with user location check
    const mapEl = document.getElementById('stay-unit-map');
    if (!mapEl || typeof L === 'undefined' || typeof initUserLocation === 'undefined') return;

    const unitLat = {{ $booking->unit->latitude ?: 7.0736 }};
    const unitLng = {{ $booking->unit->longitude ?: 125.6110 }};
    const unitLabel = @json($booking->unit->unit_name);
    const unitCity = @json($booking->unit->city);

    const map = L.map('stay-unit-map').setView([unitLat, unitLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const unitIcon = L.divIcon({
        className: 'custom-pin',
        html: '<div style="background-color: #52796F; color: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.2); border: 2px solid white;"><i class="fa-solid fa-house" style="font-size: 16px;"></i></div>',
        iconSize: [36, 36],
        iconAnchor: [18, 18],
    });

    L.marker([unitLat, unitLng], { icon: unitIcon }).addTo(map)
        .bindPopup(`<b style="font-family: 'Plus Jakarta Sans', sans-serif;">${unitLabel}</b><br><span style="font-size: 11px; color: #64748b;">${unitCity}, Philippines</span>`)
        .openPopup();

    window.initUserLocation({
        map: map,
        lat: unitLat,
        lng: unitLng,
        label: unitLabel,
        buttonId: 'stay-locate-btn',
        statusId: 'stay-locate-status',
    });
});
</script>
@endpush

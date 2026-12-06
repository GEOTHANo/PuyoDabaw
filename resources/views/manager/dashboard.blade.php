@extends('layouts.portal')

@section('title', 'Host Dashboard | Puyo Dabaw')
@section('header_title', 'Host Manager Dashboard')

@section('content')
<div class="space-y-8">

    <!-- Host Verification Status Banner -->
    @if($profile && ! $profile->isVerified())
        <div class="p-5 rounded-2xl bg-amber-950/40 border border-amber-800/80 flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-amber-900/50 text-amber-400 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div>
                <h4 class="text-sm font-bold text-amber-300">Host Account Verification Pending</h4>
                <p class="text-xs text-amber-400/90 mt-1 leading-relaxed">
                    Your submitted business credentials are under review by the platform Superadmin. Once approved, your listings will automatically become live to renters on the public catalog.
                </p>
            </div>
        </div>
    @endif

    <!-- Primary Key Metrics Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <!-- Total Units -->
        <div class="bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 shadow-sm hover:border-slate-700 transition-all">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Properties</span>
                <i class="fa-solid fa-hotel text-slate-500"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ $totalUnits }}</div>
            <div class="text-xs text-slate-400 mt-2 flex items-center gap-1.5">
                <span class="text-emerald-400 font-semibold">{{ $activeUnits }} active</span>
                <span>listed properties</span>
            </div>
        </div>

        <!-- Pending Bookings -->
        <div class="bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 shadow-sm hover:border-slate-700 transition-all">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Pending Review</span>
                <i class="fa-solid fa-clock text-amber-400"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-amber-400">{{ $pendingReviewBookings }}</div>
            <div class="text-xs text-slate-400 mt-2">
                Awaiting your approval
            </div>
        </div>

        <!-- Payments to Verify -->
        <div class="bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 shadow-sm hover:border-slate-700 transition-all">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Verify Payments</span>
                <i class="fa-solid fa-receipt text-blue-400"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-blue-400">{{ $pendingPaymentsCount }}</div>
            <div class="text-xs text-slate-400 mt-2">
                Receipts submitted by renters
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 shadow-sm hover:border-slate-700 transition-all">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Total Earnings</span>
                <i class="fa-solid fa-peso-sign text-emerald-400"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400">₱{{ number_format($totalEarnings, 0) }}</div>
            <div class="text-xs text-slate-400 mt-2 flex items-center gap-1.5">
                <span class="text-emerald-400 font-semibold">{{ $confirmedBookingsCount }}</span>
                <span>confirmed bookings</span>
            </div>
        </div>

    </div>

    <!-- Secondary Operational KPI Highlights -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
        <div class="bg-slate-900/40 rounded-xl p-4 border border-slate-800/80">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Avg. Booking Value</span>
            <div class="text-lg sm:text-xl font-bold text-white mt-1">₱{{ number_format($avgBookingValue, 0) }}</div>
            <span class="text-[10px] text-slate-500 mt-0.5 block">per completed stay</span>
        </div>
        <div class="bg-slate-900/40 rounded-xl p-4 border border-slate-800/80">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Avg. Stay Duration</span>
            <div class="text-lg sm:text-xl font-bold text-white mt-1">{{ number_format($avgStayLength, 1) }} <span class="text-xs font-normal text-slate-400">nights</span></div>
            <span class="text-[10px] text-slate-500 mt-0.5 block">across all reservations</span>
        </div>
        <div class="bg-slate-900/40 rounded-xl p-4 border border-slate-800/80">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Total Nights Booked</span>
            <div class="text-lg sm:text-xl font-bold text-white mt-1">{{ $totalNightsBooked }} <span class="text-xs font-normal text-slate-400">nights</span></div>
            <span class="text-[10px] text-emerald-400 mt-0.5 block">occupied across listings</span>
        </div>
        <div class="bg-slate-900/40 rounded-xl p-4 border border-slate-800/80">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Total Guests Hosted</span>
            <div class="text-lg sm:text-xl font-bold text-white mt-1">{{ $totalGuestsServed }} <span class="text-xs font-normal text-slate-400">guests</span></div>
            <span class="text-[10px] text-[#84A98C] mt-0.5 block">accommodated to date</span>
        </div>
        <div class="bg-slate-900/40 rounded-xl p-4 border border-slate-800/80">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Deposits Held</span>
            <div class="text-lg sm:text-xl font-bold text-white mt-1">₱{{ number_format($depositsHeld, 0) }}</div>
            <span class="text-[10px] text-amber-400 mt-0.5 block">refundable, held in trust</span>
        </div>
        <div class="bg-slate-900/40 rounded-xl p-4 border border-slate-800/80">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Pending Releases</span>
            <div class="text-lg sm:text-xl font-bold text-white mt-1">{{ $pendingDepositReleases }} <span class="text-xs font-normal text-slate-400">stays</span></div>
            <span class="text-[10px] text-rose-400 mt-0.5 block">checked out, awaiting settlement</span>
        </div>
    </div>

    <!-- Quick Action Bar -->
    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
        <a href="{{ route('manager.units.create') }}" class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-md shadow-[#52796F]/20 transition-all">
            <i class="fa-solid fa-plus"></i>
            <span>List New Property</span>
        </a>
        <a href="{{ route('manager.payment-methods.create') }}" class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition-all">
            <i class="fa-solid fa-qrcode text-[#84A98C]"></i>
            <span>Add QR Method</span>
        </a>
        <a href="{{ route('manager.bookings.index') }}" class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition-all">
            <i class="fa-solid fa-calendar text-[#84A98C]"></i>
            <span>All Reservations</span>
        </a>
    </div>

    <!-- ============================================================== -->
    <!-- MONTHLY EARNINGS BREAKDOWN (Cards per Month, switchable Year)  -->
    <!-- ============================================================== -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-5 sm:p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-calendar-dollar text-[#84A98C]"></i>
                    <h3 class="text-base sm:text-lg font-bold text-white tracking-tight">Monthly Earnings</h3>
                </div>
                <p class="text-xs text-slate-400 mt-1">Total paid earnings per month across all your units.</p>
            </div>

            <!-- Year Selector -->
            <form method="GET" action="{{ route('manager.dashboard') }}" class="flex items-center gap-2 self-start sm:self-auto">
                <label for="year" class="text-xs font-semibold text-slate-400">Year</label>
                <select id="year" name="year" onchange="this.form.submit()" class="px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-950 text-xs text-white font-semibold focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                    @foreach($availableYears as $yearOption)
                        <option value="{{ $yearOption }}" {{ (int) $yearOption === $selectedYear ? 'selected' : '' }}>{{ $yearOption }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800 text-xs text-slate-200">Go</button></noscript>
            </form>
        </div>

        <!-- Year Total -->
        <div class="mb-4 flex items-center gap-3 p-4 rounded-xl bg-emerald-950/30 border border-emerald-800/60">
            <div class="w-10 h-10 rounded-xl bg-emerald-900/50 text-emerald-400 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-peso-sign"></i>
            </div>
            <div>
                <div class="text-[11px] font-semibold text-emerald-300/80 uppercase tracking-wider">Total Earnings in {{ $selectedYear }}</div>
                <div class="text-xl sm:text-2xl font-extrabold text-emerald-400">₱{{ number_format($yearlyEarningsTotal, 0) }}</div>
            </div>
        </div>

        <!-- 12 Month Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
            @foreach($monthlyEarnings as $month => $amount)
                @php
                    $hasEarnings = $amount > 0;
                    $isCurrentMonth = ((int) now()->year === $selectedYear && (int) now()->month === $month);
                @endphp
                <div class="rounded-xl p-4 border transition-all {{ $hasEarnings ? 'bg-slate-900/60 border-slate-700 hover:border-emerald-700/60' : 'bg-slate-900/30 border-slate-800/70' }} {{ $isCurrentMonth ? 'ring-1 ring-[#52796F]/60' : '' }}">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-[11px] font-bold uppercase tracking-wider {{ $isCurrentMonth ? 'text-[#84A98C]' : 'text-slate-400' }}">{{ \Carbon\Carbon::create()->month($month)->format('M') }}</span>
                        @if($isCurrentMonth)
                            <span class="text-[9px] font-bold uppercase text-[#84A98C] bg-[#52796F]/15 px-1.5 py-0.5 rounded-md">Now</span>
                        @endif
                    </div>
                    <div class="text-lg sm:text-xl font-extrabold {{ $hasEarnings ? 'text-emerald-400' : 'text-slate-600' }}">
                        ₱{{ number_format($amount, 0) }}
                    </div>
                    <div class="text-[10px] text-slate-500 mt-1">
                        {{ $monthlyBookingCounts[$month] }} {{ \Illuminate\Support\Str::plural('booking', $monthlyBookingCounts[$month]) }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- GRAPH 1: INTERACTIVE TIME-SERIES TRENDS (Weeks / Months / Years)-->
    <!-- ============================================================== -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-5 sm:p-6 shadow-sm">
        
        <!-- Graph Header & Period Switcher Tabs -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#52796F] animate-pulse"></span>
                    <h3 class="text-base sm:text-lg font-bold text-white tracking-tight">Booking Volume & Revenue Trends</h3>
                </div>
                <p class="text-xs text-slate-400 mt-1">Track your reservation growth and total gross earnings over time.</p>
            </div>

            <!-- Time Period Tabs: Weeks | Months | Years -->
            <div class="flex items-center gap-1.5 p-1 bg-slate-950/80 rounded-xl border border-slate-800 self-start sm:self-auto">
                <button type="button" onclick="switchPeriod('weeks')" id="btnPeriodWeeks" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition-all">
                    Weeks
                </button>
                <button type="button" onclick="switchPeriod('months')" id="btnPeriodMonths" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-[#52796F] text-white shadow-xs transition-all">
                    Months
                </button>
                <button type="button" onclick="switchPeriod('years')" id="btnPeriodYears" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition-all">
                    Years
                </button>
            </div>
        </div>

        <!-- Chart Legend & Quick Stats Indicators -->
        <div class="flex flex-wrap items-center gap-4 sm:gap-6 mb-4 text-xs">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-[#52796F]"></span>
                <span class="text-slate-300 font-medium">Reservations Count</span>
                <span id="statBookingsSum" class="font-bold text-white ml-1 font-mono">0</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-[#84A98C]"></span>
                <span class="text-slate-300 font-medium">Gross Revenue (₱)</span>
                <span id="statRevenueSum" class="font-bold text-emerald-400 ml-1 font-mono">₱0</span>
            </div>
        </div>

        <!-- Main Canvas -->
        <div class="relative h-64 sm:h-80 w-full">
            <canvas id="trendChart"></canvas>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MULTI-GRAPH ROW: Property Performance, Status & Payment Method  -->
    <!-- ============================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- GRAPH 2: Property Performance (Horizontal Bars) -->
        <div class="lg:col-span-2 bg-slate-900/60 rounded-2xl border border-slate-800 p-5 sm:p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white flex items-center gap-2">
                        <i class="fa-solid fa-ranking-star text-[#84A98C]"></i>
                        Bookings by Property
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">Performance comparison across all your rental listings</p>
                </div>
            </div>
            <div class="relative h-64 sm:h-72 w-full flex-1">
                <canvas id="propertyChart"></canvas>
            </div>
        </div>

        <!-- GRAPH 3: Reservation Status Distribution (Doughnut) -->
        <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-5 sm:p-6 shadow-sm flex flex-col">
            <div class="mb-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-[#84A98C]"></i>
                    Status Breakdown
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Pipeline status of all reservation requests</p>
            </div>
            <div class="relative h-56 sm:h-64 w-full flex-1 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 grid grid-cols-2 gap-2 text-[11px]">
                <div class="flex items-center gap-1.5 text-slate-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="truncate">Confirmed: <strong class="text-white">{{ $statusData['counts'][0] }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-300">
                    <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                    <span class="truncate">Pending: <strong class="text-white">{{ $statusData['counts'][1] }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-300">
                    <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                    <span class="truncate">Approved: <strong class="text-white">{{ $statusData['counts'][2] }}</strong></span>
                </div>
                <div class="flex items-center gap-1.5 text-slate-300">
                    <span class="w-2 h-2 rounded-full bg-purple-500 shrink-0"></span>
                    <span class="truncate">Review: <strong class="text-white">{{ $statusData['counts'][3] }}</strong></span>
                </div>
            </div>
        </div>

    </div>

    <!-- ============================================================== -->
    <!-- GRAPH 4: REVENUE BY PAYMENT METHOD & RECENT BOOKINGS ROW       -->
    <!-- ============================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- GRAPH 4: Payment Channel Breakdown -->
        <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-5 sm:p-6 shadow-sm flex flex-col">
            <div class="mb-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white flex items-center gap-2">
                    <i class="fa-solid fa-qrcode text-[#84A98C]"></i>
                    Revenue by Payment Method
                </h3>
                <p class="text-xs text-slate-400 mt-0.5">Share of paid revenue by payment method</p>
            </div>
            <div class="relative h-56 sm:h-64 w-full flex-1 flex items-center justify-center">
                <canvas id="paymentMethodChart"></canvas>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 space-y-1.5 text-xs">
                @foreach($paymentMethodData['labels'] as $idx => $label)
                    <div class="flex items-center justify-between text-slate-300">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $paymentMethodData['colors'][$idx] ?? '#52796F' }};"></span>
                            <span>{{ $label }}</span>
                        </div>
                        <span class="font-bold text-white font-mono">₱{{ number_format($paymentMethodData['amounts'][$idx] ?? 0, 0) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Reservations Table Feed -->
        <div class="lg:col-span-2 bg-slate-900/60 rounded-2xl border border-slate-800 p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white flex items-center gap-2">
                    <i class="fa-solid fa-calendar-check text-[#84A98C]"></i>
                    Recent Reservation Requests
                </h3>
                <a href="{{ route('manager.bookings.index') }}" class="text-xs text-[#84A98C] hover:underline font-semibold">View all &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @forelse($recentBookings as $booking)
                    <div class="py-3 sm:py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-800/20 px-2 rounded-xl transition-colors">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-bold text-white">{{ $booking->booking_reference }}</span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold
                                    {{ $booking->booking_status === 'confirmed' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' :
                                       ($booking->booking_status === 'pending_review' ? 'bg-amber-950 text-amber-400 border border-amber-800' :
                                       'bg-slate-800 text-slate-300') }}">
                                    {{ ucfirst(str_replace('_', ' ', $booking->booking_status)) }}
                                </span>
                            </div>
                            <div class="text-xs text-slate-400 mt-1">
                                <strong>{{ $booking->renter_name }}</strong> &bull; {{ $booking->unit->unit_name }} &bull; {{ $booking->night_count }} nights
                            </div>
                        </div>
                        <div class="flex items-center justify-between sm:justify-end gap-3">
                            <span class="font-bold text-white text-sm font-mono">₱{{ number_format($booking->total_amount, 2) }}</span>
                            <a href="{{ route('manager.bookings.show', $booking) }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-200 transition-colors">
                                View
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-500">
                        No bookings recorded yet.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Payment Verification Feed -->
    @if($pendingVerifications->count() > 0)
        <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-white flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-[#84A98C]"></i>
                    Pending QR Payments Awaiting Verification
                </h3>
                <a href="{{ route('manager.payments.index') }}" class="text-xs text-[#84A98C] hover:underline font-semibold">View all &rarr;</a>
            </div>

            <div class="divide-y divide-slate-800/80">
                @foreach($pendingVerifications as $payment)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-blue-950 text-blue-400 flex items-center justify-center font-bold shrink-0">
                                <i class="fa-solid fa-qrcode"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-white text-sm font-mono">₱{{ number_format($payment->amount, 2) }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-800 text-slate-300 text-xs font-mono">{{ $payment->payment_method }}</span>
                                    <span class="text-xs text-slate-500 font-mono">Ref: {{ $payment->payment_reference }}</span>
                                </div>
                                <div class="text-xs text-slate-400 mt-1">
                                    Booking: <strong class="text-slate-300">{{ $payment->booking->booking_reference }}</strong> ({{ $payment->booking->renter_name }}) &bull; Property: {{ $payment->booking->unit->unit_name }}
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if($payment->receipt_path)
                                <a href="{{ asset('storage/' . $payment->receipt_path) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs text-slate-300 flex items-center gap-1.5 transition-colors">
                                    <i class="fa-solid fa-receipt"></i> View Receipt
                                </a>
                            @endif
                            <a href="{{ route('manager.payments.index') }}" class="px-4 py-1.5 rounded-lg bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold transition-all">
                                Review & Verify
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection

@push('scripts')
<!-- Chart.js via CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    // Data passed from Laravel controller
    const datasets = {
        weeks:  @json($weeksData),
        months: @json($monthsData),
        years:  @json($yearsData)
    };

    const propertyData = @json($propertyData);
    const statusData = @json($statusData);
    const paymentMethodData = @json($paymentMethodData);

    let currentPeriod = 'months';
    let trendChartInstance = null;

    // Chart.js global dark theme defaults
    Chart.defaults.color = '#94A3B8';
    Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";

    // Format currency helper
    const formatCurrency = (val) => '₱' + Number(val).toLocaleString('en-US');

    // Initialize Main Trends Chart
    function initTrendChart(period) {
        const ctx = document.getElementById('trendChart').getContext('2d');
        const data = datasets[period];

        // Update indicator stats
        const totalBookings = data.bookings.reduce((a, b) => a + b, 0);
        const totalRev = data.revenue.reduce((a, b) => a + b, 0);
        document.getElementById('statBookingsSum').innerText = totalBookings;
        document.getElementById('statRevenueSum').innerText = formatCurrency(totalRev);

        // Gradient for revenue area
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(82, 121, 111, 0.45)');
        gradient.addColorStop(1, 'rgba(82, 121, 111, 0.0)');

        if (trendChartInstance) {
            trendChartInstance.destroy();
        }

        trendChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        type: 'line',
                        label: 'Gross Revenue (₱)',
                        data: data.revenue,
                        borderColor: '#84A98C',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#84A98C',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 1.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        yAxisID: 'yRevenue'
                    },
                    {
                        type: 'bar',
                        label: 'Reservations Count',
                        data: data.bookings,
                        backgroundColor: 'rgba(82, 121, 111, 0.75)',
                        hoverBackgroundColor: '#52796F',
                        borderRadius: 6,
                        barThickness: data.labels.length > 8 ? 16 : 28,
                        yAxisID: 'yBookings'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        titleColor: '#F8FAFC',
                        bodyColor: '#CBD5E1',
                        borderColor: '#334155',
                        borderWidth: 1,
                        padding: 12,
                        boxPadding: 6,
                        callbacks: {
                            label: function(context) {
                                if (context.dataset.yAxisID === 'yRevenue') {
                                    return ' Gross Revenue: ' + formatCurrency(context.raw);
                                }
                                return ' Reservations: ' + context.raw + ' booking' + (context.raw === 1 ? '' : 's');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(51, 65, 85, 0.3)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 11 }
                        }
                    },
                    yBookings: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: { size: 11 }
                        },
                        grid: {
                            color: 'rgba(51, 65, 85, 0.3)',
                            drawBorder: false
                        },
                        title: {
                            display: true,
                            text: 'Reservations',
                            font: { size: 11, weight: 'bold' },
                            color: '#94A3B8'
                        }
                    },
                    yRevenue: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        grid: {
                            drawOnChartArea: false
                        },
                        ticks: {
                            callback: (val) => '₱' + Number(val).toLocaleString(),
                            font: { size: 10 }
                        },
                        title: {
                            display: true,
                            text: 'Gross Revenue (₱)',
                            font: { size: 11, weight: 'bold' },
                            color: '#84A98C'
                        }
                    }
                }
            }
        });
    }

    // Switch period between weeks, months, years
    function switchPeriod(period) {
        currentPeriod = period;
        
        ['weeks', 'months', 'years'].forEach(p => {
            const btn = document.getElementById('btnPeriod' + p.charAt(0).toUpperCase() + p.slice(1));
            if (p === period) {
                btn.className = 'px-3 py-1.5 rounded-lg text-xs font-bold bg-[#52796F] text-white shadow-xs transition-all';
            } else {
                btn.className = 'px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition-all';
            }
        });

        initTrendChart(period);
    }

    // Initialize Property Comparison Chart (Horizontal Bar)
    function initPropertyChart() {
        const ctx = document.getElementById('propertyChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: propertyData.labels,
                datasets: [
                    {
                        label: 'Bookings',
                        data: propertyData.bookings,
                        backgroundColor: '#52796F',
                        borderRadius: 6,
                        barThickness: 16
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        borderColor: '#334155',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            afterLabel: function(context) {
                                const rev = propertyData.revenue[context.dataIndex];
                                return 'Total Earnings: ' + formatCurrency(rev);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { precision: 0, font: { size: 11 } },
                        grid: { color: 'rgba(51, 65, 85, 0.3)' }
                    },
                    y: {
                        ticks: { font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // Initialize Status Breakdown Chart (Doughnut)
    function initStatusChart() {
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: statusData.labels,
                datasets: [
                    {
                        data: statusData.counts,
                        backgroundColor: statusData.colors,
                        borderWidth: 3,
                        borderColor: '#0f172a',
                        hoverOffset: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        borderColor: '#334155',
                        borderWidth: 1,
                        padding: 10
                    }
                }
            }
        });
    }

    // Initialize Payment Method Chart (Doughnut)
    function initPaymentMethodChart() {
        const ctx = document.getElementById('paymentMethodChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: paymentMethodData.labels,
                datasets: [
                    {
                        data: paymentMethodData.amounts,
                        backgroundColor: paymentMethodData.colors,
                        borderWidth: 3,
                        borderColor: '#0f172a',
                        hoverOffset: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0F172A',
                        borderColor: '#334155',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + formatCurrency(context.raw);
                            }
                        }
                    }
                }
            }
        });
    }

    // Mount all charts when DOM is ready
    document.addEventListener('DOMContentLoaded', () => {
        initTrendChart(currentPeriod);
        initPropertyChart();
        initStatusChart();
        initPaymentMethodChart();
    });
</script>
@endpush

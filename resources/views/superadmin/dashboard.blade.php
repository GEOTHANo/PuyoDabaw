@extends('layouts.portal')

@section('title', 'Superadmin Dashboard | Puyo Dabaw')
@section('header_title', 'Platform Superadmin Overview')

@section('content')
<div class="space-y-8">

    <!-- Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">

        <!-- Total Managers -->
        <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-[#84A98C]/40 hover:bg-slate-900/90 hover:shadow-xl hover:shadow-black/30 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Host Managers</span>
                <i class="fa-solid fa-user-tie text-[#84A98C] transition-transform duration-300 ease-out group-hover:scale-110"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ $totalManagers }}</div>
            <div class="text-xs text-slate-400 mt-2">
                @if($pendingVerifications > 0)
                    <span class="text-amber-400 font-semibold">{{ $pendingVerifications }} verification(s) pending</span>
                @else
                    <span class="text-emerald-400 font-semibold">All managers verified</span>
                @endif
            </div>
        </div>

        <!-- Total Properties -->
        <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-emerald-500/40 hover:bg-slate-900/90 hover:shadow-xl hover:shadow-black/30 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Rental Properties</span>
                <i class="fa-solid fa-hotel text-emerald-400 transition-transform duration-300 ease-out group-hover:scale-110"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ $totalUnits }}</div>
            <div class="text-xs text-slate-400 mt-2">
                <span class="text-emerald-400 font-semibold">{{ $activeUnits }} active</span> on catalog
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-emerald-500/40 hover:bg-slate-900/90 hover:shadow-xl hover:shadow-black/30 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Platform Volume</span>
                <i class="fa-solid fa-peso-sign text-emerald-400 transition-transform duration-300 ease-out group-hover:scale-110"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400">₱{{ number_format($totalRevenue, 0) }}</div>
            <div class="text-xs text-slate-400 mt-2">
                Verified paid bookings
            </div>
        </div>

    </div>

    <!-- Managers Awaiting Verification Card -->
    @if($pendingManagers->count() > 0)
        <div class="bg-amber-950/30 rounded-2xl border border-amber-800/80 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-900/60 text-amber-400 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-shield-halved text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-amber-300">New Host Credential Submissions ({{ $pendingManagers->count() }})</h3>
                        <p class="text-xs text-amber-400/80">Review private identity/business documents and approve or reject verification.</p>
                    </div>
                </div>
                <a href="{{ route('superadmin.managers.index', ['verification' => 'pending']) }}" class="text-xs text-amber-400 hover:underline">
                    View all pending &rarr;
                </a>
            </div>

            <div class="divide-y divide-amber-900/50">
                @foreach($pendingManagers as $m)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-white text-sm">{{ $m->name }}</span>
                            <span class="text-slate-400 ml-2">({{ $m->email }})</span>
                            <div class="text-[11px] text-amber-400 mt-0.5">
                                Brand: {{ $m->managerProfile?->business_name ?: 'Individual' }} &bull; Submitted {{ $m->created_at->diffForHumans() }}
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('superadmin.managers.show', $m) }}" class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs transition-all duration-300 ease-out hover:-translate-y-0.5 hover:shadow-md">
                                Review Credentials
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Platform Insights: Manager Growth & Earnings -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
        <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-slate-700 hover:bg-slate-900/80 hover:shadow-xl hover:shadow-black/30 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Total Host Managers</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Registrations over the last 12 months</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-[#84A98C]/15 text-[#84A98C] flex items-center justify-center transition-transform duration-300 ease-out group-hover:scale-110">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
            </div>
            <div class="h-56"><canvas id="managerGrowthChart"></canvas></div>
        </div>

        <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-slate-700 hover:bg-slate-900/80 hover:shadow-xl hover:shadow-black/30 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Platform Earnings</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Paid bookings by arrival month, last 12 months</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-emerald-400/15 text-emerald-400 flex items-center justify-center transition-transform duration-300 ease-out group-hover:scale-110">
                    <i class="fa-solid fa-peso-sign"></i>
                </div>
            </div>
            <div class="h-56"><canvas id="platformEarningsChart"></canvas></div>
        </div>
    </div>

    <!-- Bookings Volume Trend & Reservation Status Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <div class="lg:col-span-2 group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-slate-700 hover:bg-slate-900/80 hover:shadow-xl hover:shadow-black/30 shadow-sm flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Bookings Volume Trend</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Total requests vs confirmed &amp; completed stays, last 12 months</p>
                </div>
                <div class="flex items-center gap-4 text-[11px]">
                    <span class="inline-flex items-center gap-1.5 text-slate-300">
                        <span class="w-2.5 h-2.5 rounded-xs bg-[#52796F]"></span>
                        Total ({{ $bookingsTrendData['total']->sum() }})
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-slate-300">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                        Confirmed ({{ $bookingsTrendData['confirmed']->sum() }})
                    </span>
                </div>
            </div>
            <div class="h-64 flex-1"><canvas id="bookingsTrendChart"></canvas></div>
        </div>

        <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-slate-700 hover:bg-slate-900/80 hover:shadow-xl hover:shadow-black/30 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Reservation Status</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Platform-wide booking pipeline</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-[#84A98C]/15 text-[#84A98C] flex items-center justify-center transition-transform duration-300 ease-out group-hover:scale-110">
                    <i class="fa-solid fa-chart-pie"></i>
                </div>
            </div>
            <div class="h-48 flex items-center justify-center"><canvas id="bookingStatusChart"></canvas></div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 grid grid-cols-2 gap-x-3 gap-y-1.5 text-[11px]">
                @foreach($bookingStatusData['labels'] as $idx => $statusLabel)
                    <div class="flex items-center justify-between text-slate-300 min-w-0">
                        <span class="flex items-center gap-1.5 truncate">
                            <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $bookingStatusData['colors'][$idx] }};"></span>
                            <span class="truncate">{{ $statusLabel }}</span>
                        </span>
                        <strong class="text-white font-mono ml-1.5">{{ $bookingStatusData['counts'][$idx] }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Property Category Breakdown & Payment Channels -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <div class="lg:col-span-2 group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-slate-700 hover:bg-slate-900/80 hover:shadow-xl hover:shadow-black/30 shadow-sm flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Properties &amp; Bookings by Type</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Supply vs booking demand across property categories</p>
                </div>
                <div class="flex items-center gap-4 text-[11px]">
                    <span class="inline-flex items-center gap-1.5 text-slate-300">
                        <span class="w-2.5 h-2.5 rounded-xs bg-[#84A98C]"></span>
                        Properties
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-slate-300">
                        <span class="w-2.5 h-2.5 rounded-xs bg-[#52796F]"></span>
                        Bookings
                    </span>
                </div>
            </div>
            @if(count($propertyTypeData['labels']) > 0)
                <div class="h-64 flex-1"><canvas id="propertyTypeChart"></canvas></div>
            @else
                <div class="h-64 flex items-center justify-center text-xs text-slate-500">
                    No property categories configured yet.
                </div>
            @endif
        </div>

        <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-slate-700 hover:bg-slate-900/80 hover:shadow-xl hover:shadow-black/30 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Payment Channels</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Verified revenue share by method</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-sky-400/15 text-sky-400 flex items-center justify-center transition-transform duration-300 ease-out group-hover:scale-110">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
            </div>
            <div class="h-48 flex items-center justify-center"><canvas id="paymentChannelChart"></canvas></div>
            <div class="mt-4 pt-3 border-t border-slate-800/80 space-y-1.5 text-xs">
                @foreach($paymentMethodData['labels'] as $idx => $channelLabel)
                    <div class="flex items-center justify-between text-slate-300">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $paymentMethodData['colors'][$idx % count($paymentMethodData['colors'])] }};"></span>
                            <span class="truncate">{{ $channelLabel }}</span>
                        </div>
                        <span class="font-bold text-white font-mono ml-2">₱{{ number_format($paymentMethodData['amounts'][$idx] ?? 0, 0) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Top Host Managers & Security Audit Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
        <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-slate-700 hover:bg-slate-900/80 hover:shadow-xl hover:shadow-black/30 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Top Host Managers</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Highest verified paid booking revenue</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-emerald-400/15 text-emerald-400 flex items-center justify-center transition-transform duration-300 ease-out group-hover:scale-110">
                    <i class="fa-solid fa-ranking-star"></i>
                </div>
            </div>
            @if(count($topManagersData['labels']) > 0)
                <div class="h-60 flex-1"><canvas id="topManagersChart"></canvas></div>
            @else
                <div class="h-60 flex items-center justify-center text-xs text-slate-500">
                    No paid manager bookings recorded yet.
                </div>
            @endif
        </div>

        <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl p-5 sm:p-6 border border-slate-800 hover:border-slate-700 hover:bg-slate-900/80 hover:shadow-xl hover:shadow-black/30 shadow-sm flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-white">Security &amp; Audit Activity</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Manager logins, alerts, and unit updates (last 14 days)</p>
                </div>
                <a href="{{ route('superadmin.logs.security') }}" class="text-xs text-[#84A98C] hover:text-white hover:translate-x-0.5 transition-all duration-300 ease-out font-semibold shrink-0">View logs &rarr;</a>
            </div>
            <div class="h-60 flex-1"><canvas id="securityActivityChart"></canvas></div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') {
        return;
    }

    Chart.defaults.color = '#94A3B8';
    Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";

    const tooltipStyle = {
        backgroundColor: '#0F172A',
        titleColor: '#F8FAFC',
        bodyColor: '#CBD5E1',
        borderColor: '#334155',
        borderWidth: 1,
        padding: 10,
    };

    const formatPeso = (value) => '₱' + Number(value).toLocaleString();

    new Chart(document.getElementById('managerGrowthChart'), {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Host managers',
                data: @json($managerGrowthData),
                borderColor: '#84A98C',
                backgroundColor: 'rgba(132, 169, 140, 0.15)',
                fill: true,
                tension: 0.35,
                pointRadius: 3,
                pointHoverRadius: 5,
                pointBackgroundColor: '#84A98C',
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: tooltipStyle },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(148, 163, 184, 0.08)' } },
                x: { grid: { display: false } },
            },
        },
    });

    new Chart(document.getElementById('platformEarningsChart'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Earnings',
                data: @json($platformEarningsData),
                backgroundColor: 'rgba(82, 121, 111, 0.85)',
                hoverBackgroundColor: '#84A98C',
                borderRadius: 6,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    ...tooltipStyle,
                    callbacks: {
                        label: (ctx) => ' Earnings: ' + formatPeso(ctx.raw),
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: (value) => formatPeso(value) },
                    grid: { color: 'rgba(148, 163, 184, 0.08)' },
                },
                x: { grid: { display: false } },
            },
        },
    });

    const bookingsTrend = @json($bookingsTrendData);
    new Chart(document.getElementById('bookingsTrendChart'), {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    type: 'line',
                    label: 'Confirmed & Completed',
                    data: bookingsTrend.confirmed,
                    borderColor: '#34D399',
                    backgroundColor: 'rgba(52, 211, 153, 0.12)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#34D399',
                },
                {
                    type: 'bar',
                    label: 'Total Requests',
                    data: bookingsTrend.total,
                    backgroundColor: 'rgba(82, 121, 111, 0.78)',
                    hoverBackgroundColor: '#84A98C',
                    borderRadius: 6,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { display: false }, tooltip: tooltipStyle },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(148, 163, 184, 0.08)' } },
                x: { grid: { display: false } },
            },
        },
    });

    const statusData = @json($bookingStatusData);
    new Chart(document.getElementById('bookingStatusChart'), {
        type: 'doughnut',
        data: {
            labels: statusData.labels,
            datasets: [{
                data: statusData.counts,
                backgroundColor: statusData.colors,
                borderWidth: 3,
                borderColor: '#0F172A',
                hoverOffset: 6,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: { legend: { display: false }, tooltip: tooltipStyle },
        },
    });

    const propertyTypeEl = document.getElementById('propertyTypeChart');
    if (propertyTypeEl) {
        const propertyTypeData = @json($propertyTypeData);
        new Chart(propertyTypeEl, {
            type: 'bar',
            data: {
                labels: propertyTypeData.labels,
                datasets: [
                    {
                        label: 'Properties',
                        data: propertyTypeData.units,
                        backgroundColor: 'rgba(132, 169, 140, 0.85)',
                        borderRadius: 6,
                    },
                    {
                        label: 'Bookings',
                        data: propertyTypeData.bookings,
                        backgroundColor: 'rgba(82, 121, 111, 0.9)',
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { display: false }, tooltip: tooltipStyle },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(148, 163, 184, 0.08)' } },
                    x: { grid: { display: false } },
                },
            },
        });
    }

    const paymentMethodData = @json($paymentMethodData);
    new Chart(document.getElementById('paymentChannelChart'), {
        type: 'doughnut',
        data: {
            labels: paymentMethodData.labels,
            datasets: [{
                data: paymentMethodData.amounts,
                backgroundColor: paymentMethodData.colors,
                borderWidth: 3,
                borderColor: '#0F172A',
                hoverOffset: 6,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    ...tooltipStyle,
                    callbacks: {
                        label: (ctx) => ' ' + ctx.label + ': ' + formatPeso(ctx.raw),
                    },
                },
            },
        },
    });

    const topManagersEl = document.getElementById('topManagersChart');
    if (topManagersEl) {
        const topManagersData = @json($topManagersData);
        new Chart(topManagersEl, {
            type: 'bar',
            data: {
                labels: topManagersData.labels,
                datasets: [{
                    label: 'Paid Revenue',
                    data: topManagersData.revenue,
                    backgroundColor: 'rgba(82, 121, 111, 0.85)',
                    hoverBackgroundColor: '#84A98C',
                    borderRadius: 6,
                    barThickness: 18,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        ...tooltipStyle,
                        callbacks: {
                            label: (ctx) => ' Revenue: ' + formatPeso(ctx.raw),
                            afterLabel: (ctx) => {
                                const count = topManagersData.bookings[ctx.dataIndex] ?? 0;
                                return ' Paid Bookings: ' + count;
                            },
                        },
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { callback: (value) => formatPeso(value) },
                        grid: { color: 'rgba(148, 163, 184, 0.08)' },
                    },
                    y: { grid: { display: false } },
                },
            },
        });
    }

    const securityData = @json($securityActivityData);
    new Chart(document.getElementById('securityActivityChart'), {
        type: 'bar',
        data: {
            labels: securityData.labels,
            datasets: [
                {
                    label: 'Successful Logins',
                    data: securityData.logins,
                    backgroundColor: '#10B981',
                    borderRadius: 4,
                },
                {
                    label: 'Unit & Account Changes',
                    data: securityData.changes,
                    backgroundColor: '#38BDF8',
                    borderRadius: 4,
                },
                {
                    label: 'Failed / Blocked Alerts',
                    data: securityData.alerts,
                    backgroundColor: '#F43F5E',
                    borderRadius: 4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: { boxWidth: 10, boxHeight: 10, padding: 14, font: { size: 11 } },
                },
                tooltip: tooltipStyle,
            },
            scales: {
                x: { stacked: true, grid: { display: false } },
                y: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(148, 163, 184, 0.08)' } },
            },
        },
    });
});
</script>
@endpush
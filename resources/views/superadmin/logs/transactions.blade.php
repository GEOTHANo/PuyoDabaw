@extends('layouts.portal')

@section('title', 'Transaction Log | Superadmin')
@section('header_title', 'Renter &amp; Manager Transaction Ledger')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Transaction Log</h1>
            <p class="text-xs text-slate-400 mt-0.5">Every renter payment recorded against a manager's property. Sorted per manager &mdash; default view shows all managers.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('superadmin.logs.transactions') }}"
               class="px-3 py-1.5 rounded-full {{ request()->hasAny(['manager', 'status', 'date_from', 'date_to', 'search']) ? 'bg-slate-900 text-slate-400 border border-slate-800' : 'bg-[#52796F] text-white font-bold' }}">
                All managers
            </a>
        </div>
    </div>

    <!-- Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
        <div class="bg-slate-900/60 rounded-2xl p-5 border border-slate-800 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Transactions</span>
                <i class="fa-solid fa-receipt text-[#84A98C]"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ number_format($summary['total_count']) }}</div>
            <div class="text-xs text-slate-400 mt-2">Rows matching the filters</div>
        </div>

        <div class="bg-slate-900/60 rounded-2xl p-5 border border-slate-800 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Total Amount</span>
                <i class="fa-solid fa-peso-sign text-indigo-400"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-indigo-400">₱{{ number_format($summary['total_amount'], 2) }}</div>
            <div class="text-xs text-slate-400 mt-2">Across all statuses</div>
        </div>

        <div class="bg-slate-900/60 rounded-2xl p-5 border border-slate-800 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Verified Paid</span>
                <i class="fa-solid fa-circle-check text-emerald-400"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400">₱{{ number_format($summary['paid_amount'], 2) }}</div>
            <div class="text-xs text-slate-400 mt-2">Confirmed by managers</div>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('superadmin.logs.transactions') }}" class="bg-slate-900/60 rounded-2xl border border-slate-800 p-4 sm:p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div>
                <label for="manager" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Manager</label>
                <select id="manager" name="manager" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#52796F]">
                    <option value="">All managers</option>
                    @foreach($managers as $manager)
                        <option value="{{ $manager->id }}" @selected((string) request('manager') === (string) $manager->id)>{{ $manager->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Status</label>
                <select id="status" name="status" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#52796F]">
                    <option value="">All statuses</option>
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date_from" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">From Date</label>
                <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}"
                       class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#52796F]">
            </div>

            <div>
                <label for="date_to" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">To Date</label>
                <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}"
                       class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#52796F]">
            </div>

            <div>
                <label for="search" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Renter, reference..."
                       class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#52796F]">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-md transition-all">
                    <i class="fa-solid fa-filter"></i>
                    <span>Apply</span>
                </button>
                <a href="{{ route('superadmin.logs.transactions') }}" class="inline-flex items-center justify-center px-3 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-all" title="Reset filters">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </div>
    </form>

    <!-- Ledger Table -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden">
        @if($payments->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 uppercase tracking-wider text-[10px] text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-6">Date</th>
                            <th class="py-3 px-6">Reference</th>
                            <th class="py-3 px-6">Renter</th>
                            <th class="py-3 px-6">Manager</th>
                            <th class="py-3 px-6">Property</th>
                            <th class="py-3 px-6">Method</th>
                            <th class="py-3 px-6 text-right">Amount</th>
                            <th class="py-3 px-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($payments as $payment)
                            @php
                                $statusClass = match($payment->payment_status) {
                                    'paid' => 'bg-emerald-950 text-emerald-400 border-emerald-800',
                                    'submitted' => 'bg-amber-950 text-amber-400 border-amber-800',
                                    'pending' => 'bg-sky-950 text-sky-400 border-sky-800',
                                    'rejected' => 'bg-rose-950 text-rose-400 border-rose-800',
                                    'failed' => 'bg-rose-950 text-rose-400 border-rose-800',
                                    'refunded' => 'bg-indigo-950 text-indigo-300 border-indigo-800',
                                    default => 'bg-slate-800 text-slate-300 border-slate-700',
                                };
                            @endphp
                            <tr class="hover:bg-slate-800/30 transition-colors align-top">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-semibold text-white">{{ $payment->created_at->format('M d, Y') }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $payment->created_at->format('g:i A') }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-mono text-[11px] text-slate-200">{{ $payment->payment_reference }}</div>
                                    @if($payment->booking)
                                        <div class="text-[10px] text-slate-500 font-mono">{{ $payment->booking->booking_reference }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-white text-sm">{{ $payment->booking?->renter_name ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $payment->booking?->renter_email ?? '' }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-slate-200">{{ $payment->booking?->unit?->manager?->name ?? '—' }}</div>
                                </td>
                                <td class="py-4 px-6 text-slate-300">
                                    {{ $payment->booking?->unit?->unit_name ?? '—' }}
                                </td>
                                <td class="py-4 px-6 text-slate-300">
                                    {{ $payment->payment_method ?: '—' }}
                                </td>
                                <td class="py-4 px-6 text-right font-bold text-white whitespace-nowrap">
                                    ₱{{ number_format((float) $payment->amount, 2) }}
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $statusClass }}">
                                        {{ $payment->payment_status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-800">
                {{ $payments->links() }}
            </div>
        @else
            <div class="p-16 text-center">
                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-slate-800 text-slate-500 flex items-center justify-center">
                    <i class="fa-solid fa-receipt text-xl"></i>
                </div>
                <p class="text-slate-400 text-sm font-semibold">No transactions found</p>
                <p class="text-slate-500 text-xs mt-1">Try selecting a different manager or clearing the filters.</p>
            </div>
        @endif
    </div>

</div>
@endsection

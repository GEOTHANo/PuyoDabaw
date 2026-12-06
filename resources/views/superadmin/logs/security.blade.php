@extends('layouts.portal')

@section('title', 'Security Logs | Superadmin')
@section('header_title', 'Manager Security Audit Log')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Security &amp; Activity Log</h1>
            <p class="text-xs text-slate-400 mt-0.5">Monitor host manager sign-in attempts and property listing changes. Filter by manager, event, or specific days.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs">
            <a href="{{ route('superadmin.logs.security', ['date_from' => now()->toDateString(), 'date_to' => now()->toDateString()]) }}"
               class="px-3 py-1.5 rounded-full {{ request('date_from') === now()->toDateString() && request('date_to') === now()->toDateString() ? 'bg-[#52796F] text-white font-bold' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">
                Today
            </a>
            <a href="{{ route('superadmin.logs.security', ['date_from' => now()->subDays(6)->toDateString(), 'date_to' => now()->toDateString()]) }}"
               class="px-3 py-1.5 rounded-full {{ request('date_from') === now()->subDays(6)->toDateString() ? 'bg-[#52796F] text-white font-bold' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">
                Last 7 days
            </a>
            <a href="{{ route('superadmin.logs.security') }}"
               class="px-3 py-1.5 rounded-full {{ request()->hasAny(['event', 'manager', 'date_from', 'date_to']) ? 'bg-slate-900 text-slate-400 border border-slate-800' : 'bg-[#52796F] text-white font-bold' }}">
                All time
            </a>
        </div>
    </div>

    <!-- Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
        <div class="bg-slate-900/60 rounded-2xl p-5 border border-slate-800 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Total Events</span>
                <i class="fa-solid fa-list-check text-[#84A98C]"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white">{{ number_format($summary['total']) }}</div>
            <div class="text-xs text-slate-400 mt-2">In the selected range</div>
        </div>

        <div class="bg-slate-900/60 rounded-2xl p-5 border border-slate-800 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Failed / Blocked Logins</span>
                <i class="fa-solid fa-user-lock text-rose-400"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-rose-400">{{ number_format($summary['failed_logins']) }}</div>
            <div class="text-xs text-slate-400 mt-2">Unsuccessful sign-in attempts</div>
        </div>

        <div class="bg-slate-900/60 rounded-2xl p-5 border border-slate-800 shadow-sm">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider mb-2">
                <span>Unit Changes</span>
                <i class="fa-solid fa-house-circle-check text-amber-400"></i>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-amber-400">{{ number_format($summary['unit_changes']) }}</div>
            <div class="text-xs text-slate-400 mt-2">Created, status changes &amp; deletions</div>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('superadmin.logs.security') }}" class="bg-slate-900/60 rounded-2xl border border-slate-800 p-4 sm:p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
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
                <label for="event" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Event Type</label>
                <select id="event" name="event" class="w-full rounded-xl bg-slate-950 border border-slate-800 text-slate-200 text-xs px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-[#52796F]">
                    <option value="">All events</option>
                    @foreach($events as $value => $label)
                        <option value="{{ $value }}" @selected(request('event') === $value)>{{ $label }}</option>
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

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-md transition-all">
                    <i class="fa-solid fa-filter"></i>
                    <span>Apply</span>
                </button>
                <a href="{{ route('superadmin.logs.security') }}" class="inline-flex items-center justify-center px-3 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-all" title="Reset filters">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </div>
    </form>

    <!-- Log Table -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden">
        @if($logs->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 uppercase tracking-wider text-[10px] text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-6">Date &amp; Time</th>
                            <th class="py-3 px-6">Manager</th>
                            <th class="py-3 px-6">Event</th>
                            <th class="py-3 px-6">Details</th>
                            <th class="py-3 px-6">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($logs as $log)
                            <tr class="hover:bg-slate-800/30 transition-colors align-top">
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <div class="font-semibold text-white">{{ $log->created_at->format('M d, Y') }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $log->created_at->format('g:i A') }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-white text-sm">{{ $log->user?->name ?? 'Unknown manager' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $log->user?->email ?? $log->actor_email ?? '—' }}</div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $log->eventBadgeClasses() }}">
                                        <i class="fa-solid {{ $log->eventIcon() }} text-[10px]"></i>
                                        {{ $log->eventLabel() }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-slate-300 max-w-md">{{ $log->description }}</td>
                                <td class="py-4 px-6 font-mono text-[11px] text-slate-400 whitespace-nowrap">{{ $log->ip_address ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-800">
                {{ $logs->links() }}
            </div>
        @else
            <div class="p-16 text-center">
                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-slate-800 text-slate-500 flex items-center justify-center">
                    <i class="fa-solid fa-shield-halved text-xl"></i>
                </div>
                <p class="text-slate-400 text-sm font-semibold">No security events found</p>
                <p class="text-slate-500 text-xs mt-1">Try widening the date range or clearing the filters.</p>
            </div>
        @endif
    </div>

</div>
@endsection

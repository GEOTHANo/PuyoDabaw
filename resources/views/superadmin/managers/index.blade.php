@extends('layouts.portal')

@section('title', 'Manage Hosts - Superadmin')
@section('header_title', 'Host Managers Directory')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Registered Property Managers</h1>
            <p class="text-xs text-slate-400 mt-0.5">Audit host profiles, review credential documents, and manage account statuses.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
            <!-- Filters -->
            <div class="flex items-center gap-1.5 text-xs">
                <a href="{{ route('superadmin.managers.index') }}" class="px-3 py-1.5 rounded-full {{ !request('verification') ? 'bg-[#52796F] text-white font-bold' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">All</a>
                <a href="{{ route('superadmin.managers.index', ['verification' => 'pending']) }}" class="px-3 py-1.5 rounded-full {{ request('verification') === 'pending' ? 'bg-[#52796F] text-white font-bold' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">Pending</a>
                <a href="{{ route('superadmin.managers.index', ['verification' => 'verified']) }}" class="px-3 py-1.5 rounded-full {{ request('verification') === 'verified' ? 'bg-[#52796F] text-white font-bold' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">Verified</a>
            </div>

            <a href="{{ route('superadmin.managers.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-md transition-all shrink-0">
                <i class="fa-solid fa-user-plus"></i>
                <span>Add Host</span>
            </a>
        </div>
    </div>

    <!-- Managers Table -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden">
        @if($managers->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 uppercase tracking-wider text-[10px] text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-6">Host Manager</th>
                            <th class="py-3 px-6">Business / Brand</th>
                            <th class="py-3 px-6">Contact Details</th>
                            <th class="py-3 px-6">Properties</th>
                            <th class="py-3 px-6">Verification</th>
                            <th class="py-3 px-6">Account Status</th>
                            <th class="py-3 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($managers as $manager)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="font-bold text-white text-sm">{{ $manager->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $manager->email }}</div>
                                    <span class="text-[10px] text-slate-500 font-mono">Registered {{ $manager->created_at->format('M d, Y') }}</span>
                                </td>
                                <td class="py-4 px-6 font-medium text-slate-200">
                                    {{ $manager->managerProfile?->business_name ?: 'Individual Host' }}
                                    @if($manager->managerProfile?->facebook_url)
                                        <a href="{{ $manager->managerProfile->facebook_url }}" target="_blank" class="block text-[10px] text-indigo-400 hover:underline mt-0.5">
                                            <i class="fa-brands fa-facebook"></i> Social Link
                                        </a>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-slate-300">
                                    {{ $manager->managerProfile?->contact_number ?: 'Not provided' }}
                                </td>
                                <td class="py-4 px-6 font-semibold text-white">
                                    {{ $manager->managedUnits->count() }} listings
                                </td>
                                <td class="py-4 px-6">
                                    @php
                                        $verStatus = $manager->managerProfile?->verification_status ?? 'pending';
                                        $vClass = match($verStatus) {
                                            'verified' => 'bg-emerald-950 text-emerald-400 border-emerald-800',
                                            'rejected' => 'bg-rose-950 text-rose-400 border-rose-800',
                                            default => 'bg-amber-950 text-amber-400 border-amber-800'
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $vClass }}">
                                        {{ $verStatus }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $manager->status === 'active' ? 'bg-slate-800 text-emerald-400' : 'bg-rose-950 text-rose-400' }}">
                                        {{ $manager->status }}
                                    </span>
                                    @if($manager->isLocked())
                                        <span class="ml-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-rose-950 text-rose-400 border border-rose-800">
                                            <i class="fa-solid fa-lock text-[8px]"></i> Locked
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('superadmin.managers.show', $manager) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs transition-colors">
                                        <i class="fa-solid fa-file-shield text-[10px]"></i>
                                        <span>Review</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-800">
                {{ $managers->links() }}
            </div>
        @else
            <div class="p-16 text-center text-slate-400 text-xs">
                No managers found.
            </div>
        @endif
    </div>

</div>
@endsection

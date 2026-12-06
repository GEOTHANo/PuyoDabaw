@extends('layouts.portal')

@section('title', 'Review Host: ' . $manager->name . ' - Superadmin')
@section('header_title', 'Host Profile & Verification Review')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3">
                @if($manager->managerProfile?->avatar_url)
                    <img src="{{ $manager->managerProfile->avatar_url }}" alt="{{ $manager->name }}" class="w-12 h-12 rounded-2xl object-cover border border-slate-700 shrink-0">
                @else
                    <div class="w-12 h-12 rounded-2xl bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center text-lg font-bold text-[#84A98C] shrink-0">
                        {{ strtoupper(substr($manager->name, 0, 1)) }}
                    </div>
                @endif
                <h1 class="text-xl font-bold text-white">{{ $manager->name }}</h1>
                @php
                    $vStatus = $manager->managerProfile?->verification_status ?? 'pending';
                    $badgeStyle = match($vStatus) {
                        'verified' => 'bg-emerald-950 text-emerald-400 border-emerald-800',
                        'rejected' => 'bg-rose-950 text-rose-400 border-rose-800',
                        default => 'bg-amber-950 text-amber-400 border-amber-800'
                    };
                @endphp
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $badgeStyle }}">
                    {{ $vStatus }} Host
                </span>
                @if($manager->hasVerifiedEmail())
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-emerald-950 text-emerald-400 border-emerald-800">
                        Email Verified
                    </span>
                @else
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-amber-950 text-amber-400 border-amber-800">
                        Email Unverified
                    </span>
                @endif
                @if($manager->isLocked())
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-rose-950 text-rose-400 border-rose-800">
                        <i class="fa-solid fa-lock text-[8px]"></i> Locked
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-400 mt-1">{{ $manager->email }} &bull; Registered {{ $manager->created_at->format('M d, Y') }}</p>
        </div>

        <a href="{{ route('superadmin.managers.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800">
            <i class="fa-solid fa-arrow-left"></i> Back to Directory
        </a>
    </div>

    <!-- 2 Column Review Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Left: Details & Private Credential Document -->
        <div class="md:col-span-2 space-y-6">
            
            <!-- Business Profile Card -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-400 flex items-center gap-2">
                    <i class="fa-solid fa-building"></i> Host Business Details
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block font-medium">Business / Brand Name:</span>
                        <span class="text-sm font-bold text-white">{{ $manager->managerProfile?->business_name ?: 'None specified' }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block font-medium">Contact Phone:</span>
                        <span class="text-xs text-slate-200">{{ $manager->managerProfile?->contact_number ?: 'None specified' }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block font-medium">Business Email:</span>
                        <span class="text-xs text-slate-200">{{ $manager->managerProfile?->business_email ?: $manager->email }}</span>
                    </div>

                    <div>
                        <span class="text-slate-400 block font-medium">Social / Web Page:</span>
                        @if($manager->managerProfile?->facebook_url)
                            <a href="{{ $manager->managerProfile->facebook_url }}" target="_blank" class="text-xs text-indigo-400 hover:underline flex items-center gap-1">
                                <i class="fa-brands fa-facebook"></i> View Profile Link
                            </a>
                        @else
                            <span class="text-slate-500">None provided</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Private Credential Verification Document Card -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-400 flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved"></i> Host Credential Document (Protected Storage)
                </h3>

                @if($manager->managerProfile?->credential_document_path)
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-950 text-indigo-400 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-file-pdf"></i>
                            </div>
                            <div>
                                <div class="text-xs font-bold text-white">Submitted Host Credential File</div>
                                <span class="text-[10px] text-slate-400 font-mono">Protected Storage Disk: local</span>
                            </div>
                        </div>

                        <a href="{{ route('superadmin.managers.credential', $manager) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md transition-all">
                            <i class="fa-solid fa-download"></i>
                            <span>Download Document</span>
                        </a>
                    </div>
                    <p class="text-[11px] text-slate-400">
                        This file is stored in protected non-public storage. Only authorized Superadmins can download and inspect it.
                    </p>
                @else
                    <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 text-xs text-slate-400">
                        No private credential document uploaded for this manager.
                    </div>
                @endif
            </div>

            <!-- Properties Managed by this Manager -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">
                    Properties Managed ({{ $manager->managedUnits->count() }})
                </h3>

                @if($manager->managedUnits->count() > 0)
                    <div class="space-y-2">
                        @foreach($manager->managedUnits as $unit)
                            <div class="p-3 bg-slate-950 rounded-xl border border-slate-800 flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-bold text-white">{{ $unit->unit_name }}</span>
                                    <span class="text-slate-400 ml-2">({{ $unit->city }} &bull; {{ $unit->unitType->type_name }})</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $unit->status === 'active' ? 'bg-emerald-950 text-emerald-400' : 'bg-slate-800 text-slate-400' }}">
                                    {{ $unit->status }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-slate-500">No properties listed yet by this host.</p>
                @endif
            </div>

        </div>

        <!-- Right: Actions (Update Verification & Account Status) -->
        <div class="space-y-6">
            
            <!-- Update Verification Card -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white">Update Verification Status</h3>
                
                <form method="POST" action="{{ route('superadmin.managers.verification', $manager) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <select name="verification_status" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">
                            <option value="verified" {{ $vStatus === 'verified' ? 'selected' : '' }}>Verified (Approved)</option>
                            <option value="pending" {{ $vStatus === 'pending' ? 'selected' : '' }}>Pending Review</option>
                            <option value="rejected" {{ $vStatus === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md transition-all cursor-pointer">
                        Update Verification
                    </button>
                </form>
            </div>

            <!-- Update Account Status Card -->
            <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white">Account Status</h3>
                
                <form method="POST" action="{{ route('superadmin.managers.status', $manager) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-indigo-500 focus:outline-hidden">
                            <option value="active" {{ $manager->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $manager->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="suspended" {{ $manager->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs border border-slate-700 transition-all cursor-pointer">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Account Lock Card -->
            <div class="bg-slate-900/60 rounded-2xl border {{ $manager->isLocked() ? 'border-rose-800' : 'border-slate-800' }} p-6 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white flex items-center gap-2">
                    <i class="fa-solid fa-lock {{ $manager->isLocked() ? 'text-rose-400' : 'text-slate-400' }}"></i>
                    Sign-in Lock
                </h3>

                @if($manager->isLocked())
                    <div class="p-3 rounded-xl bg-rose-950/60 border border-rose-800 text-[11px] text-rose-300 leading-relaxed">
                        Locked after {{ \App\Models\User::MAX_FAILED_LOGIN_ATTEMPTS }} failed attempts
                        @if($manager->locked_at)
                            on {{ $manager->locked_at->format('M d, Y h:i A') }}
                        @endif.
                        The manager can request recovery through the locked-account support chat.
                    </div>
                    <form method="POST" action="{{ route('superadmin.managers.unlock', $manager) }}"
                          onsubmit="return confirm('Unlock this account now? Confirm you have verified the person\'s identity.');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md transition-all cursor-pointer">
                            <i class="fa-solid fa-lock-open text-[10px]"></i> Unlock Account
                        </button>
                    </form>
                @else
                    <div class="p-3 rounded-xl bg-slate-950 border border-slate-800 text-[11px] text-slate-400">
                        Account is not locked. Failed attempts: <span class="font-bold text-slate-200">{{ $manager->failed_login_attempts }}</span> of {{ \App\Models\User::MAX_FAILED_LOGIN_ATTEMPTS }}.
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection

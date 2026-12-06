@extends('layouts.portal')

@section('title', 'My Profile - Puyo Dabaw')
@section('header_title', 'My Profile')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-white">Host Profile</h1>
            <p class="text-xs text-slate-400 mt-0.5">Manage your public details and profile photo. Your profile picture appears next to the conversations you send to guests.</p>
        </div>
        @php $vStatus = $profile->verification_status ?? 'pending'; @endphp
        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $vStatus === 'verified' ? 'bg-emerald-950 text-emerald-400 border-emerald-800' : ($vStatus === 'rejected' ? 'bg-rose-950 text-rose-400 border-rose-800' : 'bg-amber-950 text-amber-400 border-amber-800') }}">
            {{ $vStatus }} Host
        </span>
    </div>

    <form method="POST" action="{{ route('manager.profile.update') }}" enctype="multipart/form-data" class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Avatar -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-5 pb-6 border-b border-slate-800">
            <div class="shrink-0">
                @if($profile->avatar_url)
                    <img src="{{ $profile->avatar_url }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-2xl object-cover border border-slate-700">
                @else
                    <div class="w-24 h-24 rounded-2xl bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center text-3xl font-bold text-[#84A98C]">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>
            <div class="flex-1">
                <label for="avatar" class="block text-xs font-semibold text-slate-300 mb-1">Profile Photo</label>
                <input type="file" id="avatar" name="avatar" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#52796F]/20 file:text-[#84A98C] hover:file:bg-[#52796F]/30 cursor-pointer">
                <p class="text-[11px] text-slate-500 mt-1.5">JPG, PNG or WEBP &mdash; up to 5 MB. Upload a new image to replace the current one.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-300 mb-1">Your Name <span class="text-rose-400">*</span></label>
                <input type="text" id="name" name="name" required value="{{ old('name', $user->name) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                @error('name')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
            </div>

            <div>
                <label for="business_name" class="block text-xs font-semibold text-slate-300 mb-1">Business / Brand Name</label>
                <input type="text" id="business_name" name="business_name" value="{{ old('business_name', $profile->business_name) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                @error('business_name')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
            </div>

            <div>
                <label for="contact_number" class="block text-xs font-semibold text-slate-300 mb-1">Contact Phone</label>
                <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number', $profile->contact_number) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                @error('contact_number')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
            </div>

            <div>
                <label for="business_email" class="block text-xs font-semibold text-slate-300 mb-1">Business Email</label>
                <input type="email" id="business_email" name="business_email" value="{{ old('business_email', $profile->business_email) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                @error('business_email')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
            </div>

            <div class="sm:col-span-2">
                <label for="facebook_url" class="block text-xs font-semibold text-slate-300 mb-1">Facebook / Social Page</label>
                <input type="url" id="facebook_url" name="facebook_url" placeholder="https://facebook.com/yourpage" value="{{ old('facebook_url', $profile->facebook_url) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                @error('facebook_url')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-400 mb-1">Login Email (read-only)</label>
                <input type="email" value="{{ $user->email }}" disabled class="w-full px-3.5 py-2.5 rounded-xl border border-slate-800 bg-slate-900 text-xs text-slate-500 cursor-not-allowed">
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('manager.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-md transition-all cursor-pointer">
                Save Profile
            </button>
        </div>
    </form>

</div>
@endsection

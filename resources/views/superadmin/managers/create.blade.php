@extends('layouts.portal')

@section('title', 'Add Host Manager - Superadmin')
@section('header_title', 'Add Host Manager Manually')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-white">Register a New Host</h1>
            <p class="text-xs text-slate-400 mt-0.5">Manually create a host manager account with pre-approved verification.</p>
        </div>
        <a href="{{ route('superadmin.managers.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800">
            <i class="fa-solid fa-arrow-left"></i> Back to Hosts
        </a>
    </div>

    <form method="POST" action="{{ route('superadmin.managers.store') }}" enctype="multipart/form-data" class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 sm:p-8 space-y-6">
        @csrf

        <!-- Login Credentials -->
        <div class="space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#84A98C] flex items-center gap-2">
                <i class="fa-solid fa-user-lock"></i> Account & Credentials
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-semibold text-slate-300 mb-1">Host Full Name *</label>
                    <input type="text" id="name" name="name" required value="{{ old('name') }}" placeholder="e.g. Maria Clara Santos" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-300 mb-1">Email Address *</label>
                    <input type="email" id="email" name="email" required value="{{ old('email') }}" placeholder="host@puyodabaw.ph" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 mb-1">Initial Password *</label>
                    <input type="password" id="password" name="password" required placeholder="Min 8 characters" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                </div>
            </div>
        </div>

        <!-- Business & Contact Details -->
        <div class="pt-4 border-t border-slate-800 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#84A98C] flex items-center gap-2">
                <i class="fa-solid fa-building"></i> Business & Contact Info
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="business_name" class="block text-xs font-semibold text-slate-300 mb-1">Business / Brand Name</label>
                    <input type="text" id="business_name" name="business_name" value="{{ old('business_name') }}" placeholder="e.g. Mount Apo Highland Stays" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                </div>

                <div>
                    <label for="contact_number" class="block text-xs font-semibold text-slate-300 mb-1">Contact Phone</label>
                    <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" placeholder="+63 917 123 4567" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                </div>

                <div>
                    <label for="facebook_url" class="block text-xs font-semibold text-slate-300 mb-1">Facebook / Social Link</label>
                    <input type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url') }}" placeholder="https://facebook.com/..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                </div>
            </div>
        </div>

        <!-- Verification & Status Settings -->
        <div class="pt-4 border-t border-slate-800 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-[#84A98C] flex items-center gap-2">
                <i class="fa-solid fa-shield-check"></i> Verification & Permissions
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="verification_status" class="block text-xs font-semibold text-slate-300 mb-1">Verification Status *</label>
                    <select id="verification_status" name="verification_status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                        <option value="verified" {{ old('verification_status', 'verified') === 'verified' ? 'selected' : '' }}>Verified (Recommended - Pre-approved)</option>
                        <option value="pending" {{ old('verification_status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                        <option value="rejected" {{ old('verification_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-300 mb-1">Account Status *</label>
                    <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="credential_document" class="block text-xs font-semibold text-slate-300 mb-1">Upload Host Credential File (Optional)</label>
                    <input type="file" id="credential_document" name="credential_document" accept=".pdf,image/*" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-[#84A98C] hover:file:bg-slate-700 cursor-pointer">
                    <span class="text-[10px] text-slate-400 mt-1 block">Saved to protected storage.</span>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('superadmin.managers.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-md transition-all cursor-pointer">
                Create Host Manager
            </button>
        </div>
    </form>

</div>
@endsection

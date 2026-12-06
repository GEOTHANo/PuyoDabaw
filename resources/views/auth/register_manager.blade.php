@extends('layouts.app')

@section('title', 'Host Registration | Airbnb Rental Management')

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">
    
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/60 p-8">
        
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-rose-600 to-rose-400 text-white flex items-center justify-center text-xl mx-auto mb-3 shadow-md shadow-rose-200">
                <i class="fa-solid fa-key"></i>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Become a Host Manager</h1>
            <p class="text-xs text-slate-500 mt-1">Register to list your rental properties, manage reservations, and configure QR payments.</p>
        </div>

        <form method="POST" action="{{ route('register.manager') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- User Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Your Full Name *</label>
                    <input type="text" id="name" name="name" required value="{{ old('name') }}" placeholder="Maria Santos" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address *</label>
                    <input type="email" id="email" name="email" required value="{{ old('email') }}" placeholder="maria@myrentals.com" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password *</label>
                    <input type="password" id="password" name="password" required placeholder="Min 8 characters" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Confirm Password *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Repeat password" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>
            </div>

            <!-- Business & Contact Info -->
            <div class="pt-4 border-t border-slate-100 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Host Business & Verification</h3>

                <div>
                    <label for="business_name" class="block text-xs font-semibold text-slate-700 mb-1">Business / Property Brand Name</label>
                    <input type="text" id="business_name" name="business_name" value="{{ old('business_name') }}" placeholder="Palawan Sunset Villas LLC" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="contact_number" class="block text-xs font-semibold text-slate-700 mb-1">Contact Phone</label>
                        <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" placeholder="+63 917 123 4567" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                    </div>

                    <div>
                        <label for="facebook_url" class="block text-xs font-semibold text-slate-700 mb-1">Facebook / Social Page</label>
                        <input type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url') }}" placeholder="https://facebook.com/..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs text-slate-800 focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                    </div>
                </div>

                <div>
                    <label for="credential_document" class="block text-xs font-semibold text-slate-700 mb-1">
                        Host Verification Document * (Protected)
                    </label>
                    <input type="file" id="credential_document" name="credential_document" required accept=".pdf,image/*" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-50 file:text-rose-600 hover:file:bg-rose-100 cursor-pointer">
                    <span class="text-[10px] text-slate-400 mt-1 block">
                        Upload your business permit, government ID, or property ownership certificate. Stored securely in private storage and reviewed exclusively by Superadmin.
                    </span>
                </div>
            </div>

            <button type="submit" id="register-manager-btn" class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-rose-600 to-rose-500 hover:from-rose-500 hover:to-rose-600 text-white font-bold text-xs shadow-md shadow-rose-200 hover:shadow-lg transition-all cursor-pointer flex items-center justify-center gap-2 mt-4">
                <i class="fa-solid fa-check"></i>
                <span>Complete Host Registration</span>
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            Already have an account? 
            <a href="{{ route('login') }}" class="font-bold text-rose-600 hover:underline">Sign in here</a>
        </div>

    </div>

</div>
@endsection

@extends('layouts.portal')

@section('title', 'Edit Payment Method - Airbnb')
@section('header_title', 'Edit Payment Method')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-white">Edit {{ $method->method_name }}</h1>
            <p class="text-xs text-slate-400 mt-0.5">Update details, status, or replace QR code image.</p>
        </div>
        <a href="{{ route('manager.payment-methods.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <form method="POST" action="{{ route('manager.payment-methods.update', $method) }}" enctype="multipart/form-data" class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="method_name" class="block text-xs font-semibold text-slate-300 mb-1">Method Name *</label>
                <input type="text" id="method_name" name="method_name" required value="{{ old('method_name', $method->method_name) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-slate-300 mb-1">Status *</label>
                <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                    <option value="active" {{ old('status', $method->status) === 'active' ? 'selected' : '' }}>Active (Available for renters)</option>
                    <option value="inactive" {{ old('status', $method->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div>
                <label for="account_name" class="block text-xs font-semibold text-slate-300 mb-1">Account Holder Name</label>
                <input type="text" id="account_name" name="account_name" value="{{ old('account_name', $method->account_name) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
            </div>

            <div>
                <label for="account_number" class="block text-xs font-semibold text-slate-300 mb-1">Account / Mobile Number</label>
                <input type="text" id="account_number" name="account_number" value="{{ old('account_number', $method->account_number) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs font-mono text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
            </div>

            @if($method->qr_code_url)
                <div class="sm:col-span-2 flex items-center gap-4 p-4 rounded-xl bg-slate-950 border border-slate-800">
                    <div class="w-16 h-16 bg-white rounded-lg p-1 shrink-0 flex items-center justify-center overflow-hidden">
                        <img src="{{ $method->qr_code_url }}" alt="QR" class="w-full h-full object-contain">
                    </div>
                    <div class="text-xs text-slate-400">
                        <span class="font-bold text-white block">Current QR Code Image</span>
                        <span>Upload a new image below if you'd like to replace it.</span>
                    </div>
                </div>
            @endif

            <div class="sm:col-span-2">
                <label for="qr_code" class="block text-xs font-semibold text-slate-300 mb-1">Replace QR Code Image</label>
                <input type="file" id="qr_code" name="qr_code" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-950 file:text-rose-400 hover:file:bg-rose-900 cursor-pointer">
            </div>

            <div class="sm:col-span-2">
                <label for="instructions" class="block text-xs font-semibold text-slate-300 mb-1">Payment Instructions for Guests</label>
                <textarea id="instructions" name="instructions" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">{{ old('instructions', $method->instructions) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('manager.payment-methods.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md shadow-rose-950 transition-all cursor-pointer">
                Save Changes
            </button>
        </div>
    </form>

</div>
@endsection

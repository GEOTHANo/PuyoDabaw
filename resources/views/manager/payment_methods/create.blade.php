@extends('layouts.portal')

@section('title', 'Add Payment Method - Airbnb')
@section('header_title', 'Add Payment Method / QR Code')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-white">Register Payment Method</h1>
            <p class="text-xs text-slate-400 mt-0.5">Renters will see this option and QR code when their booking is approved.</p>
        </div>
        <a href="{{ route('manager.payment-methods.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Back to Methods
        </a>
    </div>

    <form method="POST" action="{{ route('manager.payment-methods.store') }}" enctype="multipart/form-data" class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="method_name" class="block text-xs font-semibold text-slate-300 mb-1">Method Name *</label>
                <input type="text" id="method_name" name="method_name" required value="{{ old('method_name') }}" placeholder="e.g. GCash, Maya, QR Ph, BDO" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-slate-300 mb-1">Status *</label>
                <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Available for renters)</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div>
                <label for="account_name" class="block text-xs font-semibold text-slate-300 mb-1">Account Holder Name</label>
                <input type="text" id="account_name" name="account_name" value="{{ old('account_name') }}" placeholder="e.g. Juan Dela Cruz" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
            </div>

            <div>
                <label for="account_number" class="block text-xs font-semibold text-slate-300 mb-1">Account / Mobile Number</label>
                <input type="text" id="account_number" name="account_number" value="{{ old('account_number') }}" placeholder="e.g. 0917-123-4567" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs font-mono text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
            </div>

            <div class="sm:col-span-2">
                <label for="qr_code" class="block text-xs font-semibold text-slate-300 mb-1">Upload QR Code Image</label>
                <input type="file" id="qr_code" name="qr_code" accept="image/*" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-950 file:text-rose-400 hover:file:bg-rose-900 cursor-pointer">
                <span class="text-[10px] text-slate-400 mt-1 block">Upload a high quality screenshot or export of your GCash, Maya, or bank QR Ph code.</span>
            </div>

            <div class="sm:col-span-2">
                <label for="instructions" class="block text-xs font-semibold text-slate-300 mb-1">Payment Instructions for Guests</label>
                <textarea id="instructions" name="instructions" rows="3" placeholder="e.g. Send exact total. Save screenshot of the receipt and reference number..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">{{ old('instructions') }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('manager.payment-methods.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md shadow-rose-950 transition-all cursor-pointer">
                Save Payment Method
            </button>
        </div>
    </form>

</div>
@endsection

@extends('layouts.app')

@section('title', 'Submit Payment - ' . $booking->booking_reference . ' | Puyo Dabaw')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('bookings.access.show', ['reference' => $booking->booking_reference]) }}" class="text-xs font-semibold text-slate-500 hover:text-[#26332F] flex items-center gap-1.5 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back to Reservation
        </a>
        <span class="text-xs text-slate-400 font-mono">Ref: {{ $booking->booking_reference }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Payment Methods & QR Code Showcase -->
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white rounded-3xl border border-[#E3E9E5] shadow-xs p-6 sm:p-8">
                
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-[#52796F]/10 text-[#52796F] flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-extrabold text-[#26332F]">Choose QR / Payment Option</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Select a supported payment method registered by this host.</p>
                    </div>
                </div>

                @if($paymentMethods->count() > 0)
                    <!-- Payment Methods Tabs -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6" id="payment-method-selector">
                        @foreach($paymentMethods as $index => $method)
                            <button type="button" 
                                    onclick="selectPaymentMethod({{ $method->id }}, '{{ addslashes($method->method_name) }}', '{{ addslashes($method->account_name) }}', '{{ addslashes($method->account_number) }}', '{{ $method->qr_code_url }}', '{{ addslashes($method->instructions) }}')"
                                    id="method-btn-{{ $method->id }}"
                                    class="method-tab-btn p-3.5 rounded-2xl border text-left transition-all cursor-pointer {{ $index === 0 ? 'border-[#52796F] bg-[#52796F]/10 text-[#26332F] ring-2 ring-[#52796F]/20' : 'border-[#E3E9E5] hover:border-[#84A98C] bg-white text-slate-700' }}">
                                <div class="font-bold text-xs flex items-center gap-2">
                                    <i class="fa-solid fa-wallet text-[#52796F]"></i>
                                    <span>{{ $method->method_name }}</span>
                                </div>
                                <span class="text-[10px] text-slate-400 block mt-1">Host QR Method</span>
                            </button>
                        @endforeach
                    </div>

                    <!-- Selected Method Display Card -->
                    <div id="method-details-card" class="p-6 rounded-2xl bg-[#F5F7F5] border border-[#E3E9E5] space-y-4">
                        <div class="flex flex-col sm:flex-row items-center gap-6">
                            
                            <!-- QR Code Preview Box -->
                            <div class="w-48 h-48 bg-white rounded-2xl border border-[#E3E9E5] p-2 shadow-xs shrink-0 flex items-center justify-center overflow-hidden">
                                <img id="display-qr-img" src="" alt="QR Code" class="w-full h-full object-contain hidden">
                                <div id="no-qr-placeholder" class="text-center p-3 text-slate-400 text-xs">
                                    <i class="fa-solid fa-qrcode text-3xl mb-1 text-slate-300"></i>
                                    <p>Scan with bank app or transfer to number</p>
                                </div>
                            </div>

                            <!-- Account Details & Copy Options -->
                            <div class="flex-1 space-y-3 text-xs w-full">
                                <div>
                                    <span class="text-slate-400 block font-medium">Selected Payment Option:</span>
                                    <span id="display-method-name" class="text-base font-bold text-[#26332F]"></span>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-[#E3E9E5]">
                                    <span class="text-slate-400 block text-[10px] uppercase font-bold">Account Name</span>
                                    <span id="display-account-name" class="font-bold text-[#26332F] text-xs"></span>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-[#E3E9E5] flex items-center justify-between">
                                    <div>
                                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Account / Mobile Number</span>
                                        <span id="display-account-number" class="font-mono font-bold text-[#26332F] text-sm"></span>
                                    </div>
                                    <button type="button" onclick="copyAccountNumber()" class="text-xs text-[#52796F] hover:text-[#416259] font-semibold px-2.5 py-1 rounded-md bg-[#52796F]/10 hover:bg-[#52796F]/20 transition-colors">
                                        <i class="fa-regular fa-copy"></i> Copy
                                    </button>
                                </div>

                                <div id="display-instructions-box" class="text-slate-600 text-[11px] leading-relaxed pt-1">
                                    <strong class="text-slate-700">Instructions:</strong>
                                    <p id="display-instructions"></p>
                                </div>
                            </div>

                        </div>
                    </div>
                @else
                    <div class="p-6 bg-amber-50 border border-amber-200 rounded-2xl text-amber-800 text-xs text-center">
                        The property manager has not registered active payment methods yet. Please contact the host directly.
                    </div>
                @endif

            </div>

        </div>

        <!-- Right: Payment Proof Upload Form & Summary -->
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white rounded-3xl border border-[#E3E9E5] shadow-xs p-6">
                
                <div class="pb-4 border-b border-[#E3E9E5] mb-4">
                    <span class="text-xs text-slate-400 uppercase tracking-wider font-bold">Total Due</span>
                    <div class="text-3xl font-black text-[#52796F] mt-0.5">
                        ₱{{ number_format($booking->totalDueAmount(), 2) }}
                    </div>
                    <span class="text-[11px] text-slate-500">For {{ $booking->night_count }} nights ({{ $booking->unit->unit_name }})</span>

                    <div class="mt-3 pt-3 border-t border-[#E3E9E5] space-y-1.5 text-[11px]">
                        <div class="flex items-center justify-between text-slate-500">
                            <span>Reservation cost</span>
                            <span class="font-semibold text-[#26332F]">₱{{ number_format($booking->total_amount, 2) }}</span>
                        </div>
                        @if($booking->hasSecurityDeposit())
                            <div class="flex items-center justify-between text-slate-500">
                                <span class="flex items-center gap-1.5">
                                    Security deposit
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-[#52796F] bg-[#52796F]/10 px-1.5 py-0.5 rounded">Refundable</span>
                                </span>
                                <span class="font-semibold text-[#26332F]">₱{{ number_format($booking->security_deposit, 2) }}</span>
                            </div>
                            <p class="text-[10px] text-slate-400 leading-relaxed pt-1">
                                <i class="fa-solid fa-shield-halved"></i>
                                The deposit is held for the duration of your stay and returned to you once you check out and the property is inspected. Any damage may be deducted from it.
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Form to Submit Payment Proof -->
                <form method="POST" action="{{ route('bookings.payment.submit', ['reference' => $booking->booking_reference]) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    
                    <input type="hidden" name="manager_payment_method_id" id="form-method-id" value="{{ $paymentMethods->first()?->id }}">

                    <div>
                        <label for="provider-transaction-id" class="block text-xs font-semibold text-slate-700 mb-1">
                            Transaction Reference No. (Optional)
                        </label>
                        <input type="text" id="provider-transaction-id" name="provider_transaction_id" 
                               placeholder="e.g. 1002938475" 
                               value="{{ old('provider_transaction_id') }}" 
                               class="w-full px-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] font-mono focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">
                        <span class="text-[10px] text-slate-400 mt-0.5 block">From your GCash, Maya, or Bank confirmation SMS.</span>
                    </div>

                    <div>
                        <label for="receipt-file" class="block text-xs font-semibold text-slate-700 mb-1">
                            Upload Payment Receipt Screenshot *
                        </label>
                        <input type="file" id="receipt-file" name="receipt" required accept="image/*,.pdf" 
                               class="w-full px-3 py-2 rounded-xl border border-[#E3E9E5] text-xs text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#52796F]/10 file:text-[#52796F] hover:file:bg-[#52796F]/20 cursor-pointer">
                        <span class="text-[10px] text-slate-400 mt-0.5 block">JPG, PNG, WebP or PDF receipt screenshot (max 5MB).</span>
                    </div>

                    <button type="submit" id="submit-receipt-btn" class="w-full py-3.5 px-6 rounded-2xl bg-[#52796F] hover:bg-[#416259] text-white font-bold text-sm shadow-xs hover:shadow-md transition-all cursor-pointer flex items-center justify-center gap-2 mt-4">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Submit Payment Proof</span>
                    </button>

                    <p class="text-center text-[10px] text-slate-400 mt-2">
                        Your manager will verify your receipt and your booking status will update to Confirmed.
                    </p>
                </form>

            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
const methods = @json($paymentMethods);

function selectPaymentMethod(id, name, accountName, accountNumber, qrUrl, instructions) {
    document.querySelectorAll('.method-tab-btn').forEach(btn => {
        btn.classList.remove('border-[#52796F]', 'bg-[#52796F]/10', 'text-[#26332F]', 'ring-2', 'ring-[#52796F]/20');
        btn.classList.add('border-[#E3E9E5]', 'bg-white', 'text-slate-700');
    });

    const activeBtn = document.getElementById(`method-btn-${id}`);
    if (activeBtn) {
        activeBtn.classList.add('border-[#52796F]', 'bg-[#52796F]/10', 'text-[#26332F]', 'ring-2', 'ring-[#52796F]/20');
        activeBtn.classList.remove('border-[#E3E9E5]', 'bg-white', 'text-slate-700');
    }

    document.getElementById('form-method-id').value = id;
    document.getElementById('display-method-name').textContent = name;
    document.getElementById('display-account-name').textContent = accountName || 'Azure Skyline Rentals';
    document.getElementById('display-account-number').textContent = accountNumber || 'N/A';
    document.getElementById('display-instructions').textContent = instructions || 'Please transfer the exact amount and upload the screenshot of the confirmation receipt.';

    const qrImg = document.getElementById('display-qr-img');
    const placeholder = document.getElementById('no-qr-placeholder');

    if (qrUrl) {
        qrImg.src = qrUrl;
        qrImg.classList.remove('hidden');
        placeholder.classList.add('hidden');
    } else {
        qrImg.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }
}

function copyAccountNumber() {
    const num = document.getElementById('display-account-number').textContent;
    navigator.clipboard.writeText(num).then(() => {
        alert(`Account number ${num} copied to clipboard!`);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    if (methods.length > 0) {
        const first = methods[0];
        selectPaymentMethod(first.id, first.method_name, first.account_name, first.account_number, first.qr_code_url, first.instructions);
    }
});
</script>
@endpush

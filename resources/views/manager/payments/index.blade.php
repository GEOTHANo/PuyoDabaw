@extends('layouts.portal')

@section('title', 'Payment Verifications - Airbnb')
@section('header_title', 'Payment Verifications')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Guest Payment Receipts</h1>
            <p class="text-xs text-slate-400 mt-0.5">Verify renter payment submissions, check receipt attachments, and confirm bookings.</p>
        </div>

        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('manager.payments.index') }}" class="px-3 py-1.5 rounded-full {{ !request('status') ? 'bg-rose-600 text-white font-bold' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">All</a>
            <a href="{{ route('manager.payments.index', ['status' => 'submitted']) }}" class="px-3 py-1.5 rounded-full {{ request('status') === 'submitted' ? 'bg-rose-600 text-white font-bold' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">Submitted</a>
            <a href="{{ route('manager.payments.index', ['status' => 'paid']) }}" class="px-3 py-1.5 rounded-full {{ request('status') === 'paid' ? 'bg-rose-600 text-white font-bold' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">Paid</a>
            <a href="{{ route('manager.payments.index', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-full {{ request('status') === 'rejected' ? 'bg-rose-600 text-white font-bold' : 'bg-slate-900 text-slate-400 border border-slate-800' }}">Rejected</a>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 overflow-hidden">
        @if($payments->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 uppercase tracking-wider text-[10px] text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-3 px-6">Payment Ref</th>
                            <th class="py-3 px-6">Reservation</th>
                            <th class="py-3 px-6">Method & Amount</th>
                            <th class="py-3 px-6">Proof / Receipt</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6 text-right">Verification</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        @foreach($payments as $payment)
                            <tr class="hover:bg-slate-800/30 transition-colors">
                                <td class="py-4 px-6 font-mono font-bold text-white">
                                    {{ $payment->payment_reference }}
                                    <span class="text-[10px] text-slate-500 block">{{ $payment->created_at->format('M d, Y h:i A') }}</span>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="{{ route('manager.bookings.show', $payment->booking) }}" class="font-bold text-rose-400 hover:underline">
                                        {{ $payment->booking->booking_reference }}
                                    </a>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $payment->booking->renter_name }} &bull; {{ $payment->booking->unit->unit_name }}
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="text-sm font-bold text-white">₱{{ number_format($payment->amount, 2) }}</div>
                                    <span class="text-slate-400 text-[11px]">{{ $payment->payment_method }}</span>
                                    @if($payment->booking->hasSecurityDeposit())
                                        <div class="text-[10px] text-slate-500">
                                            incl. ₱{{ number_format($payment->booking->security_deposit, 2) }} refundable deposit
                                        </div>
                                    @endif
                                    @if($payment->provider_transaction_id)
                                        <div class="text-[10px] text-slate-500 font-mono">Txn: {{ $payment->provider_transaction_id }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @if($payment->receipt_path)
                                        <a href="{{ asset('storage/' . $payment->receipt_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs border border-slate-700 transition-colors">
                                            <i class="fa-solid fa-receipt text-rose-400"></i>
                                            <span>View Receipt</span>
                                        </a>
                                    @else
                                        <span class="text-slate-500">No file</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $payment->payment_status === 'paid' ? 'bg-emerald-950 text-emerald-400 border border-emerald-800' : ($payment->payment_status === 'submitted' ? 'bg-blue-950 text-blue-400 border border-blue-800' : 'bg-rose-950 text-rose-400 border border-rose-800') }}">
                                        {{ $payment->payment_status }}
                                    </span>
                                    @if($payment->verifier)
                                        <div class="text-[10px] text-slate-500 mt-1">
                                            By {{ $payment->verifier->name }}
                                        </div>
                                    @endif
                                </td>
                                 <td class="py-4 px-6 text-right">
                                     @if($payment->payment_status === 'submitted')
                                         <div class="flex items-center justify-end gap-2">
                                             <button type="button" onclick="openApprovePaymentModal('{{ route('manager.payments.verify', $payment) }}', '{{ addslashes($payment->booking->renter_name) }}', '{{ addslashes($payment->booking->unit->unit_name) }}', '{{ number_format($payment->amount, 2) }}', '{{ $payment->payment_reference }}', '{{ addslashes($payment->booking->unit_code ?? '') }}', '{{ addslashes($payment->booking->access_instructions ?? ($payment->booking->unit->location_notes ?? '')) }}')" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs transition-colors cursor-pointer flex items-center gap-1.5">
                                                 <i class="fa-solid fa-circle-check"></i> Approve & Set Code
                                             </button>

                                             <form method="POST" action="{{ route('manager.payments.verify', $payment) }}" onsubmit="return confirmRejectPayment(this);">
                                                 @csrf
                                                 <input type="hidden" name="action" value="reject">
                                                 <input type="hidden" name="remarks" value="">
                                                 <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-950 hover:bg-rose-900 text-rose-300 font-bold text-xs transition-colors cursor-pointer">
                                                     Reject
                                                 </button>
                                             </form>
                                         </div>
                                     @else
                                         <span class="text-[11px] text-slate-500">Verified</span>
                                     @endif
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
             <div class="p-16 text-center text-slate-400 text-xs">
                 <i class="fa-solid fa-receipt text-4xl mb-3 text-slate-600 block"></i>
                 <h3 class="text-sm font-bold text-white mb-1">No payment records</h3>
                 <p>No payments match the selected criteria.</p>
             </div>
         @endif
     </div>

</div>

<!-- Modal: Approve Payment & Set Unit Access Instructions -->
<div id="approvePaymentModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" style="display:none !important;">
    <div class="relative bg-slate-900 border border-slate-700/80 rounded-2xl shadow-2xl p-6 sm:p-7 max-w-lg w-full mx-auto animate-fade-in text-left">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-950/70 border border-emerald-800 flex items-center justify-center text-emerald-400 shrink-0">
                    <i class="fa-solid fa-key text-lg"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white tracking-tight">Approve Payment & Set Instructions</h3>
                    <p class="text-xs text-slate-400 mt-0.5" id="modalSubTitle">Provide entry code & instructions for the renter.</p>
                </div>
            </div>
            <button type="button" onclick="closeApprovePaymentModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="approvePaymentForm" method="POST" action="" class="space-y-4">
            @csrf
            <input type="hidden" name="action" value="approve">

            <div class="p-3 bg-slate-950/70 rounded-xl border border-slate-800 text-xs flex items-center justify-between">
                <div>
                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Renter & Unit</span>
                    <span id="modalRenterUnit" class="font-bold text-white"></span>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Amount Paid</span>
                    <span id="modalAmount" class="font-bold text-emerald-400 font-mono"></span>
                </div>
            </div>

            <div>
                <label for="modal_unit_code" class="block text-xs font-semibold text-slate-300 mb-1">
                    Unit Access Code / Keypad PIN / Lockbox Password <span class="text-slate-500 font-normal">(Optional)</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </span>
                    <input type="text" id="modal_unit_code" name="unit_code" placeholder="e.g. PIN: 4829, Lockbox: BLUE-42, or keyword: SUNSET" class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs font-mono font-bold text-white focus:ring-2 focus:ring-emerald-500 focus:outline-hidden">
                </div>
                <span class="text-[10px] text-slate-400 mt-1 block">Numbers or letters are fine. If provided, this code will immediately display in the renter's confirmed access card.</span>
            </div>

            <div>
                <label for="modal_access_instructions" class="block text-xs font-semibold text-slate-300 mb-1">
                    Check-in & Stay Instructions for Renter <span class="text-slate-500 font-normal">(Optional)</span>
                </label>
                <textarea id="modal_access_instructions" name="access_instructions" rows="3" placeholder="e.g. Keypad is located on front door. WiFi: PuyoDabaw_Guest / Pass: stay123. Gate buzzer is #4B. Trash bin behind unit." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-emerald-500 focus:outline-hidden"></textarea>
                <span class="text-[10px] text-slate-400 mt-1 block">Provide WiFi credentials, door access steps, or parking instructions.</span>
            </div>

            <div>
                <label for="modal_remarks" class="block text-xs font-semibold text-slate-400 mb-1">
                    Internal Payment Verification Remarks (Optional)
                </label>
                <input type="text" id="modal_remarks" name="remarks" placeholder="e.g. Verified via GCash / Bank reference" class="w-full px-3 py-2 rounded-xl border border-slate-800 bg-slate-950 text-xs text-slate-300">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeApprovePaymentModal()" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition-all shadow-md shadow-emerald-950 cursor-pointer flex items-center gap-1.5">
                    <i class="fa-solid fa-check"></i> Approve & Save Instructions
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openApprovePaymentModal(actionUrl, renterName, unitName, amount, ref, existingCode, existingInstructions) {
    const modal = document.getElementById('approvePaymentModal');
    const form = document.getElementById('approvePaymentForm');
    if (!modal || !form) return;

    form.action = actionUrl;
    document.getElementById('modalRenterUnit').textContent = renterName + ' • ' + unitName;
    document.getElementById('modalAmount').textContent = '₱' + amount;
    
    // Set default or existing values
    const codeInput = document.getElementById('modal_unit_code');
    const instructionsInput = document.getElementById('modal_access_instructions');
    
    if (codeInput) {
        codeInput.value = existingCode || '';
    }
    if (instructionsInput) {
        instructionsInput.value = existingInstructions || '';
    }

    modal.style.setProperty('display', 'flex', 'important');
    document.body.style.overflow = 'hidden';
    setTimeout(() => { if (codeInput) codeInput.focus(); }, 100);
}

function closeApprovePaymentModal() {
    const modal = document.getElementById('approvePaymentModal');
    if (modal) {
        modal.style.setProperty('display', 'none', 'important');
        document.body.style.overflow = '';
    }
}

function confirmRejectPayment(form) {
    const reason = prompt("Enter remarks for rejecting this payment proof (optional):", "Receipt image is illegible or amount doesn't match.");
    if (reason === null) {
        return false;
    }
    form.querySelector('input[name="remarks"]').value = reason;
    return true;
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeApprovePaymentModal();
});
</script>
@endsection

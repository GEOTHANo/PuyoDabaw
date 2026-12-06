{{-- Renter check-out modal: confirms the stay is over and captures where the
     refundable security deposit should be sent back to. --}}
<div id="renterCheckoutModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" style="display:none !important;">
    <div class="relative bg-white border border-[#E3E9E5] rounded-3xl shadow-2xl p-6 sm:p-8 max-w-lg w-full mx-auto animate-fade-in text-left max-h-[92vh] overflow-y-auto">

        <div class="flex items-start justify-between gap-3 mb-5">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-[#52796F]/10 text-[#52796F] flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-sign-out-alt"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-[#26332F] tracking-tight">Confirm Check-Out</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tell us where to return your security deposit.</p>
                </div>
            </div>
            <button type="button" onclick="closeRenterCheckoutModal()" class="text-slate-400 hover:text-[#26332F] p-1 rounded-lg hover:bg-[#F5F7F5]">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="renterCheckoutForm" method="POST" action="" class="space-y-4">
            @csrf

            <div class="p-4 rounded-2xl bg-[#F5F7F5] border border-[#E3E9E5] space-y-1.5">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500">Refundable security deposit</span>
                    <span class="font-extrabold text-[#26332F] text-sm">₱{{ number_format($booking->security_deposit, 2) }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500">Property</span>
                    <span class="font-semibold text-[#26332F]">{{ $booking->unit->unit_name }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500">Check-out date</span>
                    <span class="font-semibold text-[#26332F]">{{ $booking->check_out_date->format('M j, Y') }}</span>
                </div>
                @if($booking->hasCheckedOut())
                    <div class="flex items-center justify-between text-xs pt-1.5 border-t border-[#E3E9E5]">
                        <span class="text-slate-500">Last confirmed</span>
                        <span class="font-semibold text-[#52796F]">{{ $booking->checkout_confirmed_at->format('M j, Y g:i A') }}</span>
                    </div>
                @endif
            </div>

            <label class="flex items-start gap-2.5 p-3.5 rounded-2xl border border-[#E3E9E5] bg-white cursor-pointer hover:border-[#84A98C] transition-colors">
                <input type="checkbox" id="checkout_confirmed" name="confirmed" value="1" required @checked($booking->hasCheckedOut())
                       class="mt-0.5 w-4 h-4 rounded border-[#C9D6CE] text-[#52796F] focus:ring-2 focus:ring-[#52796F]/30 focus:outline-hidden">
                <span class="text-xs text-slate-700 leading-relaxed">
                    <strong class="text-[#26332F]">I have checked out of the unit.</strong>
                    I have returned the keys and left the property in good condition.
                </span>
            </label>

            <div>
                <label for="refund_method" class="block text-xs font-semibold text-[#26332F] mb-1">Where should we send the refund? *</label>
                <select id="refund_method" name="refund_method" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#E3E9E5] bg-white text-xs text-[#26332F] focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">
                    <option value="">Select a refund destination</option>
                    <option value="gcash" @selected(old('refund_method', $booking->refund_method) === 'gcash')>GCash</option>
                    <option value="maya" @selected(old('refund_method', $booking->refund_method) === 'maya')>Maya</option>
                    <option value="bank" @selected(old('refund_method', $booking->refund_method) === 'bank')>Bank Transfer</option>
                </select>
            </div>

            <div>
                <label for="refund_account_name" class="block text-xs font-semibold text-[#26332F] mb-1">Account Name *</label>
                <input type="text" id="refund_account_name" name="refund_account_name" required maxlength="150"
                       value="{{ old('refund_account_name', $booking->refund_account_name) }}"
                       placeholder="Name registered to the account"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">
            </div>

            <div>
                <label for="refund_account_number" class="block text-xs font-semibold text-[#26332F] mb-1">Account Number / Mobile Number *</label>
                <input type="text" id="refund_account_number" name="refund_account_number" required maxlength="50"
                       value="{{ old('refund_account_number', $booking->refund_account_number) }}"
                       placeholder="e.g. 0917 123 4567"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] font-mono focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">
                <span class="text-[10px] text-slate-400 mt-0.5 block">Double-check this number. The deposit is returned to the account you confirm here.</span>
            </div>

            <div>
                <label for="refund_notes" class="block text-xs font-semibold text-[#26332F] mb-1">Notes (Optional)</label>
                <textarea id="refund_notes" name="refund_notes" rows="2" maxlength="500"
                          placeholder="e.g. Left keys with the neighbour."
                          class="w-full px-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">{{ old('refund_notes', $booking->refund_notes) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#E3E9E5]">
                <button type="button" onclick="closeRenterCheckoutModal()" class="px-4 py-2.5 rounded-xl bg-[#F5F7F5] hover:bg-[#E3E9E5] text-slate-600 text-xs font-semibold transition-colors cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold transition-all shadow-xs hover:shadow-md cursor-pointer flex items-center gap-1.5">
                    <i class="fa-solid fa-paper-plane"></i> Confirm Check-Out
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openRenterCheckoutModal(actionUrl) {
    const modal = document.getElementById('renterCheckoutModal');
    const formEl = document.getElementById('renterCheckoutForm');
    if (!modal || !formEl) return;

    formEl.action = actionUrl;

    modal.style.setProperty('display', 'flex', 'important');
    document.body.style.overflow = 'hidden';
    setTimeout(() => { document.getElementById('refund_method').focus(); }, 100);
}

function closeRenterCheckoutModal() {
    const modal = document.getElementById('renterCheckoutModal');
    if (modal) {
        modal.style.setProperty('display', 'none', 'important');
        document.body.style.overflow = '';
    }
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeRenterCheckoutModal();
});
</script>

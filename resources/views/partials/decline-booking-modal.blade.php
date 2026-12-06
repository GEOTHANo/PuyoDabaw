<div id="declineBookingModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm" style="display:none !important;">
    <div class="relative bg-slate-900 border border-rose-800/60 rounded-2xl shadow-2xl p-6 sm:p-7 max-w-md w-full mx-auto animate-fade-in text-left">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-950/70 border border-rose-800 flex items-center justify-center text-rose-400 shrink-0">
                    <i class="fa-solid fa-ban text-lg"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-white tracking-tight">Decline Reservation Request</h3>
                    <p class="text-xs text-slate-400 mt-0.5">The renter will be notified by email that the request was declined.</p>
                </div>
            </div>
            <button type="button" onclick="closeDeclineBookingModal()" class="text-slate-400 hover:text-white p-1 rounded-lg hover:bg-slate-800">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="declineBookingForm" method="POST" action="" class="space-y-4">
            @csrf
            <div>
                <label for="decline_remarks" class="block text-xs font-semibold text-slate-400 mb-1">
                    Remarks / Reason (Optional)
                </label>
                <textarea id="decline_remarks" name="remarks" rows="3" placeholder="e.g. Dates unavailable or maintenance scheduled." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden"></textarea>
                <span class="text-[10px] text-slate-400 mt-1 block">This reason may be shared with the renter in the notification.</span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                <button type="button" onclick="closeDeclineBookingModal()" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-700 hover:bg-rose-600 text-white text-xs font-bold transition-all shadow-md shadow-rose-950 cursor-pointer flex items-center gap-1.5">
                    <i class="fa-solid fa-ban"></i> Decline Booking
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openDeclineBookingModal(form) {
    const modal = document.getElementById('declineBookingModal');
    const formEl = document.getElementById('declineBookingForm');
    if (!modal || !formEl || !form) return;

    formEl.action = form.action;
    document.getElementById('decline_remarks').value = '';

    modal.style.setProperty('display', 'flex', 'important');
    document.body.style.overflow = 'hidden';
    setTimeout(() => { document.getElementById('decline_remarks').focus(); }, 100);
}

function closeDeclineBookingModal() {
    const modal = document.getElementById('declineBookingModal');
    if (modal) {
        modal.style.setProperty('display', 'none', 'important');
        document.body.style.overflow = '';
    }
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDeclineBookingModal();
});
</script>

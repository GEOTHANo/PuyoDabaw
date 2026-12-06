@extends('layouts.app')

@section('title', 'Check Reservation | Puyo Dabaw')

@section('content')
<div class="relative min-h-[calc(100vh-14rem)] flex flex-col justify-center items-center px-4 py-8 sm:py-12">
    <!-- Subtle ambient backdrop glow -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-[#52796F]/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="w-full max-w-[420px]">
        
        <!-- Pleasing Compact Card -->
        <div class="bg-white rounded-2xl border border-[#E3E9E5] shadow-[0_4px_24px_rgba(38,51,47,0.06)] p-6 sm:p-7 transition-all">
            
            <!-- Header -->
            <div class="text-center mb-5">
                <div class="w-11 h-11 rounded-xl bg-[#52796F]/10 text-[#52796F] flex items-center justify-center text-lg mx-auto mb-2.5 border border-[#52796F]/15 shadow-2xs">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h1 class="text-xl font-extrabold text-[#26332F] tracking-tight">Lookup Reservation</h1>
                <p class="text-xs text-slate-500 mt-1 max-w-xs mx-auto leading-relaxed">Enter your reservation reference and 6-digit access code sent to your email.</p>
            </div>

            <!-- Verification Form -->
            <form method="POST" action="{{ route('bookings.access.verify') }}" class="space-y-3.5">
                @csrf

                <div>
                    <label for="booking-reference" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Booking Reference
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-hashtag text-xs"></i>
                        </div>
                        <input type="text" id="booking-reference" name="booking_reference" required 
                               value="{{ old('booking_reference', $reference) }}" 
                               placeholder="e.g. BK-ABC12345" 
                               class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs font-mono uppercase text-[#26332F] placeholder:text-slate-400 placeholder:font-sans placeholder:normal-case focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 outline-hidden transition-all shadow-2xs">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="access-code" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600">
                            6-Digit Access Code
                        </label>
                        <span class="text-[10px] text-slate-400">Check inbox / spam</span>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-lock text-xs"></i>
                        </div>
                        <input type="text" id="access-code" name="access_code" required maxlength="6" 
                               placeholder="123456" 
                               class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-sm font-mono tracking-widest text-[#26332F] placeholder:tracking-normal placeholder:font-sans placeholder:text-xs placeholder:text-slate-400 focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 outline-hidden transition-all shadow-2xs">
                    </div>
                </div>

                <button type="submit" id="access-verify-btn" class="w-full py-2.5 px-4 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white font-bold text-xs shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-2 active:scale-[0.99] mt-1">
                    <i class="fa-solid fa-arrow-right-to-bracket text-xs"></i>
                    <span>Access Reservation</span>
                </button>
            </form>

            <!-- Scan Quick Access QR -->
            <div class="my-4 flex items-center gap-3">
                <span class="h-px flex-1 bg-[#E3E9E5]"></span>
                <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">or</span>
                <span class="h-px flex-1 bg-[#E3E9E5]"></span>
            </div>

            <button type="button" id="scan-qr-btn" class="w-full py-2.5 px-4 rounded-xl border border-[#52796F]/25 bg-[#52796F]/5 hover:bg-[#52796F]/10 text-[#52796F] font-semibold text-xs transition-all cursor-pointer flex items-center justify-center gap-2 active:scale-[0.99]">
                <i class="fa-solid fa-qrcode text-xs"></i>
                <span>Scan QR to Log In</span>
            </button>

            <!-- Compact Resend Code Section -->
            <div class="mt-4 pt-3.5 border-t border-[#E3E9E5] text-center">
                <form method="POST" action="{{ route('bookings.access.resend') }}" class="inline-flex items-center justify-center flex-wrap gap-1.5 text-xs text-slate-500">
                    @csrf
                    <input type="hidden" name="booking_reference" value="{{ old('booking_reference', $reference) }}">
                    <span>Didn't receive your code?</span>
                    <button type="submit" class="font-bold text-[#52796F] hover:text-[#416259] hover:underline cursor-pointer inline-flex items-center gap-1 transition-colors">
                        <span>Resend by email</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </button>
                </form>
            </div>

            <!-- Quick Access QR Hint -->
            <div class="mt-3.5 p-2.5 rounded-xl bg-[#52796F]/5 border border-[#52796F]/15 flex items-start gap-2.5 text-left">
                <i class="fa-solid fa-circle-info text-[#52796F] text-xs mt-0.5 shrink-0"></i>
                <p class="text-[11px] text-slate-600 leading-snug">
                    Saved your <strong class="text-[#26332F]">Quick Access QR</strong>? Tap <strong class="text-[#26332F]">Scan QR to Log In</strong> above to access your booking instantly.
                </p>
            </div>

        </div>

    </div>

</div>

<!-- QR Scanner Modal -->
<div id="scan-qr-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl w-full max-w-sm overflow-hidden shadow-2xl border border-[#E3E9E5]">
        <div class="flex items-center justify-between px-4 py-3.5 border-b border-[#E3E9E5]">
            <h3 class="text-xs font-bold text-[#26332F] flex items-center gap-2">
                <i class="fa-solid fa-qrcode text-[#52796F]"></i> Scan Quick Access QR
            </h3>
            <button type="button" id="close-qr-modal" aria-label="Close scanner" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div class="p-4">
            <div id="qr-reader" class="rounded-xl overflow-hidden bg-black/90 min-h-[220px]"></div>

            <p id="qr-scan-status" class="text-[11px] text-slate-500 mt-2.5 text-center">Point your camera at the reservation's Quick Access QR code.</p>

            <div class="mt-3.5 pt-3 border-t border-[#E3E9E5]">
                <label for="qr-file-input" class="block text-[11px] font-semibold text-slate-600 mb-1">No camera? Upload a screenshot of the QR code:</label>
                <input type="file" id="qr-file-input" accept="image/*" class="w-full text-xs text-slate-600 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#52796F]/10 file:text-[#52796F] hover:file:bg-[#52796F]/20 cursor-pointer">
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    #qr-reader { position: relative; }
    #qr-reader video { width: 100% !important; height: auto !important; display: block; border-radius: 0.75rem; }
    #qr-reader img { border-radius: 0.75rem; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('scan-qr-modal');
    const openBtn = document.getElementById('scan-qr-btn');
    const closeBtn = document.getElementById('close-qr-modal');
    const statusEl = document.getElementById('qr-scan-status');
    const fileInput = document.getElementById('qr-file-input');
    const readerId = 'qr-reader';

    if (!modal || !openBtn) return;

    let scanner = null;
    let running = false;
    let navigating = false;

    function setStatus(message, isError) {
        statusEl.textContent = message;
        statusEl.className = 'text-[11px] mt-2.5 text-center ' + (isError ? 'text-rose-500 font-semibold' : 'text-slate-500');
    }

    function handleResult(decodedText) {
        if (navigating) return;

        const text = (decodedText || '').trim();
        let target = null;

        // Accept any QR that contains our quick-access path, regardless of the host
        // it was generated on (e.g. localhost vs 127.0.0.1), and rebuild it on the
        // current origin so the login always resolves here.
        const match = text.match(/\/booking-access\/qr\/([A-Za-z0-9._-]+)/);
        if (match) {
            target = window.location.origin + '/booking-access/qr/' + match[1];
        }

        if (target) {
            navigating = true;
            setStatus('QR recognised! Opening your reservation...', false);
            stopScanner().finally(function () {
                window.location.href = target;
            });
        } else {
            setStatus('That QR code is not a valid Puyo Dabaw reservation code. Please try again.', true);
        }
    }

    async function startScanner() {
        if (typeof Html5Qrcode === 'undefined') {
            setStatus('QR scanner failed to load. Please check your connection and try again.', true);
            return;
        }

        if (!scanner) {
            scanner = new Html5Qrcode(readerId, { verbose: false });
        }

        try {
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                handleResult,
                function () { /* ignored per-frame decode errors */ }
            );
            running = true;
        } catch (err) {
            setStatus('Unable to access the camera. You can upload a QR screenshot below instead.', true);
        }
    }

    async function stopScanner() {
        if (scanner && running) {
            try {
                await scanner.stop();
                await scanner.clear();
            } catch (e) {
                // Ignore stop/clear errors.
            }
            running = false;
        }
    }

    openBtn.addEventListener('click', function () {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setStatus("Point your camera at the reservation's Quick Access QR code.", false);
        startScanner();
    });

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        navigating = false;
        stopScanner();
        fileInput.value = '';
    }

    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });

    fileInput.addEventListener('change', async function () {
        if (!fileInput.files || !fileInput.files.length) return;

        if (typeof Html5Qrcode === 'undefined') {
            setStatus('QR scanner failed to load. Please check your connection and try again.', true);
            return;
        }

        // File scanning must not run while the camera is active.
        if (running) {
            await stopScanner();
        }

        if (!scanner) {
            scanner = new Html5Qrcode(readerId, { verbose: false });
        }

        setStatus('Reading the QR code from your image...', false);

        try {
            const decoded = await scanner.scanFile(fileInput.files[0], false);
            handleResult(decoded);
        } catch (e) {
            setStatus('Could not read a QR code from that image. Please upload a clearer screenshot (PNG or JPG).', true);
        }
    });
});
</script>
@endpush

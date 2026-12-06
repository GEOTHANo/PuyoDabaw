@extends('layouts.app')

@section('title', 'Account Recovery | Puyo Dabaw')

@section('content')
<div class="relative min-h-[calc(100vh-14rem)] flex flex-col justify-center items-center px-4 py-8 sm:py-12">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-[#52796F]/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="w-full max-w-[520px]">
        <div class="bg-white rounded-2xl border border-[#E3E9E5] shadow-[0_4px_24px_rgba(38,51,47,0.06)] p-6 sm:p-7">
            <div class="text-center mb-5">
                <div class="w-12 h-12 rounded-full bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-lock text-lg"></i>
                </div>
                <h1 class="text-xl font-extrabold text-[#26332F] tracking-tight">Locked Account Recovery</h1>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    If your host account locked after repeated failed sign-ins, send a message to the superadmin here.
                    You will chat under a private alias so your account details stay protected.
                </p>
            </div>

            <form method="POST" action="{{ route('locked.support.start') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Locked Account Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-regular fa-envelope text-xs"></i>
                        </div>
                        <input type="email" id="email" name="email" required
                               value="{{ old('email', session('locked_email')) }}"
                               placeholder="manager@example.com"
                               class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] placeholder:text-slate-400 focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 outline-hidden transition-all shadow-2xs">
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Must match the email of a currently locked host manager account.</p>
                </div>

                <div>
                    <label for="message" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Message to Superadmin
                    </label>
                    <textarea id="message" name="message" required rows="4" maxlength="2000"
                              placeholder="Tell the superadmin why you need the account unlocked. Include your registered name and business name."
                              class="w-full rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] placeholder:text-slate-400 focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 outline-hidden transition-all shadow-2xs p-3 resize-none">{{ old('message') }}</textarea>
                </div>

                <div>
                    <label for="proof" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Proof of Identity <span class="text-slate-400 normal-case font-medium">(optional, but speeds up verification)</span>
                    </label>
                    <input type="file" id="proof" name="proof" accept=".pdf,.jpg,.jpeg,.png,.webp"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#52796F]/10 file:text-[#52796F] hover:file:bg-[#52796F]/20 cursor-pointer">
                    <p class="text-[10px] text-slate-400 mt-1">Upload a valid ID or business permit (PDF or image, max 10 MB).</p>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white font-bold text-xs shadow-xs hover:shadow-sm transition-all cursor-pointer flex items-center justify-center gap-2 active:scale-[0.99]">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                    <span>Start Recovery Chat</span>
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-[#E3E9E5] text-center">
                <a href="{{ route('login') }}" class="text-xs font-bold text-[#52796F] hover:text-[#416259] hover:underline inline-flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Back to sign in</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

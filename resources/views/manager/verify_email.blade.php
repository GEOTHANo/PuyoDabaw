@extends('layouts.portal')

@section('title', 'Verify Email | Puyo Dabaw')
@section('header_title', 'Email Verification')

@section('content')
<div class="max-w-md mx-auto">

    <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 sm:p-8 text-center space-y-5">

        <div class="w-14 h-14 mx-auto rounded-2xl bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center text-2xl text-[#84A98C]">
            <i class="fa-solid fa-envelope-circle-check"></i>
        </div>

        <div>
            <h2 class="text-lg font-bold text-white">Verify your email address</h2>
            <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                We sent a 6-digit verification code to
                <span class="font-bold text-slate-200">{{ $maskedEmail }}</span>.
                Enter it below to confirm your email is legitimate.
            </p>
        </div>

        <form method="POST" action="{{ route('verify.email.check') }}" class="space-y-4 text-left">
            @csrf
            <div>
                <label for="code" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Verification Code</label>
                <input
                    id="code"
                    name="code"
                    type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    maxlength="6"
                    pattern="[0-9]{6}"
                    required
                    autofocus
                    value="{{ old('code') }}"
                    class="w-full px-4 py-3 rounded-xl border border-slate-700 bg-slate-950 text-center text-xl font-mono tracking-[0.5em] text-white focus:ring-2 focus:ring-[#52796F] focus:outline-hidden"
                    placeholder="000000"
                >
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#52796F] hover:bg-[#44655C] text-white font-bold text-sm shadow-md transition-all cursor-pointer">
                Verify Email
            </button>
        </form>

        <form method="POST" action="{{ route('verify.email.resend') }}">
            @csrf
            <button type="submit" class="text-xs text-slate-400 hover:text-white underline underline-offset-4 transition-colors cursor-pointer">
                Didn't get the code? Resend it
            </button>
        </form>

        <p class="text-[11px] text-slate-500 leading-relaxed">
            The code expires in {{ \App\Services\EmailVerificationService::EXPIRY_MINUTES }} minutes.
            Portal tools stay locked until your email is verified <em>and</em> the superadmin approves your account.
        </p>

    </div>

</div>
@endsection

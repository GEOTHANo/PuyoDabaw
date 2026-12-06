@extends('layouts.app')

@section('title', 'Sign in | Puyo Dabaw')

@section('content')
<div class="relative min-h-[calc(100vh-14rem)] flex flex-col justify-center items-center px-3 sm:px-6 py-8 sm:py-12 overflow-hidden">
    <!-- Subtle ambient backdrop glows -->
    <div class="absolute top-1/4 left-1/4 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-[#52796F]/12 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="absolute bottom-1/4 right-1/4 translate-x-1/2 translate-y-1/2 w-80 h-80 bg-[#84A98C]/15 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="w-full max-w-[440px] md:max-w-[880px]">

        <!-- Main Auth Card -->
        <div class="bg-white rounded-3xl border border-[#E3E9E5] shadow-[0_24px_70px_-24px_rgba(38,51,47,0.18)] overflow-hidden grid grid-cols-1 md:grid-cols-12">

            <!-- Left Brand Showcase (Desktop) -->
            <div class="hidden md:flex md:col-span-5 relative bg-gradient-to-br from-[#26332F] via-[#26332F] to-[#1a2421] text-white p-8 flex-col justify-between overflow-hidden">
                <div class="absolute -top-20 -right-20 w-56 h-56 rounded-full bg-[#52796F]/25 blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-24 -left-16 w-56 h-56 rounded-full bg-[#84A98C]/15 blur-2xl pointer-events-none"></div>

                <div class="relative">
                    <a href="{{ route('home') }}" class="group inline-flex items-center gap-3 mb-7">
                        <div class="w-11 h-11 rounded-2xl bg-white flex items-center justify-center p-1.5 shadow-md transition-transform duration-300 ease-out group-hover:scale-105 group-hover:-rotate-2">
                            <img src="{{ asset('images/puyo-dabaw-logo.png') }}" alt="Puyo Dabaw logo" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <span class="text-xl font-extrabold tracking-tight text-white">Puyo<span class="text-[#84A98C] ml-1">Dabaw</span></span>
                            <span class="block text-[10px] font-bold uppercase tracking-widest text-[#AFC9B3]">Management Portal</span>
                        </div>
                    </a>

                    <h2 class="text-2xl font-extrabold tracking-tight leading-snug text-white">
                        Manage stays across Davao with confidence.
                    </h2>
                    <p class="text-xs text-slate-300 mt-2.5 leading-relaxed">
                        Sign in to approve bookings, verify QR payments, and coordinate with guests in real time.
                    </p>
                </div>

                <div class="relative space-y-2.5 my-6">
                    <div class="smooth-hover flex items-center gap-3 p-3 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-[#84A98C]/40 hover:translate-x-1">
                        <div class="w-8 h-8 rounded-xl bg-[#52796F]/30 text-[#84A98C] flex items-center justify-center shrink-0 text-xs">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">QR Payment Verification</div>
                            <div class="text-[11px] text-slate-300/80">GCash, Maya &amp; bank transfer tracking</div>
                        </div>
                    </div>

                    <div class="smooth-hover flex items-center gap-3 p-3 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-[#84A98C]/40 hover:translate-x-1">
                        <div class="w-8 h-8 rounded-xl bg-[#52796F]/30 text-[#84A98C] flex items-center justify-center shrink-0 text-xs">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Live Availability Calendar</div>
                            <div class="text-[11px] text-slate-300/80">Prevent double bookings effortlessly</div>
                        </div>
                    </div>

                    <div class="smooth-hover flex items-center gap-3 p-3 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 hover:border-[#84A98C]/40 hover:translate-x-1">
                        <div class="w-8 h-8 rounded-xl bg-[#52796F]/30 text-[#84A98C] flex items-center justify-center shrink-0 text-xs">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Verified Host Ecosystem</div>
                            <div class="text-[11px] text-slate-300/80">Protected credentials &amp; audit logs</div>
                        </div>
                    </div>
                </div>

                <div class="relative pt-4 border-t border-white/10">
                    <a href="{{ route('home') }}" class="group inline-flex items-center gap-2 text-xs font-semibold text-[#AFC9B3] hover:text-white transition-colors duration-300">
                        <i class="fa-solid fa-arrow-left text-[10px] transition-transform duration-300 ease-out group-hover:-translate-x-1"></i>
                        <span>Back to public listings</span>
                    </a>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="md:col-span-7 p-6 sm:p-8 lg:p-10 flex flex-col justify-center">

                <!-- Header -->
                <div class="text-center md:text-left mb-6">
                    <a href="{{ route('home') }}" class="md:hidden inline-block transition-transform duration-300 ease-out hover:scale-105 mb-3">
                        <div class="w-12 h-12 rounded-2xl bg-[#F5F7F5] border border-[#E3E9E5] p-1.5 mx-auto shadow-2xs flex items-center justify-center">
                            <img src="{{ asset('images/puyo-dabaw-logo.png') }}" alt="Puyo Dabaw logo" class="w-full h-full object-contain">
                        </div>
                    </a>
                    <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EBF1EE] text-[#52796F] text-[10px] font-bold uppercase tracking-wider mb-2.5">
                        <i class="fa-solid fa-key text-[9px]"></i> Secure Sign In
                    </span>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-[#26332F] tracking-tight">Welcome Back</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Sign in to your host manager or administrator portal</p>
                </div>

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Email Address
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-[#52796F] transition-colors duration-300">
                                <i class="fa-regular fa-envelope text-xs sm:text-sm"></i>
                            </div>
                            <input type="email" id="email" name="email" required autofocus
                                   value="{{ old('email') }}"
                                   placeholder="name@company.com"
                                   class="w-full pl-10 pr-3.5 py-2.5 sm:py-3 rounded-xl border border-[#E3E9E5] hover:border-[#84A98C] text-xs sm:text-sm text-[#26332F] placeholder:text-slate-400 focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 outline-hidden transition-all duration-300 ease-out shadow-2xs">
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600">
                                Password
                            </label>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-[#52796F] transition-colors duration-300">
                                <i class="fa-solid fa-lock text-xs sm:text-sm"></i>
                            </div>
                            <input type="password" id="password" name="password" required
                                   placeholder="••••••••"
                                   class="w-full pl-10 pr-10 py-2.5 sm:py-3 rounded-xl border border-[#E3E9E5] hover:border-[#84A98C] text-xs sm:text-sm text-[#26332F] placeholder:text-slate-400 focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 outline-hidden transition-all duration-300 ease-out shadow-2xs">
                            <button type="button" id="toggle-password" aria-label="Toggle password visibility"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#52796F] cursor-pointer transition-colors duration-300">
                                <i class="fa-regular fa-eye text-xs sm:text-sm" id="toggle-password-icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600 hover:text-[#26332F] select-none transition-colors duration-200">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#52796F] border-slate-300 focus:ring-[#52796F]/20 cursor-pointer">
                            <span class="text-xs font-medium">Remember this device</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="login-submit-btn" class="group w-full py-3 px-4 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white font-bold text-xs sm:text-sm shadow-sm hover:shadow-lg hover:shadow-[#52796F]/25 hover:-translate-y-0.5 transition-all duration-300 ease-out cursor-pointer flex items-center justify-center gap-2 active:scale-[0.98] mt-1">
                        <i class="fa-solid fa-arrow-right-to-bracket text-xs transition-transform duration-300 ease-out group-hover:translate-x-0.5"></i>
                        <span>Sign In</span>
                    </button>
                </form>

                <!-- Register as Host Section -->
                <div class="mt-6 pt-5 border-t border-[#E3E9E5]">
                    <div class="text-center">
                        <span class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Want to list your property?</span>
                        <a href="{{ route('register.manager') }}"
                           class="group mt-2.5 w-full inline-flex items-center justify-center gap-2 py-2.5 sm:py-3 px-4 rounded-xl bg-white border border-[#52796F]/40 text-[#52796F] hover:bg-[#52796F] hover:border-[#52796F] hover:text-white font-bold text-xs sm:text-sm shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 ease-out cursor-pointer active:scale-[0.98]">
                            <i class="fa-solid fa-user-plus text-xs transition-transform duration-300 ease-out group-hover:scale-110"></i>
                            <span>Register as Host</span>
                        </a>
                    </div>
                </div>

                <!-- Renter & Recovery Links -->
                <div class="mt-5 pt-4 border-t border-[#E3E9E5]/80 space-y-2.5 text-center">
                    <p class="text-xs text-slate-500">
                        Are you a guest looking for your stay?
                        <a href="{{ route('bookings.access') }}" class="group font-bold text-[#52796F] hover:text-[#416259] hover:underline inline-flex items-center gap-1 ml-0.5 transition-colors duration-300">
                            <span>Check Reservation</span>
                            <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-300 ease-out group-hover:translate-x-0.5"></i>
                        </a>
                    </p>

                    <div>
                        <a href="{{ route('locked.support.form') }}" class="text-[11px] font-semibold text-slate-500 hover:text-[#52796F] hover:underline inline-flex items-center gap-1.5 transition-colors duration-300">
                            <i class="fa-solid fa-lock text-[10px]"></i>
                            <span>Account locked? Start account recovery</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('toggle-password');
    const pwdInput = document.getElementById('password');
    const icon = document.getElementById('toggle-password-icon');

    if (toggleBtn && pwdInput && icon) {
        toggleBtn.addEventListener('click', function () {
            const isPassword = pwdInput.type === 'password';
            pwdInput.type = isPassword ? 'text' : 'password';
            icon.className = isPassword ? 'fa-regular fa-eye-slash text-xs sm:text-sm' : 'fa-regular fa-eye text-xs sm:text-sm';
        });
    }
});
</script>
@endsection

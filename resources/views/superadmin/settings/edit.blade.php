@extends('layouts.portal')

@section('title', 'User Settings | Superadmin')
@section('header_title', 'Admin User Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Account Header Card -->
    <div class="group smooth-hover-lift bg-slate-900/60 rounded-2xl border border-slate-800 hover:border-slate-700 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center text-xl font-extrabold text-[#84A98C] shrink-0 transition-transform duration-300 ease-out group-hover:scale-105">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-bold text-white truncate">{{ $user->name }}</h1>
                <p class="text-xs text-slate-400 truncate mt-0.5">{{ $user->email }}</p>
                <p class="text-[11px] text-slate-500 mt-1">Member since {{ $user->created_at?->format('M d, Y') ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#52796F]/20 text-[#84A98C] border border-[#52796F]/40">
                <i class="fa-solid fa-shield-halved mr-1"></i> {{ ucfirst($user->role) }}
            </span>
            <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border {{ $user->status === 'active' ? 'bg-emerald-950 text-emerald-400 border-emerald-800' : 'bg-rose-950 text-rose-400 border-rose-800' }}">
                <i class="fa-solid fa-circle text-[7px] mr-1"></i> {{ ucfirst($user->status) }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Account Profile & Role Specifications -->
        <form method="POST" action="{{ route('superadmin.settings.update') }}" class="smooth-hover-lift bg-slate-900/60 rounded-2xl border border-slate-800 hover:border-slate-700 p-5 sm:p-6 space-y-5 shadow-sm flex flex-col">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-white">Account Specifications</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Update administrator name, email, role, and status.</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-[#84A98C]/15 text-[#84A98C] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-user-gear"></i>
                </div>
            </div>

            <div class="space-y-4 flex-1">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-300 mb-1.5">Display Name <span class="text-rose-400">*</span></label>
                    <input type="text" id="name" name="name" required value="{{ old('name', $user->name) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 hover:border-slate-600 bg-slate-950 text-xs sm:text-sm text-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/30 focus:outline-hidden transition-all duration-300 ease-out">
                    @error('name')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">Login Email <span class="text-rose-400">*</span></label>
                    <input type="email" id="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 hover:border-slate-600 bg-slate-950 text-xs sm:text-sm text-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/30 focus:outline-hidden transition-all duration-300 ease-out">
                    @error('email')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="role" class="block text-xs font-semibold text-slate-300 mb-1.5">Account Role <span class="text-rose-400">*</span></label>
                        <select id="role" name="role" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 hover:border-slate-600 bg-slate-950 text-xs sm:text-sm text-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/30 focus:outline-hidden transition-all duration-300 ease-out">
                            <option value="superadmin" {{ old('role', $user->role) === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                            <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>Host Manager</option>
                        </select>
                        @error('role')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-semibold text-slate-300 mb-1.5">Account Status <span class="text-rose-400">*</span></label>
                        <select id="status" name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 hover:border-slate-600 bg-slate-950 text-xs sm:text-sm text-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/30 focus:outline-hidden transition-all duration-300 ease-out">
                            <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                        @error('status')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
                    </div>
                </div>

                @if($otherActiveSuperadminsCount === 0)
                    <div class="p-3 rounded-xl bg-amber-950/30 border border-amber-800/60 text-[11px] text-amber-300 leading-relaxed flex items-start gap-2">
                        <i class="fa-solid fa-circle-info text-amber-400 mt-0.5 shrink-0"></i>
                        <span>This is currently the only active Superadmin account. Role demotion and deactivation are blocked to prevent locking out the admin portal.</span>
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 ease-out cursor-pointer active:scale-[0.98]">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Account Settings
                </button>
            </div>
        </form>

        <!-- Security & Password Update -->
        <form method="POST" action="{{ route('superadmin.settings.password') }}" class="smooth-hover-lift bg-slate-900/60 rounded-2xl border border-slate-800 hover:border-slate-700 p-5 sm:p-6 space-y-5 shadow-sm flex flex-col">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-white">Change Password</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Keep your administrator credentials secure.</p>
                </div>
                <div class="w-9 h-9 rounded-xl bg-emerald-400/15 text-emerald-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-key"></i>
                </div>
            </div>

            <div class="space-y-4 flex-1">
                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-300 mb-1.5">Current Password <span class="text-rose-400">*</span></label>
                    <div class="relative">
                        <input type="password" id="current_password" name="current_password" required autocomplete="current-password" placeholder="Enter current password" class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-700 hover:border-slate-600 bg-slate-950 text-xs sm:text-sm text-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/30 focus:outline-hidden transition-all duration-300 ease-out">
                        <button type="button" data-password-toggle="current_password" aria-label="Toggle current password visibility" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-white cursor-pointer transition-colors">
                            <i class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                    @error('current_password')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label for="new_password" class="block text-xs font-semibold text-slate-300 mb-1.5">New Password <span class="text-rose-400">*</span></label>
                    <div class="relative">
                        <input type="password" id="new_password" name="password" required autocomplete="new-password" placeholder="Minimum 8 characters" class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-700 hover:border-slate-600 bg-slate-950 text-xs sm:text-sm text-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/30 focus:outline-hidden transition-all duration-300 ease-out">
                        <button type="button" data-password-toggle="new_password" aria-label="Toggle new password visibility" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-white cursor-pointer transition-colors">
                            <i class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                    @error('password')<span class="text-[11px] text-rose-400 mt-1 block">{{ $message }}</span>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 mb-1.5">Confirm New Password <span class="text-rose-400">*</span></label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat new password" class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-700 hover:border-slate-600 bg-slate-950 text-xs sm:text-sm text-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/30 focus:outline-hidden transition-all duration-300 ease-out">
                        <button type="button" data-password-toggle="password_confirmation" aria-label="Toggle confirm password visibility" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-white cursor-pointer transition-colors">
                            <i class="fa-regular fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 ease-out cursor-pointer active:scale-[0.98]">
                    <i class="fa-solid fa-lock mr-1.5"></i> Update Password
                </button>
            </div>
        </form>

    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId = button.getAttribute('data-password-toggle');
            const input = document.getElementById(targetId);
            const icon = button.querySelector('i');

            if (!input || !icon) {
                return;
            }

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'fa-regular fa-eye-slash text-xs' : 'fa-regular fa-eye text-xs';
        });
    });
});
</script>
@endpush

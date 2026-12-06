<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Puyo Dabaw</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/puyo-dabaw-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/puyo-dabaw-logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Support safe areas for mobile devices */
        .pb-safe {
            padding-bottom: env(safe-area-inset-bottom, 16px);
        }

        /* Modern subtle scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.6);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(82, 121, 111, 0.4);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(82, 121, 111, 0.7);
        }

        /* HARD-ENFORCED MEDIA QUERIES (Prevents any mobile bleed onto desktop) */
        @media (min-width: 768px) {
            .portal-mobile-only,
            .portal-mobile-bottom-nav,
            #mobileAccountMenu {
                display: none !important;
            }
            .portal-desktop-sidebar {
                display: flex !important;
            }
            .portal-desktop-title {
                display: flex !important;
            }
        }

        @media (max-width: 767px) {
            .portal-desktop-sidebar {
                display: none !important;
            }
            .portal-desktop-title {
                display: none !important;
            }
            .portal-mobile-bottom-nav {
                display: block !important;
            }
        }

        /* Unified Top Bar Height & Alignment (Ensures pixel-perfect alignment between sidebar & main header) */
        .portal-top-bar {
            height: 5rem !important; /* 80px */
            min-height: 5rem !important;
            max-height: 5rem !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 767px) {
            .portal-top-bar {
                height: 4rem !important; /* 64px on mobile */
                min-height: 4rem !important;
                max-height: 4rem !important;
            }
        }
    </style>

    <!-- Tailwind / Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="h-full bg-slate-950 text-slate-100 flex flex-col antialiased selection:bg-[#52796F] selection:text-white">

    <div class="flex h-screen overflow-hidden bg-slate-950">
        
        <!-- ============================================== -->
        <!-- DESKTOP SIDEBAR NAVIGATION (Hidden on mobile)  -->
        <!-- ============================================== -->
        <aside class="portal-desktop-sidebar hidden md:flex w-64 m-3 bg-slate-900 border border-slate-800 rounded-3xl flex-col shrink-0 overflow-hidden shadow-[0_24px_70px_-32px_rgba(0,0,0,0.9)]">
            <!-- Sidebar Header / Logo -->
            <div class="portal-top-bar h-20 shrink-0 flex items-center px-6 border-b border-slate-800 bg-slate-900 gap-3">
                <a href="{{ auth()->user()->isSuperadmin() ? route('superadmin.dashboard') : route('manager.dashboard') }}" class="group flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center p-1 shadow-xs transition-transform duration-300 ease-out group-hover:scale-105">
                        <img src="{{ asset('images/puyo-dabaw-logo.png') }}" alt="Puyo Dabaw logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight text-white">Puyo<span class="text-[#84A98C]">Dabaw</span></span>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-[#84A98C]">
                            {{ auth()->user()->isSuperadmin() ? 'Superadmin Portal' : 'Manager Portal' }}
                        </div>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                @if(auth()->user()->isSuperadmin())
                    <!-- Superadmin Menu -->
                    <div class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Overview</div>
                    <a href="{{ route('superadmin.dashboard') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('superadmin.dashboard') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-chart-pie w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('superadmin.managers.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('superadmin.managers.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-user-tie w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Host Managers</span>
                    </a>
                    <a href="{{ route('superadmin.unit-types.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('superadmin.unit-types.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-tags w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Property Types</span>
                    </a>

                    <div class="px-3 pt-4 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Monitoring</div>
                    <a href="{{ route('superadmin.logs.security') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('superadmin.logs.security') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-shield-halved w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Security Logs</span>
                    </a>
                    <a href="{{ route('superadmin.logs.transactions') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('superadmin.logs.transactions') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-receipt w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Transactions</span>
                    </a>

                    @php
                        $navSupportUnread = \App\Models\SupportMessage::where('sender_type', \App\Models\SupportMessage::SENDER_MANAGER)->whereNull('read_at')->count();
                    @endphp
                    <a href="{{ route('superadmin.support.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('superadmin.support.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-headset w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Support Inbox</span>
                        @if($navSupportUnread > 0)
                            <span class="ml-auto min-w-5 h-5 px-1.5 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $navSupportUnread > 99 ? '99+' : $navSupportUnread }}
                            </span>
                        @endif
                    </a>

                    <div class="px-3 pt-4 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Account</div>
                    <a href="{{ route('superadmin.settings.edit') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('superadmin.settings.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-user-gear w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>User Settings</span>
                    </a>
                @elseif(auth()->user()->isManager())
                    <!-- Manager Menu -->
                    <div class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Host Management</div>
                    <a href="{{ route('manager.dashboard') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('manager.dashboard') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-chart-line w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Host Dashboard</span>
                    </a>
                    <a href="{{ route('manager.calendar.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('manager.calendar.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-calendar-days w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Calendar</span>
                    </a>
                    <a href="{{ route('manager.units.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('manager.units.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-building-user w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>My Properties</span>
                    </a>
                    <a href="{{ route('manager.bookings.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('manager.bookings.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-calendar-check w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Reservations</span>
                    </a>
                    @php
                        $navUnreadMessages = \App\Models\BookingMessage::whereHas('booking.unit', function ($q) {
                            $q->where('manager_id', auth()->id());
                        })->where('sender_type', \App\Models\BookingMessage::SENDER_RENTER)->whereNull('read_at')->count();
                    @endphp
                    <a href="{{ route('manager.chats.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('manager.chats.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-comments w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Chat</span>
                        @if($navUnreadMessages > 0)
                            <span class="ml-auto min-w-5 h-5 px-1.5 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $navUnreadMessages > 99 ? '99+' : $navUnreadMessages }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('manager.payments.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('manager.payments.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-receipt w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Payment Verifications</span>
                    </a>

                    @php
                        $navSupportUnread = \App\Models\SupportMessage::whereHas('conversation', function ($q) {
                            $q->where('user_id', auth()->id())->where('is_locked', false);
                        })->where('sender_type', \App\Models\SupportMessage::SENDER_ADMIN)->whereNull('read_at')->count();
                    @endphp
                    <a href="{{ route('manager.support.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('manager.support.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-headset w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>Support</span>
                        @if($navSupportUnread > 0)
                            <span class="ml-auto min-w-5 h-5 px-1.5 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $navSupportUnread > 99 ? '99+' : $navSupportUnread }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('manager.payment-methods.index') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('manager.payment-methods.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-qrcode w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>QR & Payment Methods</span>
                    </a>
                    <a href="{{ route('manager.profile.edit') }}" class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 ease-out {{ request()->routeIs('manager.profile.*') ? 'bg-[#52796F] text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800/90 hover:text-white hover:translate-x-1' }}">
                        <i class="fa-solid fa-id-badge w-5 text-center transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span>My Profile</span>
                    </a>
                @endif
            </nav>

            <!-- Sidebar User Profile & Logout -->
            <div class="p-4 border-t border-slate-800 bg-slate-900/60">
                <div class="flex items-center gap-3 mb-3">
                    @php $sidebarAvatar = auth()->user()->isManager() ? auth()->user()->managerProfile?->avatar_url : null; @endphp
                    @if($sidebarAvatar)
                        <img src="{{ $sidebarAvatar }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full object-cover border border-[#52796F]/40 shrink-0">
                    @else
                        <div class="w-9 h-9 rounded-full bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center font-bold text-[#84A98C] shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="overflow-hidden">
                        <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-lg text-xs font-semibold bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition-all duration-300 ease-out hover:-translate-y-0.5 hover:shadow-md cursor-pointer active:scale-[0.98]">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Sign out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ============================================== -->
        <!-- MAIN CONTENT AREA (Full width on mobile)       -->
        <!-- ============================================== -->
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto bg-slate-950">
            
            <!-- Top Bar (Desktop & Mobile Adaptive, Perfectly Aligned) -->
            <div class="sticky top-0 z-30 px-3 sm:px-4 md:px-6 pt-3 pb-3">
                <header class="portal-top-bar h-20 shrink-0 rounded-2xl border border-slate-800 bg-slate-900/90 backdrop-blur-xl shadow-[0_18px_50px_-24px_rgba(0,0,0,0.8)] px-4 sm:px-6 md:px-8 flex items-center justify-between">
                <!-- Mobile Brand on Left -->
                <div class="portal-mobile-only flex items-center gap-2.5 md:hidden">
                    <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center p-0.5 shadow-xs">
                        <img src="{{ asset('images/puyo-dabaw-logo.png') }}" alt="Puyo Dabaw logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="text-base font-bold text-white tracking-tight">Puyo<span class="text-[#84A98C]">Dabaw</span></span>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-[#84A98C] block -mt-0.5">
                            {{ auth()->user()->isSuperadmin() ? 'Superadmin' : 'Host' }}
                        </span>
                    </div>
                </div>

                <!-- Desktop Title (Centered Vertically with Sidebar Logo) -->
                <div class="portal-desktop-title hidden md:flex items-center gap-3">
                    <h2 class="text-lg md:text-xl font-bold text-white tracking-tight flex items-center gap-2 m-0 leading-none">
                        @yield('header_title', 'Dashboard')
                    </h2>
                </div>

                <!-- Right Side Actions & Mobile Drawer Trigger -->
                <div class="flex items-center gap-2.5 sm:gap-3">
                    @if(auth()->user()->isManager() && auth()->user()->managerProfile)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{ auth()->user()->managerProfile->isVerified() ? 'bg-emerald-950/80 text-emerald-400 border border-emerald-800' : (auth()->user()->managerProfile->isRejected() ? 'bg-rose-950/80 text-rose-400 border border-rose-800' : 'bg-amber-950/80 text-amber-400 border border-amber-800') }}">
                            <i class="fa-solid {{ auth()->user()->managerProfile->isVerified() ? 'fa-circle-check' : 'fa-clock' }}"></i>
                            <span class="hidden sm:inline">{{ ucfirst(auth()->user()->managerProfile->verification_status) }} Host</span>
                            <span class="sm:hidden">{{ ucfirst(auth()->user()->managerProfile->verification_status) }}</span>
                        </span>
                    @endif

                    <!-- Mobile Avatar Menu Trigger -->
                    <div class="portal-mobile-only relative md:hidden">
                        <button type="button" onclick="toggleMobileDrawer(event)" class="w-8 h-8 rounded-full bg-[#52796F]/20 border border-[#52796F]/40 flex items-center justify-center font-bold text-[#84A98C] text-xs hover:bg-[#52796F]/30 transition-all overflow-hidden" aria-label="Open Account Menu" aria-haspopup="true" aria-expanded="false">
                            @php $headerAvatar = auth()->user()->isManager() ? auth()->user()->managerProfile?->avatar_url : null; @endphp
                            @if($headerAvatar)
                                <img src="{{ $headerAvatar }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </button>

                        <!-- Account Dropdown (My Profile + Logout only) -->
                        <div id="mobileAccountMenu" class="absolute right-0 top-full mt-2 w-52 rounded-xl bg-slate-900 border border-slate-700 shadow-2xl z-50 overflow-hidden" style="display: none;">
                            <div class="px-4 py-3 border-b border-slate-800">
                                <div class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</div>
                            </div>
                            @if(auth()->user()->isSuperadmin())
                                <a href="{{ route('superadmin.settings.edit') }}" class="flex items-center gap-3 px-4 py-3 text-slate-200 hover:bg-slate-800 text-sm font-medium transition-all">
                                    <i class="fa-solid fa-user-gear text-[#84A98C] w-4 text-center"></i>
                                    <span>User Settings</span>
                                </a>
                            @elseif(auth()->user()->isManager())
                                <a href="{{ route('manager.profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-slate-200 hover:bg-slate-800 text-sm font-medium transition-all">
                                    <i class="fa-solid fa-id-badge text-[#84A98C] w-4 text-center"></i>
                                    <span>My Profile</span>
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-rose-300 hover:bg-rose-950/40 text-sm font-medium transition-all border-t border-slate-800">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center"></i>
                                    <span>Sign Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                </header>
            </div>

            <!-- Alerts (Responsive Spacing) -->
            <div class="px-4 sm:px-6 md:px-8 pt-4 md:pt-6">
                @auth
                    @if(auth()->user()->isManager() && ! auth()->user()->hasVerifiedEmail())
                        <div class="mb-4 flex flex-wrap items-center gap-3 p-3.5 sm:p-4 bg-amber-950/60 border border-amber-800 text-amber-300 rounded-xl text-sm">
                            <i class="fa-solid fa-envelope-circle-check text-amber-400 text-base shrink-0"></i>
                            <span class="font-medium flex-1">Your email address is not verified yet. Enter the 6-digit code we emailed you.</span>
                            <a href="{{ route('verify.email.show') }}" class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold transition-all">Enter Code</a>
                        </div>
                    @endif
                @endauth

                @if(session('success'))
                    <div class="mb-4 flex items-center gap-3 p-3.5 sm:p-4 bg-emerald-950/60 border border-emerald-800 text-emerald-300 rounded-xl text-sm">
                        <i class="fa-solid fa-circle-check text-emerald-400 text-base shrink-0"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="mb-4 flex items-center gap-3 p-3.5 sm:p-4 bg-amber-950/60 border border-amber-800 text-amber-300 rounded-xl text-sm">
                        <i class="fa-solid fa-triangle-exclamation text-amber-400 text-base shrink-0"></i>
                        <span class="font-medium">{{ session('warning') }}</span>
                    </div>
                @endif

                @if(session('error') || $errors->any())
                    <div class="mb-4 p-3.5 sm:p-4 bg-rose-950/60 border border-rose-800 text-rose-300 rounded-xl text-sm">
                        <div class="flex items-center gap-2 font-semibold mb-1">
                            <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
                            <span>Please check the following errors:</span>
                        </div>
                        @if(session('error'))
                            <p class="text-xs sm:text-sm ml-6">{{ session('error') }}</p>
                        @endif
                        @if($errors->any())
                            <ul class="list-disc list-inside text-xs ml-6 space-y-1 mt-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Page Body (pb-24 ensures mobile content is not covered by bottom bar) -->
            <main class="px-3 sm:px-4 md:px-6 py-4 flex-1 pb-24 md:pb-8">
                <div class="rounded-3xl border border-slate-800 bg-slate-900/50 shadow-[0_24px_70px_-32px_rgba(0,0,0,0.9)] p-4 sm:p-6">
                    @yield('content')
                </div>
            </main>

        </div>
    </div>

    <!-- ============================================== -->
    <!-- MOBILE BOTTOM NAVIGATION BAR ("Down Bar")      -->
    <!-- Fixed at bottom of mobile viewports (< md)     -->
    <!-- ============================================== -->
    <!-- ============================================== -->
    <!-- MOBILE BOTTOM NAVIGATION BAR ("Down Bar")      -->
    <!-- Fixed at bottom of mobile viewports (< md)     -->
    <!-- ============================================== -->
    <nav id="mobileBottomNav" class="portal-mobile-bottom-nav portal-mobile-only fixed bottom-3 inset-x-3 z-40 bg-slate-900/95 backdrop-blur-xl border border-slate-800 rounded-2xl md:hidden pb-safe shadow-2xl overflow-hidden">
        @php
            $bottomNavBase = 'flex flex-col items-center justify-center gap-0.5 py-1 transition-all';
            $bottomNavLabel = 'text-[9px] font-semibold tracking-tight leading-none text-center';
        @endphp

        @if(auth()->user()->isSuperadmin())
            @php
                $navSupportUnread = \App\Models\SupportMessage::where('sender_type', \App\Models\SupportMessage::SENDER_MANAGER)->whereNull('read_at')->count();
            @endphp
            <div class="grid grid-cols-6 items-center h-16 px-0.5">
                <a href="{{ route('superadmin.dashboard') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('superadmin.dashboard') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-chart-pie text-lg {{ request()->routeIs('superadmin.dashboard') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Dashboard</span>
                </a>

                <a href="{{ route('superadmin.managers.index') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('superadmin.managers.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-user-tie text-lg {{ request()->routeIs('superadmin.managers.*') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Hosts</span>
                </a>

                <a href="{{ route('superadmin.unit-types.index') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('superadmin.unit-types.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-tags text-lg {{ request()->routeIs('superadmin.unit-types.*') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Types</span>
                </a>

                <a href="{{ route('superadmin.logs.security') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('superadmin.logs.security') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-shield-halved text-lg {{ request()->routeIs('superadmin.logs.security') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Security</span>
                </a>

                <a href="{{ route('superadmin.logs.transactions') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('superadmin.logs.transactions') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-receipt text-lg {{ request()->routeIs('superadmin.logs.transactions') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Txn</span>
                </a>

                <a href="{{ route('superadmin.support.index') }}" class="{{ $bottomNavBase }} relative {{ request()->routeIs('superadmin.support.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <span class="relative">
                        <i class="fa-solid fa-headset text-lg {{ request()->routeIs('superadmin.support.*') ? 'scale-110' : '' }} transition-transform"></i>
                        @if($navSupportUnread > 0)
                            <span class="absolute -top-1.5 -right-2 min-w-3.5 h-3.5 px-0.5 rounded-full bg-rose-500 text-white text-[8px] font-bold flex items-center justify-center">
                                {{ $navSupportUnread > 9 ? '9+' : $navSupportUnread }}
                            </span>
                        @endif
                    </span>
                    <span class="{{ $bottomNavLabel }}">Support</span>
                </a>
            </div>
        @elseif(auth()->user()->isManager())
            @php
                $navUnreadMessages = \App\Models\BookingMessage::whereHas('booking.unit', function ($q) {
                    $q->where('manager_id', auth()->id());
                })->where('sender_type', \App\Models\BookingMessage::SENDER_RENTER)->whereNull('read_at')->count();

                $navSupportUnread = \App\Models\SupportMessage::whereHas('conversation', function ($q) {
                    $q->where('user_id', auth()->id())->where('is_locked', false);
                })->where('sender_type', \App\Models\SupportMessage::SENDER_ADMIN)->whereNull('read_at')->count();
            @endphp
            <div class="grid grid-cols-8 items-center h-16 px-0.5">
                <a href="{{ route('manager.dashboard') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('manager.dashboard') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-chart-line text-base {{ request()->routeIs('manager.dashboard') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Home</span>
                </a>

                <a href="{{ route('manager.calendar.index') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('manager.calendar.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-calendar-days text-base {{ request()->routeIs('manager.calendar.*') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Calendar</span>
                </a>

                <a href="{{ route('manager.units.index') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('manager.units.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-building-user text-base {{ request()->routeIs('manager.units.*') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Units</span>
                </a>

                <a href="{{ route('manager.bookings.index') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('manager.bookings.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-calendar-check text-base {{ request()->routeIs('manager.bookings.*') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Bookings</span>
                </a>

                <a href="{{ route('manager.chats.index') }}" class="{{ $bottomNavBase }} relative {{ request()->routeIs('manager.chats.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <span class="relative">
                        <i class="fa-solid fa-comments text-base {{ request()->routeIs('manager.chats.*') ? 'scale-110' : '' }} transition-transform"></i>
                        @if($navUnreadMessages > 0)
                            <span class="absolute -top-1.5 -right-2 min-w-3.5 h-3.5 px-0.5 rounded-full bg-rose-500 text-white text-[8px] font-bold flex items-center justify-center">
                                {{ $navUnreadMessages > 9 ? '9+' : $navUnreadMessages }}
                            </span>
                        @endif
                    </span>
                    <span class="{{ $bottomNavLabel }}">Chat</span>
                </a>

                <a href="{{ route('manager.support.index') }}" class="{{ $bottomNavBase }} relative {{ request()->routeIs('manager.support.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <span class="relative">
                        <i class="fa-solid fa-headset text-base {{ request()->routeIs('manager.support.*') ? 'scale-110' : '' }} transition-transform"></i>
                        @if($navSupportUnread > 0)
                            <span class="absolute -top-1.5 -right-2 min-w-3.5 h-3.5 px-0.5 rounded-full bg-rose-500 text-white text-[8px] font-bold flex items-center justify-center">
                                {{ $navSupportUnread > 9 ? '9+' : $navSupportUnread }}
                            </span>
                        @endif
                    </span>
                    <span class="{{ $bottomNavLabel }}">Support</span>
                </a>

                <a href="{{ route('manager.payments.index') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('manager.payments.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-receipt text-base {{ request()->routeIs('manager.payments.*') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">Pay</span>
                </a>

                <a href="{{ route('manager.payment-methods.index') }}" class="{{ $bottomNavBase }} {{ request()->routeIs('manager.payment-methods.*') ? 'text-[#84A98C]' : 'text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-qrcode text-base {{ request()->routeIs('manager.payment-methods.*') ? 'scale-110' : '' }} transition-transform"></i>
                    <span class="{{ $bottomNavLabel }}">QR</span>
                </a>
            </div>
        @endif
    </nav>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Confirm Modal Script -->
    <script>
        let _confirmPendingForm = null;

        function showConfirmModal(form, message) {
            _confirmPendingForm = form;
            const confirmMsg = message || (form && form.getAttribute('data-confirm')) || 'Are you sure? This cannot be undone.';
            const modal = document.getElementById('confirmModal');
            const msgEl = document.getElementById('confirmModalMessage');
            if (msgEl) msgEl.textContent = confirmMsg;
            if (modal) {
                modal.style.setProperty('display', 'flex', 'important');
                document.body.style.overflow = 'hidden';
            }
            const okBtn = document.getElementById('confirmModalOkBtn');
            if (okBtn) {
                okBtn.onclick = function() {
                    const formToSubmit = _confirmPendingForm;
                    cancelConfirmModal();
                    if (formToSubmit) {
                        HTMLFormElement.prototype.submit.call(formToSubmit);
                    }
                };
            }
            return false; // prevent immediate submit
        }

        function cancelConfirmModal() {
            _confirmPendingForm = null;
            const modal = document.getElementById('confirmModal');
            if (modal) {
                modal.style.setProperty('display', 'none', 'important');
                document.body.style.overflow = '';
            }
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') cancelConfirmModal();
        });
    </script>

    <!-- Mobile Account Menu Script -->
    <script>
        function toggleMobileDrawer(event) {
            if (event) event.stopPropagation();
            const menu = document.getElementById('mobileAccountMenu');
            const trigger = document.querySelector('[aria-label="Open Account Menu"]');
            if (!menu) return;

            // Never show menu on desktop
            if (window.innerWidth >= 768) {
                menu.style.display = 'none';
                if (trigger) trigger.setAttribute('aria-expanded', 'false');
                return;
            }

            const isHidden = menu.style.display === 'none' || window.getComputedStyle(menu).display === 'none';
            if (isHidden) {
                menu.style.display = 'block';
                if (trigger) trigger.setAttribute('aria-expanded', 'true');
            } else {
                menu.style.display = 'none';
                if (trigger) trigger.setAttribute('aria-expanded', 'false');
            }
        }

        function closeMobileAccountMenu() {
            const menu = document.getElementById('mobileAccountMenu');
            const trigger = document.querySelector('[aria-label="Open Account Menu"]');
            if (menu) menu.style.display = 'none';
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
        }

        // Close when tapping anywhere outside the menu
        document.addEventListener('click', (e) => {
            const menu = document.getElementById('mobileAccountMenu');
            if (!menu || menu.style.display === 'none') return;
            if (!menu.contains(e.target) && !e.target.closest('[aria-label="Open Account Menu"]')) {
                closeMobileAccountMenu();
            }
        });

        // Close on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMobileAccountMenu();
        });

        // Close on window resize to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) closeMobileAccountMenu();
        });
    </script>

    <!-- ============================================== -->
    <!-- CONFIRM DELETE MODAL (Full Window Coverage)    -->
    <!-- ============================================== -->
    <div id="confirmModal" style="position: fixed; inset: 0; width: 100vw; height: 100vh; z-index: 999999; display: none; align-items: center; justify-content: center; padding: 1.25rem; background: rgba(2, 6, 23, 0.88); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
        <!-- Full-screen Backdrop Click to Cancel -->
        <div style="position: absolute; inset: 0;" onclick="cancelConfirmModal()"></div>

        <!-- Controlled Elegant Dialog Box -->
        <div style="position: relative; max-width: 440px; width: 100%; margin: 0 auto; background: #0f172a; border: 1px solid #334155; border-radius: 1rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.85); padding: 1.5rem;" class="text-left animate-fade-in">
            <div style="display: flex; align-items: flex-start; gap: 0.875rem; margin-bottom: 1rem;">
                <div style="width: 2.75rem; height: 2.75rem; border-radius: 0.75rem; background: rgba(76, 5, 25, 0.75); border: 1px solid rgba(159, 18, 57, 0.8); display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 0.125rem;">
                    <i class="fa-solid fa-trash-can" style="color: #fb7185; font-size: 1.125rem;"></i>
                </div>
                <div style="flex: 1; min-width: 0;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #ffffff; letter-spacing: -0.025em; margin: 0;">Confirm Deletion</h3>
                    <p id="confirmModalMessage" style="font-size: 0.8125rem; color: #cbd5e1; margin-top: 0.375rem; line-height: 1.45; word-break: break-word;">This action cannot be undone.</p>
                </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.75rem; padding-top: 1rem; border-top: 1px solid #1e293b;">
                <button type="button" onclick="cancelConfirmModal()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors cursor-pointer">
                    Cancel
                </button>
                <button type="button" id="confirmModalOkBtn" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold transition-all shadow-md shadow-rose-950 cursor-pointer flex items-center gap-1.5">
                    <i class="fa-solid fa-trash-can"></i> Yes, Permanently Delete
                </button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

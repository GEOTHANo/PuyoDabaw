<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#F5F7F5]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Puyo Dabaw</title>
    <meta name="description" content="@yield('meta_description', 'Experience authentic living with Puyo Dabaw. Discover handpicked cabins, beachfront hideaways, and private villas.')">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/puyo-dabaw-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/puyo-dabaw-logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

    <style>
        :root {
            --color-primary: #52796F;
            --color-primary-hover: #416259;
            --color-secondary: #84A98C;
            --color-bg: #F5F7F5;
            --color-surface: #FFFFFF;
            --color-text: #26332F;
            --color-border: #E3E9E5;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--color-bg);
            color: var(--color-text);
        }

        .bg-sage { background-color: #52796F; }
        .bg-sage:hover { background-color: #416259; }
        .text-sage { color: #52796F; }
        .text-forest { color: #26332F; }
        .border-pale-sage { border-color: #E3E9E5; }
        .bg-misty { background-color: #F5F7F5; }

        /* Shadcn-like components */
        .shadcn-card {
            background-color: #FFFFFF;
            border: 1px solid #E3E9E5;
            border-radius: 1rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03), 0 1px 2px -1px rgba(0, 0, 0, 0.03);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

    <!-- Tailwind / Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="flex flex-col min-h-full bg-[#F5F7F5] text-[#26332F] antialiased selection:bg-[#52796F] selection:text-white">

    <!-- Top Navigation Header -->
    <header class="sticky top-0 z-40 px-3 sm:px-5 lg:px-6 pt-4 pb-3 transition-all">
        <div class="max-w-8xl mx-auto">
            <div class="bg-[#26332F]/95 backdrop-blur-xl border border-white/10 rounded-[1.75rem] shadow-[0_24px_70px_-28px_rgba(0,0,0,0.6)] px-4 sm:px-6 transition-all">
                <div class="flex items-center justify-between h-16 sm:h-[4.5rem]">
                
                <!-- Logo: Puyo Dabaw -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-white flex items-center justify-center p-1 shadow-sm shrink-0 transition-transform duration-300 ease-out group-hover:scale-105 group-hover:-rotate-2">
                        <img src="{{ asset('images/puyo-dabaw-logo.png') }}" alt="Puyo Dabaw logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="text-xl sm:text-2xl font-extrabold tracking-tight text-white transition-colors duration-300">Puyo<span class="text-[#84A98C] ml-1">Dabaw</span></span>
                        <span class="hidden sm:inline-block text-[10px] font-bold uppercase tracking-wider text-[#AFC9B3] ml-1.5 px-2 py-0.5 rounded-md bg-white/10 border border-white/10 transition-colors duration-300 group-hover:bg-white/15">Dayon kamo</span>
                    </div>
                </a>

                <!-- Center spacer (empty by design) -->
                <div class="hidden md:block" aria-hidden="true"></div>

                <!-- Right Action Navigation -->
                <div class="flex items-center gap-2 sm:gap-2.5">
                    <a href="{{ route('bookings.access') }}" class="group text-xs font-semibold text-slate-200 hover:text-white py-2 px-3 sm:px-3.5 rounded-full hover:bg-white/10 border border-transparent hover:border-white/15 transition-all duration-300 ease-out hover:-translate-y-0.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-ticket text-[#84A98C] transition-transform duration-300 ease-out group-hover:scale-110"></i>
                        <span class="hidden sm:inline">Check Reservation</span>
                    </a>

                    @auth
                        @if(auth()->user()->isSuperadmin())
                            <a href="{{ route('superadmin.dashboard') }}" class="group text-xs font-semibold bg-[#84A98C]/15 text-[#AFC9B3] hover:bg-[#84A98C]/25 hover:text-white py-2 px-3 sm:px-3.5 rounded-full transition-all duration-300 ease-out hover:-translate-y-0.5 flex items-center gap-1.5 border border-[#84A98C]/30">
                                <i class="fa-solid fa-shield-halved transition-transform duration-300 ease-out group-hover:scale-110"></i>
                                <span class="hidden sm:inline">Admin Portal</span>
                            </a>
                        @elseif(auth()->user()->isManager())
                            <a href="{{ route('manager.dashboard') }}" class="group text-xs font-semibold bg-[#84A98C]/15 text-[#AFC9B3] hover:bg-[#84A98C]/25 hover:text-white py-2 px-3 sm:px-3.5 rounded-full transition-all duration-300 ease-out hover:-translate-y-0.5 flex items-center gap-1.5 border border-[#84A98C]/30">
                                <i class="fa-solid fa-chart-line transition-transform duration-300 ease-out group-hover:scale-110"></i>
                                <span class="hidden sm:inline">Host Portal</span>
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="w-9 h-9 rounded-full border border-white/15 bg-white/10 hover:bg-rose-500/20 hover:border-rose-400/40 text-slate-200 hover:text-rose-300 flex items-center justify-center text-xs transition-all duration-300 ease-out hover:-translate-y-0.5 cursor-pointer" title="Log out">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    @else
                        <!-- Icon Only Sign In Button per User Request -->
                        <a href="{{ route('login') }}" 
                           class="w-10 h-10 rounded-full border border-white/15 bg-white/10 hover:bg-[#52796F] hover:border-[#52796F] text-white flex items-center justify-center shadow-2xs hover:shadow-md transition-all duration-300 ease-out hover:-translate-y-0.5 group" 
                           title="Sign In">
                            <i class="fa-regular fa-user text-sm group-hover:scale-110 transition-transform duration-300 ease-out"></i>
                        </a>
                    @endauth
                </div>

                </div>
            </div>
        </div>
    </header>

    <!-- Global Alert Notifications -->
    <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="mb-4 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl shadow-xs">
                <i class="fa-solid fa-circle-check text-emerald-600 text-base shrink-0"></i>
                <div class="text-xs font-semibold">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-4 flex items-center gap-3 p-4 bg-[#52796F]/10 border border-[#52796F]/20 text-[#26332F] rounded-2xl shadow-xs">
                <i class="fa-solid fa-circle-info text-[#52796F] text-base shrink-0"></i>
                <div class="text-xs font-semibold">{{ session('info') }}</div>
            </div>
        @endif

        @if(session('warning'))
            <div class="mb-4 flex items-center gap-3 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl shadow-xs">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-base shrink-0"></i>
                <div class="text-xs font-semibold">{{ session('warning') }}</div>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div class="mb-4 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl shadow-xs">
                <div class="flex items-center gap-2.5 font-bold text-xs mb-1">
                    <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                    <span>Please check the following:</span>
                </div>
                @if(session('error'))
                    <p class="text-xs font-medium ml-6">{{ session('error') }}</p>
                @endif
                @if($errors->any())
                    <ul class="list-disc list-inside text-xs space-y-1 ml-6">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-1 pb-16">
        @yield('content')
    </main>

    <!-- Bottom Footer: Dark Green -->
    <footer class="bg-[#26332F] text-slate-300 text-xs border-t border-[#52796F]/25 py-12 mt-auto">
        <div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center p-1 shadow-xs">
                            <img src="{{ asset('images/puyo-dabaw-logo.png') }}" alt="Puyo Dabaw logo" class="w-full h-full object-contain">
                        </div>
                        <span class="text-lg font-black tracking-tight text-white">Puyo<span class="text-[#84A98C]">Dabaw</span></span>
                    </div>
                    <p class="text-slate-300 text-[11px] leading-relaxed">
                        Discover places worth staying in, from cozy city escapes to relaxing beachfront retreats. Find your next stay, book directly, and pay securely with convenient QR payments. Experience Davao hospitality, the Davaoeño way.
                    </p>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-3 text-[11px] uppercase tracking-wider">Explore Stays</h4>
                    <ul class="space-y-2 text-[11px]">
                        <li><a href="{{ route('home', ['category' => 1]) }}" class="inline-block hover:text-white hover:translate-x-1 transition-all duration-300 ease-out">Rustic Forest Cabins</a></li>
                        <li><a href="{{ route('home', ['category' => 2]) }}" class="inline-block hover:text-white hover:translate-x-1 transition-all duration-300 ease-out">Beachfront Hideaways</a></li>
                        <li><a href="{{ route('home', ['category' => 3]) }}" class="inline-block hover:text-white hover:translate-x-1 transition-all duration-300 ease-out">Private Luxury Villas</a></li>
                        <li><a href="{{ route('home', ['category' => 4]) }}" class="inline-block hover:text-white hover:translate-x-1 transition-all duration-300 ease-out">Modern High-Rise Condos</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-3 text-[11px] uppercase tracking-wider">Guest Services</h4>
                    <ul class="space-y-2 text-[11px]">
                        <li><a href="{{ route('bookings.access') }}" class="inline-block hover:text-white hover:translate-x-1 transition-all duration-300 ease-out">Track Reservation by Code</a></li>
                        <li><a href="{{ route('bookings.access') }}" class="inline-block hover:text-white hover:translate-x-1 transition-all duration-300 ease-out">Submit QR Payment Proof</a></li>
                        <li><a href="{{ route('home') }}" class="inline-block hover:text-white hover:translate-x-1 transition-all duration-300 ease-out">Real-time Availability Quote</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-3 text-[11px] uppercase tracking-wider">Management Portal</h4>
                    <ul class="space-y-2 text-[11px]">
                        <li><a href="{{ route('login') }}" class="inline-block hover:text-white hover:translate-x-1 transition-all duration-300 ease-out">Host Manager Login</a></li>
                        <li><a href="{{ route('login') }}" class="inline-block hover:text-white hover:translate-x-1 transition-all duration-300 ease-out">Superadmin Control Portal</a></li>
                    </ul>
                </div>

            </div>

            <div class="border-t border-[#52796F]/20 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-slate-400">
                <p>&copy; {{ date('Y') }} Puyo Dabaw. All rights reserved.</p>
                <div class="flex items-center gap-5">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield-check text-[#84A98C]"></i> Verified Stays</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-qrcode text-[#84A98C]"></i> QR Ph & Wallets</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Leaflet Map JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @stack('scripts')
</body>
</html>

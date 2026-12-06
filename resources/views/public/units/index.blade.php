@extends('layouts.app')

@section('title', 'Puyo Dabaw | Vacation Rentals, Cabins, Beachfront & Villas')
@section('meta_description', 'Discover handpicked vacation rentals and stays in Davao and across the Philippines with Puyo Dabaw.')

@section('content')
@php
    $categoryIcons = [
        'cabin' => 'fa-tree',
        'beachfront' => 'fa-umbrella-beach',
        'villa' => 'fa-hotel',
        'condominium' => 'fa-building',
        'apartment' => 'fa-city',
        'mountain retreat' => 'fa-mountain-sun',
        'resort room' => 'fa-spa',
        'tiny house' => 'fa-caravan',
    ];
    $iconFor = fn (string $typeName): string => $categoryIcons[strtolower($typeName)] ?? 'fa-house';

    $hasActiveFilters = request()->anyFilled(['category', 'city', 'check_in', 'check_out', 'guests']);
@endphp
<div class="max-w-8xl mx-auto px-3 sm:px-6 lg:px-8 pt-3 sm:pt-4">

    <!-- Hero: headline + search card -->
    <section class="relative overflow-hidden rounded-3xl sm:rounded-[2rem] border border-[#E3E9E5] shadow-[0_20px_60px_-28px_rgba(38,51,47,0.2)] bg-cover bg-center px-3.5 sm:px-8 lg:px-10 pt-7 sm:pt-14 pb-5 sm:pb-8 mb-7 sm:mb-9"
             style="background-image: url('{{ asset('images/cardbackground.png') }}');">
        <!-- Soft veil so text and the search card stay readable over the artwork -->
        <div class="absolute inset-0 bg-gradient-to-b from-white/75 via-white/60 to-[#F5F7F5]/85 backdrop-blur-[1px] pointer-events-none" aria-hidden="true"></div>

        <div class="relative text-center max-w-3xl mx-auto">
            <span class="smooth-hover inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/95 border border-[#52796F]/20 text-[11px] sm:text-xs font-bold text-[#52796F] shadow-xs hover:shadow-md hover:-translate-y-0.5">
                <i class="fa-solid fa-sun"></i> Maayong pag-abot!
            </span>

            <h1 class="mt-3.5 sm:mt-4 text-2xl sm:text-4xl lg:text-5xl font-extrabold text-[#26332F] tracking-tight leading-tight">
                DAVAO <span class="text-[#52796F]">LIFE IS HERE</span>.
            </h1>

            <p class="mt-2.5 sm:mt-3.5 text-xs sm:text-base text-slate-600 leading-relaxed">
                Hali kamo! Dayo na sa Davao, where island escapes, mountain adventures, ug lami nga pagkaon come together with the warm hospitality of the Dabawenyos.
                <em class="not-italic font-bold text-[#52796F]">Tara, maglaag ta!</em>
                Find your perfect puy-anan and experience Davao life, the local way.
            </p>
        </div>

        <!-- Search card -->
        <div class="relative mt-6 sm:mt-8 text-left bg-white/95 backdrop-blur-md rounded-2xl sm:rounded-3xl shadow-[0_14px_38px_-16px_rgba(38,51,47,0.18)] border border-[#E3E9E5] hover:border-[#84A98C]/70 hover:shadow-[0_20px_48px_-18px_rgba(38,51,47,0.22)] p-2.5 sm:p-4 transition-all duration-300 ease-out">
            <form method="GET" action="{{ route('home') }}" class="flex flex-col lg:flex-row items-stretch lg:items-center gap-2.5 sm:gap-3">

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-2.5 flex-1">
                    <!-- 1. WHERE -->
                    <div class="col-span-2 lg:col-span-1 p-2.5 sm:p-3 bg-white hover:bg-[#F5F7F5]/60 focus-within:bg-white rounded-xl sm:rounded-2xl border border-[#E3E9E5] hover:border-[#84A98C]/70 focus-within:border-[#52796F] focus-within:ring-2 focus-within:ring-[#52796F]/15 transition-all duration-300 ease-out">
                        <label for="city-input" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Where</label>
                        <div class="flex items-center gap-2 mt-1">
                            <i class="fa-solid fa-location-dot text-[#52796F] text-sm shrink-0"></i>
                            <input type="text" id="city-input" name="city" value="{{ request('city') }}" placeholder="Search destinations (e.g. Davao City, Samal)" class="w-full bg-transparent text-xs sm:text-sm font-semibold text-[#26332F] placeholder-slate-400 focus:outline-none">
                        </div>
                    </div>

                    <!-- 2. CHECK-IN -->
                    <div class="p-2.5 sm:p-3 bg-white hover:bg-[#F5F7F5]/60 focus-within:bg-white rounded-xl sm:rounded-2xl border border-[#E3E9E5] hover:border-[#84A98C]/70 focus-within:border-[#52796F] focus-within:ring-2 focus-within:ring-[#52796F]/15 transition-all duration-300 ease-out">
                        <label for="check-in-input" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Check-in</label>
                        <div class="flex items-center gap-1.5 sm:gap-2 mt-1">
                            <i class="fa-regular fa-calendar text-[#52796F] text-xs sm:text-sm shrink-0"></i>
                            <input type="date" id="check-in-input" name="check_in" value="{{ request('check_in') }}" min="{{ date('Y-m-d') }}" class="w-full min-w-0 bg-transparent text-xs sm:text-sm font-semibold text-[#26332F] focus:outline-none">
                        </div>
                    </div>

                    <!-- 3. CHECK-OUT -->
                    <div class="p-2.5 sm:p-3 bg-white hover:bg-[#F5F7F5]/60 focus-within:bg-white rounded-xl sm:rounded-2xl border border-[#E3E9E5] hover:border-[#84A98C]/70 focus-within:border-[#52796F] focus-within:ring-2 focus-within:ring-[#52796F]/15 transition-all duration-300 ease-out">
                        <label for="check-out-input" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Check-out</label>
                        <div class="flex items-center gap-1.5 sm:gap-2 mt-1">
                            <i class="fa-regular fa-calendar-check text-[#52796F] text-xs sm:text-sm shrink-0"></i>
                            <input type="date" id="check-out-input" name="check_out" value="{{ request('check_out') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full min-w-0 bg-transparent text-xs sm:text-sm font-semibold text-[#26332F] focus:outline-none">
                        </div>
                    </div>

                    <!-- 4. WHO -->
                    <div class="col-span-2 lg:col-span-1 p-2.5 sm:p-3 bg-white hover:bg-[#F5F7F5]/60 focus-within:bg-white rounded-xl sm:rounded-2xl border border-[#E3E9E5] hover:border-[#84A98C]/70 focus-within:border-[#52796F] focus-within:ring-2 focus-within:ring-[#52796F]/15 transition-all duration-300 ease-out">
                        <label for="guests-input" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Who</label>
                        <div class="flex items-center gap-2 mt-1">
                            <i class="fa-solid fa-users text-[#52796F] text-sm shrink-0"></i>
                            <input type="number" id="guests-input" name="guests" value="{{ request('guests') }}" min="1" max="50" placeholder="Guests (e.g. 2)" class="w-full bg-transparent text-xs sm:text-sm font-semibold text-[#26332F] placeholder-slate-400 focus:outline-none">
                        </div>
                    </div>
                </div>

                <!-- SEARCH BUTTONS -->
                <div class="grid grid-cols-2 sm:flex sm:flex-row items-stretch sm:items-center gap-2 sm:gap-2.5 shrink-0">
                    <button type="submit" id="search-submit-btn" class="h-12 sm:h-[58px] w-full sm:w-auto px-5 sm:px-8 rounded-xl sm:rounded-2xl bg-[#52796F] hover:bg-[#416259] text-white font-bold flex items-center justify-center gap-2 shadow-xs hover:shadow-lg hover:shadow-[#52796F]/25 hover:-translate-y-0.5 transition-all duration-300 ease-out cursor-pointer active:scale-[0.98]">
                        <i class="fa-solid fa-magnifying-glass text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm">Search</span>
                    </button>
                    <a href="{{ route('units.map') }}" class="h-12 sm:h-[58px] w-full sm:w-auto px-4 sm:px-6 rounded-xl sm:rounded-2xl bg-white text-[#26332F] font-bold border border-[#E3E9E5] hover:border-[#52796F]/50 hover:bg-[#F5F7F5] hover:-translate-y-0.5 flex items-center justify-center gap-2 shadow-xs hover:shadow-md transition-all duration-300 ease-out cursor-pointer active:scale-[0.98]">
                        <i class="fa-solid fa-map-location-dot text-[#52796F] text-xs sm:text-sm"></i>
                        <span class="text-xs sm:text-sm">Map View</span>
                    </a>
                </div>
            </form>

            <!-- Active Filters Sub-bar -->
            @if($hasActiveFilters)
                <div class="mt-3 pt-3 border-t border-[#E3E9E5] flex items-center justify-between text-xs px-1">
                    <span class="text-slate-500 font-medium flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#52796F]"></span>
                        Active filters applied
                    </span>
                    <a href="{{ route('home') }}" class="font-semibold text-[#52796F] hover:text-[#416259] hover:underline flex items-center gap-1.5 transition-colors duration-300">
                        <i class="fa-solid fa-rotate-left text-[11px]"></i> Clear all filters
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- Category Tabs (horizontally scrollable on mobile) -->
    <nav class="mb-8 sm:mb-10" aria-label="Property categories">
        <div class="flex items-stretch gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar border-b border-[#E3E9E5] -mx-3 px-3 sm:mx-0 sm:px-0">
            <!-- All Categories -->
            <a href="{{ route('home', request()->except(['category', 'all'])) }}"
               class="group flex flex-col items-center gap-1.5 pt-1 pb-3 px-3 sm:px-4 shrink-0 border-b-2 transition-all duration-300 ease-out {{ !$hasActiveFilters ? 'border-[#52796F] text-[#52796F] font-bold' : 'border-transparent text-slate-500 hover:text-[#26332F] hover:border-[#84A98C]/60' }}"
               @if(!$hasActiveFilters) aria-current="page" @endif>
                <span class="w-9 h-9 rounded-full flex items-center justify-center text-base transition-all duration-300 ease-out group-hover:-translate-y-0.5 group-hover:scale-105 {{ !$hasActiveFilters ? 'bg-[#52796F] text-white shadow-xs' : 'bg-white text-slate-500 border border-[#E3E9E5] group-hover:bg-[#EBF1EE] group-hover:border-[#84A98C]/60 group-hover:text-[#52796F]' }}">
                    <i class="fa-solid fa-compass"></i>
                </span>
                <span class="text-[11px] sm:text-xs whitespace-nowrap">All Homes</span>
            </a>

            @foreach($categories as $category)
                @php
                    $isActive = request('category') == $category->id;
                @endphp
                <a href="{{ route('home', array_merge(request()->query(), ['category' => $category->id])) }}"
                   class="group flex flex-col items-center gap-1.5 pt-1 pb-3 px-3 sm:px-4 shrink-0 border-b-2 transition-all duration-300 ease-out {{ $isActive ? 'border-[#52796F] text-[#52796F] font-bold' : 'border-transparent text-slate-500 hover:text-[#26332F] hover:border-[#84A98C]/60' }}"
                   @if($isActive) aria-current="page" @endif>
                    <span class="w-9 h-9 rounded-full flex items-center justify-center text-base transition-all duration-300 ease-out group-hover:-translate-y-0.5 group-hover:scale-105 {{ $isActive ? 'bg-[#52796F] text-white shadow-xs' : 'bg-white text-slate-500 border border-[#E3E9E5] group-hover:bg-[#EBF1EE] group-hover:border-[#84A98C]/60 group-hover:text-[#52796F]' }}">
                        <i class="fa-solid {{ $iconFor($category->type_name) }}"></i>
                    </span>
                    <span class="text-[11px] sm:text-xs whitespace-nowrap">{{ $category->type_name }}</span>
                </a>
            @endforeach
        </div>
    </nav>

    @isset($units)

        <!-- ================= SEARCH / BROWSE RESULTS ================= -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5 sm:mb-6">
            <div>
                <h2 class="text-lg sm:text-2xl font-extrabold text-[#26332F] tracking-tight">
                    @if($hasActiveFilters)
                        {{ $units->total() }} {{ Str::plural('stay', $units->total()) }} match your search
                    @else
                        All stays
                    @endif
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    @if($hasActiveFilters)
                        Adjust your dates, guests, or destination to see more options.
                    @else
                        Browse the complete Puyo Dabaw catalog, newest listings first.
                    @endif
                </p>
            </div>

            @if($hasActiveFilters)
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#52796F] hover:text-[#416259] shrink-0 transition-colors duration-300">
                    <i class="fa-solid fa-rotate-left text-[11px]"></i> Clear all filters
                </a>
            @endif
        </div>

        @if($units->count() > 0)
            <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-5 lg:gap-7 mb-12">
                @foreach($units as $unit)
                    @include('partials.unit-card', ['unit' => $unit])
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mb-12">
                {{ $units->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-20 px-4 bg-white rounded-3xl border border-[#E3E9E5] shadow-xs mb-12">
                <div class="w-16 h-16 rounded-full bg-[#52796F]/10 text-[#52796F] flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-house-circle-xmark"></i>
                </div>
                <h3 class="text-lg font-bold text-[#26332F]">No properties found</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto mt-1 mb-6">
                    We couldn't find any listings matching your search criteria. Try removing filters or searching for another city.
                </p>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#52796F] hover:bg-[#416259] text-white text-xs font-semibold shadow-xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 ease-out">
                    <i class="fa-solid fa-rotate-left"></i> Reset all filters
                </a>
            </div>
        @endif

    @else

        <!-- ================= LANDING SECTIONS ================= -->
        @if($popular->isEmpty() && $recentlyAdded->isEmpty())
            <!-- Empty State: no active properties at all -->
            <div class="text-center py-20 px-4 bg-white rounded-3xl border border-[#E3E9E5] shadow-xs mb-12">
                <div class="w-16 h-16 rounded-full bg-[#52796F]/10 text-[#52796F] flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-house-circle-check"></i>
                </div>
                <h3 class="text-lg font-bold text-[#26332F]">Fresh stays are on the way</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto mt-1">
                    No properties are listed right now. Check back soon &mdash; verified hosts are adding new places to stay.
                </p>
            </div>
        @endif

        <!-- Popular Stays in Davao -->
        @if($popular->isNotEmpty())
            <section class="mb-10 sm:mb-12">
                <div class="flex items-end justify-between gap-3 mb-4 sm:mb-5">
                    <div>
                        <h2 class="text-lg sm:text-2xl font-extrabold text-[#26332F] tracking-tight">Popular Stays in Davao</h2>
                        <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 sm:mt-1">Guest favorites around the city, most loved bookings first.</p>
                    </div>
                    <a href="{{ route('home', ['city' => 'Davao']) }}" class="group inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-white border border-[#E3E9E5] hover:border-[#52796F] hover:bg-[#EBF1EE]/60 text-[11px] sm:text-xs font-bold text-[#52796F] shadow-2xs hover:shadow-sm hover:-translate-y-0.5 transition-all duration-300 ease-out shrink-0">
                        <span>See all</span>
                        <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-300 ease-out group-hover:translate-x-0.5"></i>
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-5 lg:gap-7">
                    @foreach($popular as $unit)
                        @include('partials.unit-card', ['unit' => $unit])
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Recently Added -->
        @if($recentlyAdded->isNotEmpty())
            <section class="mb-10 sm:mb-12">
                <div class="flex items-end justify-between gap-3 mb-4 sm:mb-5">
                    <div>
                        <h2 class="text-lg sm:text-2xl font-extrabold text-[#26332F] tracking-tight">Recently Added</h2>
                        <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 sm:mt-1">The newest places to land on Puyo Dabaw.</p>
                    </div>
                    <a href="{{ route('home', ['all' => 1]) }}" class="group inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-white border border-[#E3E9E5] hover:border-[#52796F] hover:bg-[#EBF1EE]/60 text-[11px] sm:text-xs font-bold text-[#52796F] shadow-2xs hover:shadow-sm hover:-translate-y-0.5 transition-all duration-300 ease-out shrink-0">
                        <span>See all</span>
                        <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-300 ease-out group-hover:translate-x-0.5"></i>
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-5 lg:gap-7">
                    @foreach($recentlyAdded as $unit)
                        @include('partials.unit-card', ['unit' => $unit])
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Browse all stays -->
        @if($totalActive > 0)
            <div class="text-center mb-10 sm:mb-12">
                <a href="{{ route('home', ['all' => 1]) }}"
                   class="group inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-white border border-[#E3E9E5] hover:border-[#52796F] hover:bg-[#52796F] hover:text-white text-xs sm:text-sm font-bold text-[#26332F] shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 ease-out">
                    <span>Browse all {{ $totalActive }} {{ Str::plural('stay', $totalActive) }}</span>
                    <i class="fa-solid fa-arrow-right text-xs transition-transform duration-300 ease-out group-hover:translate-x-1"></i>
                </a>
            </div>
        @endif

    @endisset

</div>
@endsection

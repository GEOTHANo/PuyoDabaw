@extends('layouts.app')

@section('title', $unit->unit_name . ' - Puyo Dabaw')
@section('meta_description', Str::limit(strip_tags($unit->description), 150))

@section('content')
@php
    $profile = $unit->manager->managerProfile;
    $amenityMap = \App\Models\Unit::AMENITIES;
    $selectedAmenities = $unit->selectedAmenities();
    $areaLine = collect([$unit->barangay, $unit->city, $unit->province])->filter()->implode(', ');
    $fbRaw = $profile?->facebook_url;
    $fbUrl = null;
    if ($fbRaw) {
        $fbUrl = (str_starts_with($fbRaw, 'http://') || str_starts_with($fbRaw, 'https://'))
            ? $fbRaw
            : 'https://' . ltrim($fbRaw, '/');
    }
    $contactEmail = $profile?->business_email ?: $unit->manager->email;
    $hostName = $profile?->business_name ?: $unit->manager->name;

    $checkInDefault = request('check_in');
    $checkInDefault = is_string($checkInDefault) && strtotime($checkInDefault) ? $checkInDefault : date('Y-m-d');
    $checkOutDefault = request('check_out');
    if (! is_string($checkOutDefault) || ! strtotime($checkOutDefault)) {
        $checkOutDefault = date('Y-m-d', strtotime('+2 days', strtotime($checkInDefault)));
    }
    $initialNights = (int) round((strtotime($checkOutDefault) - strtotime($checkInDefault)) / 86400);
    if ($initialNights < 1) {
        $initialNights = 1;
        $checkOutDefault = date('Y-m-d', strtotime('+1 day', strtotime($checkInDefault)));
    }
    $requestedGuests = (int) request('guests', 1);
    $initialGuests = max(1, min($requestedGuests, max(1, (int) $unit->capacity)));

    $petsAllowed = in_array('pet_friendly', $selectedAmenities, true);
@endphp
<div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <!-- Unit Header -->
    <header class="mb-6">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#52796F]/10 text-[#52796F] border border-[#52796F]/20">
                <i class="fa-solid fa-house"></i> {{ $unit->unitType->type_name }}
            </span>
            @if($profile?->isVerified())
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                    <i class="fa-solid fa-circle-check"></i> Verified Host
                </span>
            @endif
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#52796F] bg-[#52796F]/10 px-2.5 py-1 rounded-full border border-[#52796F]/20">
                <i class="fa-solid fa-signal"></i> {{ ucfirst($unit->status) }}
            </span>
        </div>

        <div class="mt-3 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="min-w-0">
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-[#26332F] tracking-tight">
                    {{ $unit->unit_name }}
                </h1>
                <p class="mt-2 flex items-center gap-1.5 text-sm text-slate-500 font-medium">
                    <i class="fa-solid fa-location-dot text-[#52796F]"></i>
                    <span>{{ $areaLine ?: $unit->city }}, Philippines</span>
                </p>
            </div>
        </div>
    </header>

    <!-- Photo Gallery: one large photo + four smaller photos -->
    @php
        $images = $unit->images;
        if ($images->isEmpty()) {
            $galleryList = collect([
                (object) [
                    'id' => 0,
                    'url' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80',
                    'caption' => 'Property Overview',
                    'is_primary' => true,
                ],
            ]);
        } else {
            $primary = $images->firstWhere('is_primary', true) ?? $images->first();
            $galleryList = collect([$primary])->concat($images->reject(fn ($img) => $img->id === $primary->id))->values();
        }
        $otherImages = $galleryList->slice(1, 4)->values();
        $totalPhotos = $galleryList->count();
        $galleryJson = $galleryList
            ->map(fn ($img) => ['url' => $img->url, 'caption' => $img->caption ?: $unit->unit_name])
            ->values();
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-2.5 mb-10">

        <!-- Large main photo -->
        <div id="unit-showcase-carousel"
             class="group relative md:col-span-2 bg-slate-900 overflow-hidden rounded-2xl md:rounded-3xl shadow-xs border border-[#E3E9E5] aspect-[4/3] md:aspect-auto md:h-[430px] select-none cursor-zoom-in"
             role="button"
             tabindex="0"
             aria-label="Open photo gallery">

            <!-- Slide counter -->
            <div class="absolute top-3 left-3 z-30 bg-black/55 backdrop-blur-md text-white text-[11px] font-semibold px-3 py-1 rounded-full border border-white/15 flex items-center gap-2 shadow-sm pointer-events-none">
                <i class="fa-regular fa-images text-white/80 text-[10px]"></i>
                <span id="slide-counter-badge">1 / {{ $totalPhotos }}</span>
            </div>

            <!-- Slides Stack -->
            @foreach($galleryList as $index => $img)
                <div class="showcase-slide absolute inset-0 w-full h-full transition-all duration-1000 ease-in-out {{ $index === 0 ? 'opacity-100 scale-100 z-10' : 'opacity-0 scale-105 z-0 pointer-events-none' }}"
                     data-slide-index="{{ $index }}"
                     data-caption="{{ $img->caption ?: $unit->unit_name }}">
                    <img src="{{ $img->url }}"
                         alt="{{ $img->caption ?: $unit->unit_name }}"
                         loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                         class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                </div>
            @endforeach

            <!-- Gradient shade for caption contrast -->
            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/70 via-black/30 to-transparent pointer-events-none z-[15]"></div>

            <!-- Caption overlay -->
            <div id="slide-caption" class="absolute bottom-3 left-3 z-30 text-white text-xs font-medium px-3 py-1 rounded-full bg-black/50 backdrop-blur-md border border-white/10 max-w-[70%] truncate pointer-events-none">
                {{ $galleryList->first()->caption ?: $unit->unit_name }}
            </div>

            <!-- Nav arrows: always visible on mobile, revealed on hover on desktop -->
            @if($totalPhotos > 1)
                <button type="button"
                        id="showcase-prev-btn"
                        class="absolute left-3 top-1/2 -translate-y-1/2 z-30 w-9 h-9 rounded-full bg-black/50 hover:bg-black/85 text-white backdrop-blur-md flex items-center justify-center border border-white/20 opacity-100 md:opacity-0 md:group-hover:opacity-100 focus:opacity-100 transition-all cursor-pointer hover:scale-110 shadow-md"
                        title="Previous Photo"
                        aria-label="Previous photo">
                    <i class="fa-solid fa-chevron-left text-xs"></i>
                </button>
                <button type="button"
                        id="showcase-next-btn"
                        class="absolute right-3 top-1/2 -translate-y-1/2 z-30 w-9 h-9 rounded-full bg-black/50 hover:bg-black/85 text-white backdrop-blur-md flex items-center justify-center border border-white/20 opacity-100 md:opacity-0 md:group-hover:opacity-100 focus:opacity-100 transition-all cursor-pointer hover:scale-110 shadow-md"
                        title="Next Photo"
                        aria-label="Next photo">
                    <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>

                <!-- Navigation dots -->
                <div class="absolute bottom-3 right-3 z-30 flex items-center gap-1.5 bg-black/50 backdrop-blur-md px-2.5 py-1.5 rounded-full border border-white/15 shadow-sm">
                    @foreach($galleryList as $index => $img)
                        <button type="button"
                                class="showcase-dot w-2 h-2 rounded-full transition-all cursor-pointer {{ $index === 0 ? 'w-5 bg-white' : 'bg-white/40 hover:bg-white/70' }}"
                                data-slide-target="{{ $index }}"
                                title="Slide {{ $index + 1 }}"
                                aria-label="Go to slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            @endif

            <!-- "View all photos" when there are no smaller photos -->
            @if($otherImages->isEmpty())
                <button type="button"
                        class="absolute bottom-3 right-3 z-30 inline-flex items-center gap-2 bg-white text-[#26332F] text-[11px] font-bold px-3.5 py-2 rounded-full shadow-md hover:bg-slate-100 transition-colors cursor-pointer"
                        data-lightbox-index="0"
                        data-stop-prop
                        title="View all photos">
                    <i class="fa-solid fa-images text-[#52796F]"></i>
                    <span>View all photos</span>
                </button>
            @endif
        </div>

        <!-- Four smaller photos with consistent heights and spacing -->
        <div class="md:col-span-2 grid grid-cols-2 gap-2.5 md:h-[430px]">
            @forelse($otherImages as $idx => $img)
                <div class="group/thumb relative bg-slate-100 overflow-hidden rounded-2xl border border-[#E3E9E5] hover:border-[#52796F] transition-all aspect-[4/3] md:aspect-auto md:h-full cursor-zoom-in"
                     role="button"
                     tabindex="0"
                     data-lightbox-index="{{ $idx + 1 }}"
                     title="View photo {{ $idx + 2 }}"
                     aria-label="Open photo {{ $idx + 2 }} in full screen">
                    <img src="{{ $img->url }}" alt="{{ $img->caption ?: $unit->unit_name }}" loading="lazy" class="w-full h-full object-cover group-hover/thumb:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/0 group-hover/thumb:bg-black/20 transition-colors pointer-events-none"></div>

                    @if($loop->last)
                        <div class="absolute inset-x-0 bottom-0 p-2.5 bg-gradient-to-t from-black/55 to-transparent flex justify-end pointer-events-none">
                            <span class="inline-flex items-center gap-1.5 bg-white text-[#26332F] text-[11px] font-bold px-3 py-1.5 rounded-full shadow-md">
                                <i class="fa-solid fa-images text-[#52796F]"></i>
                                <span>View all photos</span>
                            </span>
                        </div>
                    @elseif($img->caption)
                        <div class="absolute bottom-2.5 left-2.5 bg-black/55 backdrop-blur-md text-white text-[10px] px-2.5 py-1 rounded-full pointer-events-none max-w-[85%] truncate">
                            {{ $img->caption }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-2 flex flex-col items-center justify-center bg-white rounded-2xl text-slate-400 text-xs border border-dashed border-[#E3E9E5] h-full p-6 text-center">
                    <i class="fa-regular fa-images text-2xl mb-2 text-[#52796F]"></i>
                    <span class="font-semibold text-slate-600">More photos coming soon</span>
                    <span class="text-[11px] text-slate-400 mt-1">Tap the main photo to open the gallery.</span>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Main Content & Sticky Booking Widget Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 xl:gap-12">

        <!-- Left: Property Details & Map -->
        <div class="lg:col-span-2 space-y-8">

            <!-- Compact capacity row -->
            <div class="flex flex-wrap items-center gap-x-6 gap-y-3 pb-6 border-b border-[#E3E9E5] text-sm text-slate-600">
                <span class="flex items-center gap-2" title="Guest capacity">
                    <i class="fa-solid fa-user text-[#52796F] w-4 text-center"></i>
                    {{ $unit->capacity }} guests
                </span>
                <span class="flex items-center gap-2" title="Bedrooms">
                    <i class="fa-solid fa-door-open text-[#52796F] w-4 text-center"></i>
                    {{ $unit->bedrooms }} bedrooms
                </span>
                <span class="flex items-center gap-2" title="Beds">
                    <i class="fa-solid fa-bed text-[#52796F] w-4 text-center"></i>
                    {{ $unit->beds }} beds
                </span>
                <span class="flex items-center gap-2" title="Bathrooms">
                    <i class="fa-solid fa-bath text-[#52796F] w-4 text-center"></i>
                    {{ $unit->bathrooms }} baths
                </span>
            </div>

            <!-- Description -->
            <div>
                <h3 class="text-lg font-bold text-[#26332F] mb-3">About this space</h3>
                <div class="text-slate-600 leading-relaxed text-sm whitespace-pre-line">
                    {{ $unit->description ?: 'Relax in this spacious and serene rental retreat, thoughtfully outfitted with modern comforts and managed by a verified host.' }}
                </div>
            </div>

            <!-- Host Card -->
            <div class="p-5 rounded-3xl bg-white border border-[#E3E9E5] shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="w-14 h-14 rounded-2xl bg-[#26332F] text-white flex items-center justify-center text-xl font-bold border-2 border-[#52796F] shadow-sm overflow-hidden ring-2 ring-[#52796F]/10 shrink-0">
                        @if($profile?->avatar_url)
                            <img src="{{ $profile->avatar_url }}" alt="{{ $hostName }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($unit->manager->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="min-w-0">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Hosted by</span>
                        <span class="block text-base font-bold text-[#26332F] truncate">{{ $hostName }}</span>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1">
                            @if($profile?->isVerified())
                                <span class="text-xs text-emerald-700 font-semibold flex items-center gap-1"><i class="fa-solid fa-circle-check"></i> Verified Host</span>
                            @endif
                            <span class="text-xs text-slate-500">Entire rental &bull; Managed by host</span>
                        </div>
                    </div>
                </div>

                <!-- Direct host contact -->
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    @if($contactEmail)
                        <a href="mailto:{{ $contactEmail }}?subject={{ rawurlencode('Inquiry regarding ' . $unit->unit_name) }}"
                           id="host-email-btn"
                           title="Send email to {{ $contactEmail }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-[#52796F] text-slate-700 hover:text-white border border-slate-200 hover:border-[#52796F] text-xs font-bold transition-all shadow-2xs group">
                            <i class="fa-solid fa-envelope text-[#52796F] group-hover:text-white transition-colors"></i>
                            <span>Email Host</span>
                        </a>
                    @endif

                    @if($fbUrl)
                        <a href="{{ $fbUrl }}"
                           id="host-facebook-btn"
                           target="_blank"
                           rel="noopener noreferrer"
                           title="Visit {{ $hostName }}'s Facebook page"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#1877F2]/10 hover:bg-[#1877F2] text-[#1877F2] hover:text-white border border-[#1877F2]/20 hover:border-[#1877F2] text-xs font-bold transition-all shadow-2xs group">
                            <i class="fa-brands fa-facebook text-[#1877F2] group-hover:text-white transition-colors text-sm"></i>
                            <span>Facebook Page</span>
                            <i class="fa-solid fa-arrow-up-right-from-square text-[9px] opacity-70 group-hover:opacity-100"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Features Highlights -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 rounded-2xl bg-white border border-[#E3E9E5] flex items-start gap-3 shadow-2xs">
                    <i class="fa-solid fa-qrcode text-[#52796F] text-lg mt-0.5"></i>
                    <div>
                        <h4 class="text-xs font-bold text-[#26332F]">QR Payment Ready</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Supports GCash, Maya, and QR Ph direct transfers.</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-white border border-[#E3E9E5] flex items-start gap-3 shadow-2xs">
                    <i class="fa-solid fa-envelope-open-text text-[#84A98C] text-lg mt-0.5"></i>
                    <div>
                        <h4 class="text-xs font-bold text-[#26332F]">No Account Needed</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Instant booking code sent directly to your email.</p>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-white border border-[#E3E9E5] flex items-start gap-3 shadow-2xs">
                    <i class="fa-solid fa-shield-halved text-[#52796F] text-lg mt-0.5"></i>
                    <div>
                        <h4 class="text-xs font-bold text-[#26332F]">Verified Reservation</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Manager review and automated audit tracking.</p>
                    </div>
                </div>
            </div>

            <!-- Amenities -->
            @if($selectedAmenities || $unit->custom_amenities)
                <div class="pb-8 border-b border-[#E3E9E5]">
                    <h3 class="text-lg font-bold text-[#26332F] mb-4">What this place offers</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($selectedAmenities as $amenityKey)
                            <div class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-white border border-[#E3E9E5] shadow-2xs text-sm text-slate-600">
                                <i class="fa-solid {{ $amenityMap[$amenityKey]['icon'] }} text-[#52796F] w-4 text-center"></i>
                                {{ $amenityMap[$amenityKey]['label'] }}
                            </div>
                        @endforeach
                        @if($unit->custom_amenities)
                            <div class="flex items-start gap-3 px-4 py-3 rounded-2xl bg-white border border-[#E3E9E5] shadow-2xs text-sm text-slate-600 sm:col-span-2">
                                <i class="fa-solid fa-plus text-[#52796F] w-4 text-center mt-0.5"></i>
                                <span>{{ $unit->custom_amenities }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Good to know: expandable sections -->
            <div class="pb-8 border-b border-[#E3E9E5] space-y-3">
                <h3 class="text-lg font-bold text-[#26332F] mb-1">Good to know</h3>

                <!-- Property rules -->
                <details class="group rounded-2xl border border-[#E3E9E5] bg-white shadow-2xs overflow-hidden">
                    <summary class="flex items-center justify-between gap-3 px-5 py-4 cursor-pointer list-none">
                        <span class="flex items-center gap-3 text-sm font-bold text-[#26332F]">
                            <i class="fa-solid fa-list-check text-[#52796F]"></i>
                            Property rules
                        </span>
                        <span class="text-[11px] font-semibold text-[#52796F] flex items-center gap-1.5">
                            <span class="group-open:hidden">Show rules</span>
                            <span class="hidden group-open:inline">Hide rules</span>
                            <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform text-[10px]"></i>
                        </span>
                    </summary>
                    <ul class="px-5 pb-5 pt-1 border-t border-[#E3E9E5] space-y-3 text-sm text-slate-600">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-user-group text-[#52796F] text-xs mt-1"></i>
                            <span>Up to {{ $unit->capacity }} guest{{ $unit->capacity > 1 ? 's' : '' }} allowed per booking.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-id-card text-[#52796F] text-xs mt-1"></i>
                            <span>A valid government or school ID is required from the primary guest.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid {{ $petsAllowed ? 'fa-paw' : 'fa-ban' }} text-[#52796F] text-xs mt-1"></i>
                            <span>{{ $petsAllowed ? 'Pets are welcome in this unit.' : 'Pets are not allowed in this unit.' }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-hand-holding-heart text-[#52796F] text-xs mt-1"></i>
                            <span>The unit, appliances, and furnishings must be used responsibly in line with the Damage, Loss &amp; Property Responsibility Agreement.</span>
                        </li>
                    </ul>
                </details>

                <!-- Check-in instructions -->
                <details class="group rounded-2xl border border-[#E3E9E5] bg-white shadow-2xs overflow-hidden">
                    <summary class="flex items-center justify-between gap-3 px-5 py-4 cursor-pointer list-none">
                        <span class="flex items-center gap-3 text-sm font-bold text-[#26332F]">
                            <i class="fa-solid fa-key text-[#52796F]"></i>
                            Check-in instructions
                        </span>
                        <span class="text-[11px] font-semibold text-[#52796F] flex items-center gap-1.5">
                            <span class="group-open:hidden">Show instructions</span>
                            <span class="hidden group-open:inline">Hide instructions</span>
                            <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform text-[10px]"></i>
                        </span>
                    </summary>
                    <div class="px-5 pb-5 pt-1 border-t border-[#E3E9E5] space-y-3 text-sm text-slate-600">
                        <p class="flex items-start gap-2.5">
                            <i class="fa-solid fa-inbox text-[#52796F] text-xs mt-1"></i>
                            <span>Send a reservation request &mdash; once the manager approves it, your booking access code is emailed to you.</span>
                        </p>
                        <p class="flex items-start gap-2.5">
                            <i class="fa-solid fa-right-to-bracket text-[#52796F] text-xs mt-1"></i>
                            <span>Check-in after {{ $unit->check_in_time_label }} and check-out before {{ $unit->check_out_time_label }}, every day of your stay.</span>
                        </p>
                        <p class="flex items-start gap-2.5">
                            <i class="fa-solid fa-id-card text-[#52796F] text-xs mt-1"></i>
                            <span>Bring the valid ID you uploaded &mdash; it must match the reservation name.</span>
                        </p>
                        <p class="flex items-start gap-2.5">
                            <i class="fa-solid fa-map-location-dot text-[#52796F] text-xs mt-1"></i>
                            <span>The exact address and arrival steps are included in your confirmed booking voucher.</span>
                        </p>
                        @if($unit->location_notes)
                            <div class="p-3.5 rounded-xl bg-[#F5F7F5] border border-[#E3E9E5]">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Arrival &amp; location notes</span>
                                <span class="text-xs text-slate-600 leading-relaxed">{{ $unit->location_notes }}</span>
                            </div>
                        @endif
                    </div>
                </details>

                <!-- Cancellation terms -->
                <details class="group rounded-2xl border border-[#E3E9E5] bg-white shadow-2xs overflow-hidden">
                    <summary class="flex items-center justify-between gap-3 px-5 py-4 cursor-pointer list-none">
                        <span class="flex items-center gap-3 text-sm font-bold text-[#26332F]">
                            <i class="fa-solid fa-rotate-left text-[#52796F]"></i>
                            Cancellation terms
                        </span>
                        <span class="text-[11px] font-semibold text-[#52796F] flex items-center gap-1.5">
                            <span class="group-open:hidden">Show terms</span>
                            <span class="hidden group-open:inline">Hide terms</span>
                            <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform text-[10px]"></i>
                        </span>
                    </summary>
                    <ul class="px-5 pb-5 pt-1 border-t border-[#E3E9E5] space-y-3 text-sm text-slate-600">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-info text-[#52796F] text-xs mt-1"></i>
                            <span>Nothing is charged when you send a request &mdash; the manager reviews every reservation first.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-circle-check text-[#52796F] text-xs mt-1"></i>
                            <span>You may cancel your request before it is confirmed at no cost. If the manager declines it, no payment is due.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-money-bill-transfer text-[#52796F] text-xs mt-1"></i>
                            <span>After confirmation, cancellations are coordinated from your reservation page and reviewed case by case; any eligible payment is partially or fully refunded.</span>
                        </li>
                    </ul>
                </details>
            </div>

            <!-- Guest Reviews -->
            <div class="pb-8 border-b border-[#E3E9E5]">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-[#26332F]">Guest Reviews</h3>
                    @if($reviewCount > 0)
                        <span class="text-xs font-semibold text-[#26332F] bg-white px-3 py-1 rounded-full border border-[#E3E9E5] shadow-2xs flex items-center gap-1.5">
                            <i class="fa-solid fa-star text-amber-400"></i>
                            {{ number_format($averageRating, 1) }} &bull; {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}
                        </span>
                    @endif
                </div>

                @if($reviewCount > 0)
                    <div class="space-y-4">
                        @foreach($unit->reviews as $review)
                            <div class="p-5 rounded-2xl bg-white border border-[#E3E9E5] shadow-2xs">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-sm font-bold text-[#26332F]">{{ $review->renter_name }}</span>
                                    @include('partials.stars', ['rating' => $review->rating])
                                </div>
                                @if($review->description)
                                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $review->description }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 rounded-2xl bg-white border border-[#E3E9E5] shadow-2xs text-center">
                        <i class="fa-regular fa-comment-dots text-3xl text-slate-300"></i>
                        <p class="text-sm text-slate-500 mt-3">No reviews yet &mdash; be the first to stay here!</p>
                    </div>
                @endif
            </div>

            <!-- Map -->
            <div class="pb-8 border-b border-[#E3E9E5]">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-[#26332F]">Where you'll be</h3>
                        <p class="text-xs text-slate-500">{{ $areaLine ?: $unit->city }}, Philippines &bull; Approximate neighborhood preview</p>
                    </div>
                    <span class="text-xs font-semibold text-[#52796F] bg-[#52796F]/10 px-3 py-1 rounded-full border border-[#52796F]/20">
                        <i class="fa-solid fa-map-pin mr-1"></i> Interactive Map
                    </span>
                </div>

                <!-- Map Container -->
                <div class="relative rounded-3xl overflow-hidden border border-[#E3E9E5] shadow-xs z-10">
                    <div id="unit-detail-map" class="relative z-0 w-full h-80"></div>
                    <button type="button" id="map-locate-btn" class="absolute top-3 right-3 z-[1100] inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-md border border-white/30 backdrop-blur-md transition-all cursor-pointer">
                        <i class="fa-solid fa-location-crosshairs text-[11px]"></i>
                        <span>Check my location</span>
                    </button>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 mt-3 text-xs text-slate-500">
                    <span id="unit-locate-status" class="hidden font-semibold"></span>
                    @if($unit->latitude && $unit->longitude)
                        <span class="font-mono text-[11px] text-slate-400">Lat: {{ number_format($unit->latitude, 4) }}, Lng: {{ number_format($unit->longitude, 4) }}</span>
                    @endif
                </div>
            </div>

            <!-- Address details -->
            <div class="pb-8 border-b border-[#E3E9E5]">
                <h3 class="text-lg font-bold text-[#26332F] mb-4">Address details</h3>
                <div class="p-5 rounded-3xl bg-white border border-[#E3E9E5] shadow-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Region / Province</span>
                            <span class="text-slate-600">{{ $unit->province ?: 'Not specified' }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">City / Municipality</span>
                            <span class="text-slate-600">{{ $unit->city }}</span>
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Barangay</span>
                            <span class="text-slate-600">{{ $unit->barangay ?: 'Not specified' }}</span>
                        </div>
                        @if($unit->nearby_landmark)
                            <div class="sm:col-span-3">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Nearby Landmark</span>
                                <span class="text-slate-600">{{ $unit->nearby_landmark }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Privacy notice -->
            <div class="p-5 rounded-3xl bg-[#52796F]/5 border border-[#52796F]/15 flex items-start gap-3.5">
                <i class="fa-solid fa-shield-halved text-[#52796F] text-lg mt-0.5"></i>
                <div>
                    <h4 class="text-sm font-bold text-[#26332F]">Privacy notice</h4>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Your exact street address stays private and is shared only on your confirmed booking voucher. The map above shows an approximate neighborhood preview, and your ID upload is stored securely and reviewed only by the host.
                    </p>
                </div>
            </div>

        </div>

        <!-- Right: Sticky Booking Form Widget -->
        <div class="lg:col-span-1">
            <div class="lg:sticky lg:top-28 bg-white rounded-3xl border border-[#E3E9E5] shadow-xs hover:shadow-md transition-shadow p-6">

                <!-- Price Banner -->
                <div class="flex items-baseline justify-between pb-4 border-b border-[#E3E9E5]">
                    <div>
                        <span class="text-3xl font-black text-[#26332F]">₱{{ number_format($unit->price_per_night, 0) }}</span>
                        <span class="text-slate-500 text-sm font-medium"> / night</span>
                    </div>
                    @if($unit->cleaning_fee > 0)
                        <span class="text-xs text-slate-400">+ ₱{{ number_format($unit->cleaning_fee, 0) }} cleaning</span>
                    @endif
                </div>

                <!-- Stay Times & Extra Fees -->
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 pt-3 text-[11px] text-slate-500">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-right-to-bracket text-[#52796F]"></i> Check-in after {{ $unit->check_in_time_label }}</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-right-from-bracket text-[#52796F]"></i> Check-out before {{ $unit->check_out_time_label }}</span>
                    @if($unit->extra_guest_fee)
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-user-plus text-[#52796F]"></i> Extra guest fee ₱{{ number_format($unit->extra_guest_fee, 0) }} / guest</span>
                    @endif
                    @if($unit->security_deposit > 0)
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield-halved text-[#52796F]"></i> Refundable security deposit ₱{{ number_format($unit->security_deposit, 0) }}</span>
                    @endif
                </div>

                <!-- Booking Submission Form -->
                <form method="POST" action="{{ route('bookings.store') }}" id="booking-form" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf
                    <input type="hidden" name="unit_id" value="{{ $unit->id }}">

                    <!-- Compact stay selector: check-in, check-out, guests -->
                    <div class="border border-[#E3E9E5] rounded-2xl overflow-hidden focus-within:border-[#52796F] focus-within:ring-2 focus-within:ring-[#52796F]/15 transition-all">
                        <div class="grid grid-cols-2 divide-x divide-[#E3E9E5]">
                            <div class="p-3 bg-white">
                                <label for="check-in-date" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Check-in</label>
                                <input type="date" id="check-in-date" name="check_in_date" required min="{{ date('Y-m-d') }}" value="{{ $checkInDefault }}" class="w-full text-xs font-semibold text-[#26332F] bg-transparent focus:outline-hidden mt-0.5">
                            </div>
                            <div class="p-3 bg-white">
                                <label for="check-out-date" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Check-out</label>
                                <input type="date" id="check-out-date" name="check_out_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ $checkOutDefault }}" class="w-full text-xs font-semibold text-[#26332F] bg-transparent focus:outline-hidden mt-0.5">
                            </div>
                        </div>

                        <!-- Guests Selector -->
                        <div class="p-3 border-t border-[#E3E9E5] bg-white">
                            <label for="guest-count-select" class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Guests</label>
                            <select id="guest-count-select" name="guest_count" class="w-full text-xs font-semibold text-[#26332F] bg-transparent focus:outline-hidden mt-0.5">
                                @for($i = 1; $i <= $unit->capacity; $i++)
                                    <option value="{{ $i }}" {{ $initialGuests === $i ? 'selected' : '' }}>{{ $i }} guest{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <!-- Guest information (collapsible) -->
                    <details class="group rounded-2xl border border-[#E3E9E5] overflow-hidden" open>
                        <summary class="flex items-center justify-between gap-2 px-4 py-3.5 cursor-pointer list-none bg-white">
                            <span class="flex items-center gap-2 text-xs font-bold text-[#26332F]">
                                <i class="fa-solid fa-user-pen text-[#52796F]"></i>
                                Guest information
                            </span>
                            <span class="text-[10px] font-semibold text-[#52796F] flex items-center gap-1">
                                <span class="group-open:hidden">Fill in</span>
                                <span class="hidden group-open:inline">Collapse</span>
                                <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform text-[10px]"></i>
                            </span>
                        </summary>

                        <div class="px-4 pb-4 pt-3 border-t border-[#E3E9E5] bg-[#F5F7F5] space-y-3">
                            <div>
                                <label for="renter-name" class="block text-xs font-semibold text-slate-700 mb-1">Your Full Name *</label>
                                <input type="text" id="renter-name" name="renter_name" required placeholder="John Doe" value="{{ old('renter_name') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] bg-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">
                            </div>

                            <div>
                                <label for="renter-email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address *</label>
                                <input type="email" id="renter-email" name="renter_email" required placeholder="john@example.com" value="{{ old('renter_email') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] bg-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">
                                <span class="text-[10px] text-slate-400 mt-0.5 block">Your booking access code will be sent to this email.</span>
                            </div>

                            <div>
                                <label for="renter-phone" class="block text-xs font-semibold text-slate-700 mb-1">Phone Number (Optional)</label>
                                <input type="text" id="renter-phone" name="renter_phone" placeholder="+63 917 000 0000" value="{{ old('renter_phone') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] bg-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">
                            </div>

                            <div>
                                <label for="renter-facebook-url" class="block text-xs font-semibold text-slate-700 mb-1">Facebook Profile / Page Link (Optional)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#1877F2]">
                                        <i class="fa-brands fa-facebook text-sm"></i>
                                    </div>
                                    <input type="url" id="renter-facebook-url" name="renter_facebook_url" placeholder="https://facebook.com/your.profile" value="{{ old('renter_facebook_url') }}" class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] bg-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">
                                </div>
                                <span class="text-[10px] text-slate-400 mt-0.5 block">Shared with the host for guest verification.</span>
                            </div>

                            <div>
                                <label for="renter-id-document" class="block text-xs font-semibold text-slate-700 mb-1">Upload Valid ID * <span class="text-slate-400 font-normal">(Government / School ID)</span></label>
                                <input type="file" id="renter-id-document" name="renter_id_document" required accept=".pdf,image/png,image/jpeg" class="w-full px-3 py-2 rounded-xl border border-[#E3E9E5] text-xs text-slate-700 bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#52796F]/10 file:text-[#52796F] hover:file:bg-[#52796F]/20 cursor-pointer focus:outline-hidden">
                                <span class="text-[10px] text-slate-400 mt-0.5 block">PDF, JPG, or PNG up to 10 MB. Stored securely and reviewed only by the host.</span>
                            </div>
                        </div>
                    </details>

                    <!-- Special requests (collapsible) -->
                    <details class="group rounded-2xl border border-[#E3E9E5] overflow-hidden">
                        <summary class="flex items-center justify-between gap-2 px-4 py-3.5 cursor-pointer list-none bg-white">
                            <span class="flex items-center gap-2 text-xs font-bold text-[#26332F]">
                                <i class="fa-solid fa-comment-dots text-[#52796F]"></i>
                                Special requests
                            </span>
                            <span class="text-[10px] font-semibold text-[#52796F] flex items-center gap-1">
                                <span class="group-open:hidden">Add a note</span>
                                <span class="hidden group-open:inline">Collapse</span>
                                <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform text-[10px]"></i>
                            </span>
                        </summary>

                        <div class="px-4 pb-4 pt-3 border-t border-[#E3E9E5] bg-[#F5F7F5]">
                            <label for="special-requests" class="block text-xs font-semibold text-slate-700 mb-1">Message to the host (Optional)</label>
                            <textarea id="special-requests" name="special_requests" rows="3" placeholder="Late check-in, extra towels, dietary notes..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#E3E9E5] text-xs text-[#26332F] bg-white focus:border-[#52796F] focus:ring-2 focus:ring-[#52796F]/15 focus:outline-hidden">{{ old('special_requests') }}</textarea>
                        </div>
                    </details>

                    <!-- Digital Damage, Loss & Property Responsibility Agreement -->
                    <div class="rounded-2xl border border-[#E3E9E5] bg-[#F5F7F5] overflow-hidden">
                        <details class="group">
                            <summary class="flex items-center justify-between gap-2 px-3.5 py-3 cursor-pointer list-none">
                                <span class="flex items-center gap-2 text-xs font-bold text-[#26332F]">
                                    <i class="fa-solid fa-file-shield text-[#52796F]"></i>
                                    Damage, Loss &amp; Property Responsibility Agreement
                                </span>
                                <span class="text-[10px] font-semibold text-[#52796F] flex items-center gap-1">
                                    <span class="group-open:hidden">Read full terms</span>
                                    <span class="hidden group-open:inline">Hide terms</span>
                                    <i class="fa-solid fa-chevron-down group-open:rotate-180 transition-transform text-[10px]"></i>
                                </span>
                            </summary>
                            <div class="px-3.5 pb-3.5 max-h-64 overflow-y-auto bg-white/60 border-t border-[#E3E9E5] pt-3">
                                @include('partials.renter-agreement')
                            </div>
                        </details>

                        <label for="agreement-accepted" class="flex items-start gap-2.5 px-3.5 py-3 border-t border-[#E3E9E5] bg-white cursor-pointer">
                            <input type="checkbox" id="agreement-accepted" name="agreement_accepted" value="1" required {{ old('agreement_accepted') ? 'checked' : '' }} class="mt-0.5 rounded text-[#52796F] focus:ring-[#52796F]">
                            <span class="text-[11px] text-slate-600 leading-relaxed">
                                I have read and agree to the <strong class="text-[#26332F]">Damage, Loss &amp; Property Responsibility Agreement</strong> and accept responsibility for loss or damage caused by my negligence, misuse, or intentional actions.
                            </span>
                        </label>
                    </div>

                    <!-- Booking summary before submission -->
                    <div class="rounded-2xl border border-[#E3E9E5] overflow-hidden">
                        <div class="px-4 py-3 bg-[#52796F]/5 border-b border-[#E3E9E5] flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-[#26332F]">
                                <i class="fa-solid fa-receipt text-[#52796F] mr-1.5"></i>Booking summary
                            </span>
                            <span id="summary-nights-chip" class="text-[10px] font-bold text-[#52796F] bg-white px-2 py-0.5 rounded-full border border-[#52796F]/20">{{ $initialNights }} night{{ $initialNights > 1 ? 's' : '' }}</span>
                        </div>

                        <div class="px-4 py-3 space-y-2 text-xs text-slate-600">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-slate-500">Check-in</span>
                                <span id="summary-check-in" class="font-semibold text-[#26332F]">{{ date('D, M j', strtotime($checkInDefault)) }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-slate-500">Check-out</span>
                                <span id="summary-check-out" class="font-semibold text-[#26332F]">{{ date('D, M j', strtotime($checkOutDefault)) }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-slate-500">Guests</span>
                                <span id="summary-guests" class="font-semibold text-[#26332F]">{{ $initialGuests }} guest{{ $initialGuests > 1 ? 's' : '' }}</span>
                            </div>

                            <div class="pt-2.5 mt-1 border-t border-dashed border-[#E3E9E5] space-y-2">
                                <div class="flex items-center justify-between gap-3">
                                    <span id="rate-calc-label">₱{{ number_format($unit->price_per_night, 0) }} &times; {{ $initialNights }} night{{ $initialNights > 1 ? 's' : '' }}</span>
                                    <span id="rate-calc-total" class="font-semibold text-[#26332F]">₱{{ number_format($unit->price_per_night * $initialNights, 2) }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span>Cleaning fee</span>
                                    <span class="font-semibold text-[#26332F]">₱{{ number_format($unit->cleaning_fee, 2) }}</span>
                                </div>
                                @if($unit->security_deposit > 0)
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="flex items-center gap-1.5">Security deposit <span class="text-[9px] font-bold uppercase tracking-wider text-[#52796F] bg-[#52796F]/10 px-1.5 py-0.5 rounded">Refundable</span></span>
                                        <span class="font-semibold text-[#26332F]">₱{{ number_format($unit->security_deposit, 2) }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="pt-2.5 mt-1 border-t border-[#E3E9E5] flex items-center justify-between gap-3">
                                <span class="text-sm font-bold text-[#26332F]">Total (PHP)</span>
                                <span id="grand-total-amount" class="text-lg font-black text-[#52796F]">₱{{ number_format(($unit->price_per_night * $initialNights) + $unit->cleaning_fee + $unit->security_deposit, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Reservation button: sticky bar on mobile -->
                    <div class="sticky bottom-0 z-40 -mx-6 px-6 py-3.5 bg-white/95 backdrop-blur-md border-t border-[#E3E9E5] rounded-b-3xl lg:static lg:mx-0 lg:px-0 lg:py-0 lg:bg-transparent lg:backdrop-blur-none lg:border-t-0 lg:rounded-none">
                        <div class="flex items-center justify-between gap-3 pb-3 lg:hidden">
                            <span class="text-xs font-semibold text-slate-500">Total</span>
                            <span id="sticky-total-amount" class="text-lg font-black text-[#26332F]">₱{{ number_format(($unit->price_per_night * $initialNights) + $unit->cleaning_fee + $unit->security_deposit, 2) }}</span>
                        </div>

                        <button type="submit" id="submit-booking-btn" class="w-full py-3.5 px-6 rounded-2xl bg-[#52796F] hover:bg-[#416259] text-white font-bold text-sm shadow-xs hover:shadow-md transition-all cursor-pointer flex items-center justify-center gap-2">
                            <i class="fa-solid fa-bolt"></i>
                            <span>Request to Reserve</span>
                        </button>

                        <p class="text-center text-[11px] text-slate-400 mt-2">
                            You won't be charged yet. The manager will review your request.
                        </p>
                    </div>
                </form>

            </div>
        </div>

    </div>

</div>

<!-- Full-screen Photo Lightbox -->
<div id="photo-lightbox" class="fixed inset-0 z-[100] hidden bg-black/95 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Photo gallery">
    <div class="absolute top-4 left-4 z-20 bg-black/55 backdrop-blur-md text-white text-xs font-semibold px-3 py-1.5 rounded-full border border-white/15">
        <span id="lightbox-counter">1 / 1</span>
    </div>

    <button type="button"
            id="lightbox-close-btn"
            class="absolute top-4 right-4 z-20 w-10 h-10 rounded-full bg-white/10 hover:bg-white/25 text-white border border-white/25 flex items-center justify-center transition-all cursor-pointer"
            title="Close gallery"
            aria-label="Close photo gallery">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <button type="button"
            id="lightbox-prev-btn"
            class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white border border-white/25 flex items-center justify-center transition-all cursor-pointer hover:scale-110"
            title="Previous photo"
            aria-label="Previous photo">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <button type="button"
            id="lightbox-next-btn"
            class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white border border-white/25 flex items-center justify-center transition-all cursor-pointer hover:scale-110"
            title="Next photo"
            aria-label="Next photo">
        <i class="fa-solid fa-chevron-right"></i>
    </button>

    <div id="lightbox-stage" class="absolute inset-0 flex items-center justify-center px-4 sm:px-16 pb-24 pt-16">
        <img id="lightbox-image" src="" alt="" class="max-w-full max-h-full object-contain rounded-xl shadow-2xl select-none">
    </div>

    <div id="lightbox-caption" class="absolute bottom-[76px] left-1/2 -translate-x-1/2 z-20 text-white/85 text-xs font-medium px-3.5 py-1.5 rounded-full bg-black/50 backdrop-blur-md border border-white/10 max-w-[85%] truncate text-center"></div>

    <!-- Filmstrip of every photo -->
    <div id="lightbox-filmstrip" class="absolute bottom-0 inset-x-0 z-20 flex items-center justify-center gap-2 overflow-x-auto no-scrollbar px-4 py-3 bg-black/70 border-t border-white/10"></div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 0. Photo showcase carousel + full-screen lightbox
    (function initGallery() {
        const gallery = @json($galleryJson);
        const slides = document.querySelectorAll('.showcase-slide');
        const dots = document.querySelectorAll('.showcase-dot');
        const counterBadge = document.getElementById('slide-counter-badge');
        const captionEl = document.getElementById('slide-caption');
        const container = document.getElementById('unit-showcase-carousel');
        const prevBtn = document.getElementById('showcase-prev-btn');
        const nextBtn = document.getElementById('showcase-next-btn');

        let currentIndex = 0;
        let timer = null;
        const intervalMs = 3500;

        function jumpToSlide(index) {
            if (index < 0) index = slides.length - 1;
            if (index >= slides.length) index = 0;

            slides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.remove('opacity-0', 'scale-105', 'z-0', 'pointer-events-none');
                    slide.classList.add('opacity-100', 'scale-100', 'z-10');
                } else {
                    slide.classList.remove('opacity-100', 'scale-100', 'z-10');
                    slide.classList.add('opacity-0', 'scale-105', 'z-0', 'pointer-events-none');
                }
            });

            dots.forEach((dot, i) => {
                if (i === index) {
                    dot.classList.add('w-5', 'bg-white');
                    dot.classList.remove('bg-white/40');
                } else {
                    dot.classList.remove('w-5', 'bg-white');
                    dot.classList.add('bg-white/40');
                }
            });

            if (counterBadge) {
                counterBadge.textContent = `${index + 1} / ${slides.length}`;
            }

            if (captionEl && slides[index]) {
                const cap = slides[index].getAttribute('data-caption');
                captionEl.textContent = cap || @json($unit->unit_name);
            }

            currentIndex = index;
        }

        window.jumpToSlide = jumpToSlide;

        function startTimer() {
            stopTimer();
            if (slides.length <= 1) return;
            timer = setInterval(() => {
                jumpToSlide(currentIndex + 1);
            }, intervalMs);
        }

        function stopTimer() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        startTimer();

        if (container) {
            container.addEventListener('mouseenter', stopTimer);
            container.addEventListener('mouseleave', startTimer);
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                jumpToSlide(currentIndex - 1);
                startTimer();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                jumpToSlide(currentIndex + 1);
                startTimer();
            });
        }

        dots.forEach((dot) => {
            dot.addEventListener('click', (e) => {
                e.stopPropagation();
                const target = parseInt(dot.getAttribute('data-slide-target'), 10);
                jumpToSlide(target);
                startTimer();
            });
        });

        // ---- Lightbox ----
        const lightbox = document.getElementById('photo-lightbox');
        const lightboxImage = document.getElementById('lightbox-image');
        const lightboxCaption = document.getElementById('lightbox-caption');
        const lightboxCounter = document.getElementById('lightbox-counter');
        const lightboxFilmstrip = document.getElementById('lightbox-filmstrip');
        const lightboxCloseBtn = document.getElementById('lightbox-close-btn');
        const lightboxPrevBtn = document.getElementById('lightbox-prev-btn');
        const lightboxNextBtn = document.getElementById('lightbox-next-btn');
        const lightboxStage = document.getElementById('lightbox-stage');

        let lightboxIndex = 0;
        let lastFocusedElement = null;

        // Build the filmstrip once
        gallery.forEach((photo, index) => {
            const thumb = document.createElement('button');
            thumb.type = 'button';
            thumb.className = 'shrink-0 w-14 h-10 rounded-lg overflow-hidden border-2 border-transparent opacity-60 hover:opacity-100 transition-all cursor-pointer';
            thumb.title = photo.caption || 'Photo ' + (index + 1);
            thumb.setAttribute('aria-label', 'Show photo ' + (index + 1));

            const img = document.createElement('img');
            img.src = photo.url;
            img.alt = photo.caption || '';
            img.loading = 'lazy';
            img.className = 'w-full h-full object-cover';

            thumb.appendChild(img);
            thumb.addEventListener('click', () => showLightboxSlide(index));
            lightboxFilmstrip.appendChild(thumb);
        });

        function showLightboxSlide(index) {
            if (gallery.length === 0) return;
            if (index < 0) index = gallery.length - 1;
            if (index >= gallery.length) index = 0;
            lightboxIndex = index;

            const photo = gallery[index];
            lightboxImage.src = photo.url;
            lightboxImage.alt = photo.caption || '';
            lightboxCaption.textContent = photo.caption || '';
            lightboxCaption.classList.toggle('hidden', !photo.caption);
            lightboxCounter.textContent = `${index + 1} / ${gallery.length}`;

            Array.from(lightboxFilmstrip.children).forEach((thumb, i) => {
                thumb.classList.toggle('border-white', i === index);
                thumb.classList.toggle('border-transparent', i !== index);
                thumb.classList.toggle('opacity-100', i === index);
                thumb.classList.toggle('opacity-60', i !== index);
            });
        }

        function openLightbox(index) {
            if (gallery.length === 0) return;
            lastFocusedElement = document.activeElement;
            showLightboxSlide(index);
            lightbox.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            stopTimer();
            lightboxCloseBtn.focus();
        }

        function closeLightbox() {
            lightbox.classList.add('hidden');
            document.body.style.overflow = '';
            startTimer();
            if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            }
        }

        window.openLightbox = openLightbox;

        // Any gallery element can launch the lightbox
        document.querySelectorAll('[data-lightbox-index]').forEach((el) => {
            const launch = (e) => {
                if (el.hasAttribute('data-stop-prop')) {
                    e.stopPropagation();
                }
                openLightbox(parseInt(el.getAttribute('data-lightbox-index'), 10) || 0);
            };
            el.addEventListener('click', launch);
            if (el.getAttribute('role') === 'button') {
                el.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        launch(e);
                    }
                });
            }
        });

        // Clicking the main photo opens the lightbox at the featured slide
        if (container) {
            container.addEventListener('click', (e) => {
                if (e.target.closest('button')) return;
                openLightbox(currentIndex);
            });
            container.addEventListener('keydown', (e) => {
                if ((e.key === 'Enter' || e.key === ' ') && e.target === container) {
                    e.preventDefault();
                    openLightbox(currentIndex);
                }
            });
        }

        lightboxCloseBtn.addEventListener('click', closeLightbox);
        lightboxPrevBtn.addEventListener('click', () => showLightboxSlide(lightboxIndex - 1));
        lightboxNextBtn.addEventListener('click', () => showLightboxSlide(lightboxIndex + 1));
        lightboxStage.addEventListener('click', closeLightbox);
        lightboxFilmstrip.addEventListener('click', (e) => e.stopPropagation());

        document.addEventListener('keydown', (e) => {
            if (lightbox.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') showLightboxSlide(lightboxIndex - 1);
            if (e.key === 'ArrowRight') showLightboxSlide(lightboxIndex + 1);
        });
    })();

    // 1. Google Maps / Leaflet Map Initialization (Focused on Davao City default)
    const defaultLat = {{ $unit->latitude ?: 7.0736 }};
    const defaultLng = {{ $unit->longitude ?: 125.6110 }};
    const propertyTitle = @json($unit->unit_name);
    const googleMapsApiKey = @json($googleMapsApiKey);

    if (googleMapsApiKey && typeof google !== 'undefined' && google.maps) {
        // Render via Google Maps JavaScript API
        const mapOptions = {
            center: { lat: defaultLat, lng: defaultLng },
            zoom: 14,
            styles: [
                { featureType: "poi", elementType: "labels", stylers: [{ visibility: "off" }] }
            ]
        };
        const gMap = new google.maps.Map(document.getElementById('unit-detail-map'), mapOptions);
        new google.maps.Marker({
            position: { lat: defaultLat, lng: defaultLng },
            map: gMap,
            title: propertyTitle,
            animation: google.maps.Animation.DROP
        });
    } else {
        // Render via Leaflet (Smooth OpenStreetMap Fallback)
        const map = L.map('unit-detail-map').setView([defaultLat, defaultLng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const customIcon = L.divIcon({
            className: 'custom-pin',
            html: `<div style="background-color: #52796F; color: white; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.2); border: 2px solid white;"><i class="fa-solid fa-house" style="font-size: 16px;"></i></div>`,
            iconSize: [36, 36],
            iconAnchor: [18, 18]
        });

        L.marker([defaultLat, defaultLng], { icon: customIcon }).addTo(map)
            .bindPopup(`<b style="font-family: 'Plus Jakarta Sans', sans-serif;">${propertyTitle}</b><br><span style="font-size: 11px; color: #64748b;">${@json($unit->city)}, Philippines</span>`)
            .openPopup();

        window.initUserLocation({
            map: map,
            lat: defaultLat,
            lng: defaultLng,
            label: propertyTitle,
            buttonIds: ['map-locate-btn'],
            statusId: 'unit-locate-status',
            scrollTargetId: 'unit-detail-map',
        });
    }

    // 2. Dynamic Price Calculator + Booking Summary
    const checkInInput = document.getElementById('check-in-date');
    const checkOutInput = document.getElementById('check-out-date');
    const guestSelect = document.getElementById('guest-count-select');
    const rateCalcLabel = document.getElementById('rate-calc-label');
    const rateCalcTotal = document.getElementById('rate-calc-total');
    const grandTotalAmount = document.getElementById('grand-total-amount');
    const stickyTotalAmount = document.getElementById('sticky-total-amount');
    const summaryCheckIn = document.getElementById('summary-check-in');
    const summaryCheckOut = document.getElementById('summary-check-out');
    const summaryGuests = document.getElementById('summary-guests');
    const summaryNightsChip = document.getElementById('summary-nights-chip');
    const pricePerNight = {{ $unit->price_per_night }};
    const cleaningFee = {{ $unit->cleaning_fee }};
    const securityDeposit = {{ $unit->security_deposit ?? 0 }};

    function formatDateLabel(value) {
        const date = new Date(value + 'T00:00:00');
        if (isNaN(date.getTime())) return '—';
        return date.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
    }

    function formatPeso(amount) {
        return '₱' + amount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function updateSummaryGuests() {
        if (!guestSelect || !summaryGuests) return;
        const count = parseInt(guestSelect.value, 10) || 1;
        summaryGuests.textContent = `${count} guest${count > 1 ? 's' : ''}`;
    }

    function recalculatePrice() {
        const inDate = new Date(checkInInput.value + 'T00:00:00');
        const outDate = new Date(checkOutInput.value + 'T00:00:00');

        if (summaryCheckIn) summaryCheckIn.textContent = formatDateLabel(checkInInput.value);
        if (summaryCheckOut) summaryCheckOut.textContent = formatDateLabel(checkOutInput.value);
        updateSummaryGuests();

        if (!isNaN(inDate.getTime()) && !isNaN(outDate.getTime()) && outDate > inDate) {
            const diffTime = Math.abs(outDate - inDate);
            const nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            const subtotal = nights * pricePerNight;
            const grandTotal = subtotal + cleaningFee + securityDeposit;
            const nightLabel = `${nights} night${nights > 1 ? 's' : ''}`;

            rateCalcLabel.innerHTML = `₱${pricePerNight.toLocaleString()} &times; ${nightLabel}`;
            rateCalcTotal.innerText = formatPeso(subtotal);
            grandTotalAmount.innerText = formatPeso(grandTotal);
            if (stickyTotalAmount) stickyTotalAmount.innerText = formatPeso(grandTotal);
            if (summaryNightsChip) summaryNightsChip.textContent = nightLabel;
        }
    }

    checkInInput.addEventListener('change', function() {
        // Ensure checkout is at least day after checkin
        const nextDay = new Date(this.value + 'T00:00:00');
        nextDay.setDate(nextDay.getDate() + 1);
        checkOutInput.min = nextDay.toISOString().split('T')[0];
        if (new Date(checkOutInput.value + 'T00:00:00') <= new Date(this.value + 'T00:00:00')) {
            checkOutInput.value = checkOutInput.min;
        }
        recalculatePrice();
    });

    checkOutInput.addEventListener('change', recalculatePrice);
    if (guestSelect) guestSelect.addEventListener('change', updateSummaryGuests);

    // Reveal collapsed sections when a required field inside them fails validation
    document.addEventListener('invalid', function(e) {
        const details = e.target.closest ? e.target.closest('details') : null;
        if (details && !details.open) {
            details.open = true;
            setTimeout(() => e.target.focus(), 0);
        }
    }, true);
});
</script>
@endpush

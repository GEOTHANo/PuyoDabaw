@php
    $profile = $unit->manager->managerProfile;
    $hasPhotos = $unit->images->isNotEmpty();
@endphp
<a href="{{ route('units.show', $unit) }}"
   class="group smooth-hover-lift flex flex-col bg-white rounded-2xl sm:rounded-3xl overflow-hidden border border-[#E3E9E5] hover:border-[#84A98C] shadow-xs hover:shadow-[0_18px_40px_-15px_rgba(38,51,47,0.18)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#52796F]"
   title="{{ $unit->unit_name }}">

    <!-- Photo -->
    <div class="relative aspect-4/3 w-full overflow-hidden bg-slate-100">
        @if($hasPhotos)
            <img src="{{ $unit->primary_image_url }}"
                 alt="{{ $unit->unit_name }}"
                 loading="lazy"
                 class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 ease-out pointer-events-none"></div>
        @else
            <div class="w-full h-full bg-gradient-to-br from-[#E3E9E5] to-[#F5F7F5] flex flex-col items-center justify-center gap-1.5 sm:gap-2 text-[#52796F] transition-transform duration-500 ease-out group-hover:scale-105">
                <i class="fa-regular fa-images text-2xl sm:text-3xl"></i>
                <span class="text-[10px] sm:text-[11px] font-semibold text-slate-500">Photos coming soon</span>
            </div>
        @endif

        <!-- Property type -->
        <span class="absolute top-2 left-2 sm:top-3 sm:left-3 max-w-[60%] bg-white/95 backdrop-blur-xs px-2 py-0.5 sm:px-3 sm:py-1 rounded-full text-[9px] sm:text-[11px] font-bold text-[#26332F] border border-[#E3E9E5] shadow-xs flex items-center gap-1 sm:gap-1.5">
            <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-[#52796F] shrink-0"></span>
            <span class="truncate">{{ $unit->unitType->type_name }}</span>
        </span>

        <!-- Verified host -->
        @if($profile?->isVerified())
            <span class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-[#52796F]/90 backdrop-blur-xs text-white px-1.5 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-bold shadow-xs flex items-center gap-1">
                <i class="fa-solid fa-circle-check"></i>
                <span class="hidden sm:inline">Verified Host</span>
                <span class="sm:hidden">Verified</span>
            </span>
        @endif
    </div>

    <!-- Details -->
    <div class="p-3 sm:p-5 flex-1 flex flex-col">
        <h3 class="font-bold text-[#26332F] text-xs sm:text-base leading-snug line-clamp-1 group-hover:text-[#52796F] transition-colors duration-300 ease-out">
            {{ $unit->unit_name }}
        </h3>

        <p class="text-[11px] sm:text-xs text-slate-500 mt-1 sm:mt-1.5 flex items-center gap-1 sm:gap-1.5 min-w-0">
            <i class="fa-solid fa-location-dot text-[#52796F] shrink-0"></i>
            <span class="truncate">{{ $unit->city }}{{ $unit->province ? ', ' . $unit->province : '' }}</span>
        </p>

        <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5 sm:mt-1 flex items-center gap-1 sm:gap-1.5 min-w-0">
            <i class="fa-solid fa-users text-[#84A98C] shrink-0"></i>
            <span class="truncate">Up to {{ $unit->capacity }} guest{{ $unit->capacity > 1 ? 's' : '' }}</span>
        </p>

        <div class="mt-auto pt-2.5 sm:pt-4 border-t border-[#E3E9E5]/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3">
            <div class="leading-none">
                <span class="text-sm sm:text-lg font-black text-[#26332F]">₱{{ number_format($unit->price_per_night, 0) }}</span>
                <span class="text-[10px] sm:text-xs text-slate-500 font-medium"> / night</span>
            </div>

            <span class="inline-flex items-center justify-center gap-1.5 w-full sm:w-auto text-[11px] sm:text-xs font-bold text-white bg-[#52796F] group-hover:bg-[#416259] py-1.5 sm:py-2 px-3 sm:px-4 rounded-xl shadow-xs transition-all duration-300 ease-out">
                <span>View &amp; Book</span>
                <i class="fa-solid fa-arrow-right text-[9px] sm:text-[10px] group-hover:translate-x-1 transition-transform duration-300 ease-out"></i>
            </span>
        </div>
    </div>
</a>

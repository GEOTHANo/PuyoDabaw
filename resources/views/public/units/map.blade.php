@extends('layouts.app')

@section('title', 'Nearby Stays Map - Puyo Dabaw')

@section('content')
<div class="max-w-8xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-[#26332F] tracking-tight">Explore nearby stays</h1>
            <p class="text-xs text-slate-500 mt-1">View all active stays on the map and see how far they are from you.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <button type="button" id="map-show-all-btn" class="hidden inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white text-[#26332F] hover:bg-slate-50 text-xs font-bold border border-[#E3E9E5] shadow-xs transition-all">
                <i class="fa-solid fa-earth-asia"></i>
                <span>Show all stays</span>
            </button>
            <button type="button" id="map-locate-btn" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-[#52796F] hover:bg-[#416259] text-white text-xs font-bold shadow-xs transition-all">
                <i class="fa-solid fa-location-crosshairs"></i>
                <span>Check my location</span>
            </button>
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl bg-white text-[#26332F] hover:bg-slate-50 text-xs font-bold border border-[#E3E9E5] shadow-xs transition-all">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Back to list</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-[#E3E9E5] shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E3E9E5] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-500">
            <span><i class="fa-solid fa-location-dot text-[#52796F]"></i> Showing {{ count($units) }} active stay(s).</span>
            <span id="map-locate-status" class="hidden font-semibold"></span>
        </div>
        <div id="units-map" class="w-full h-[calc(100vh-16rem)] min-h-[420px] z-10"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof L === 'undefined' || typeof initUserLocation === 'undefined') {
        return;
    }

    const units = @json($units, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    if (units.length === 0) {
        document.getElementById('units-map').innerHTML = '<div class="w-full h-full flex items-center justify-center text-xs text-slate-500">No active units to display.</div>';
        return;
    }

    const davaoView = [7.1907, 125.4553];
    const map = L.map('units-map').setView(davaoView, 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    const bounds = L.latLngBounds([]);
    const unitIcon = L.divIcon({
        className: 'custom-pin',
        html: '<div style="background-color: #52796F; color: white; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.2); border: 2px solid white;"><i class="fa-solid fa-house" style="font-size: 14px;"></i></div>',
        iconSize: [34, 34],
        iconAnchor: [17, 17],
    });

    units.forEach((unit) => {
        if (unit.lat === null || unit.lng === null) {
            return;
        }
        const marker = L.marker([unit.lat, unit.lng], { icon: unitIcon }).addTo(map);
        const popupContent = '<div class="max-w-[220px] font-sans">' +
            '<img src="' + unit.image + '" alt="' + unit.name + '" class="w-full h-24 object-cover rounded-xl mb-2">' +
            '<a href="' + unit.url + '" class="font-semibold text-sm text-[#26332F] hover:text-[#52796F]">' + unit.name + '</a>' +
            '<p class="text-[11px] text-slate-500 mt-0.5"><i class="fa-solid fa-location-dot"></i> ' + unit.city + '</p>' +
            '<p class="text-[11px] text-slate-600 mt-1">₱' + Number(unit.price).toLocaleString() + ' / night &bull; up to ' + unit.capacity + '</p>' +
            '</div>';
        marker.bindPopup(popupContent);
        bounds.extend([unit.lat, unit.lng]);
    });

    if (bounds.isValid() && !map.getBounds().contains(bounds)) {
        const showAllBtn = document.getElementById('map-show-all-btn');
        showAllBtn.classList.remove('hidden');
        showAllBtn.addEventListener('click', function () {
            map.fitBounds(bounds.pad(0.1));
        });
    }

    // Use first unit as reference for distance comparison
    const first = units.find((u) => u.lat !== null && u.lng !== null) || units[0];
    window.initUserLocation({
        map: map,
        lat: first.lat,
        lng: first.lng,
        label: 'your location',
        buttonId: 'map-locate-btn',
        statusId: 'map-locate-status',
    });
});
</script>
@endpush

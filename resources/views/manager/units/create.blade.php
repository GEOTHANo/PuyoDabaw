@extends('layouts.portal')

@section('title', 'Add Rental Property - Airbnb')
@section('header_title', 'Add New Rental Property')

@section('content')
<div class="max-w-4xl mx-auto lg:mx-0 lg:max-w-none space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-white">List a New Property</h1>
            <p class="text-xs text-slate-400 mt-0.5">Fill in property details, configure Google Maps coordinates pin, and upload photos.</p>
        </div>
        <a href="{{ route('manager.units.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Back to Properties
        </a>
    </div>

    <form method="POST" action="{{ route('manager.units.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- General Info Card -->
        <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                <i class="fa-solid fa-house"></i> Property Overview
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="unit_name" class="block text-xs font-semibold text-slate-300 mb-1">Property Name / Title *</label>
                    <input type="text" id="unit_name" name="unit_name" required value="{{ old('unit_name') }}" placeholder="e.g. Modern Cliffside Ocean Villa" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="unit_type_id" class="block text-xs font-semibold text-slate-300 mb-1">Property Category *</label>
                    <select id="unit_type_id" name="unit_type_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                        <option value="">Select a Category</option>
                        @foreach($unitTypes as $type)
                            <option value="{{ $type->id }}" {{ old('unit_type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->type_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-300 mb-1">Publication Status *</label>
                    <select id="status" name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                        <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Publicly Listed)</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (Archived)</option>
                        <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-xs font-semibold text-slate-300 mb-1">Description & Features</label>
                    <textarea id="description" name="description" rows="4" placeholder="Detail the property layout, unique views, amenities, beach proximity, and comforts..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Google Maps Location Configuration Card -->
        <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                    <i class="fa-solid fa-location-dot"></i> Google Maps Platform Location Pin
                </h3>
                <span class="text-[11px] text-slate-400">Click or drag pin on map to set coordinates</span>
            </div>

            <!-- Address & City -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="province" class="block text-xs font-semibold text-slate-300 mb-1">Province *</label>
                    <select id="province" name="province" required data-address-level="province" data-selected="{{ old('province') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden" disabled>
                        <option value="">Loading provinces&hellip;</option>
                    </select>
                </div>

                <div>
                    <label for="city" class="block text-xs font-semibold text-slate-300 mb-1">City / Municipality *</label>
                    <select id="city" name="city" required data-address-level="city" data-selected="{{ old('city', 'Davao City') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden" disabled>
                        <option value="">Select province first</option>
                    </select>
                </div>

                <div>
                    <label for="barangay" class="block text-xs font-semibold text-slate-300 mb-1">Barangay *</label>
                    <select id="barangay" name="barangay" required data-address-level="barangay" data-selected="{{ old('barangay') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden" disabled>
                        <option value="">Select city first</option>
                    </select>
                </div>

                <div>
                    <label for="address" class="block text-xs font-semibold text-slate-300 mb-1">Full Street Address *</label>
                    <input type="text" id="address" name="address" required value="{{ old('address') }}" placeholder="e.g. J.P. Laurel Ave, Bajada, Davao City" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div class="sm:col-span-2">
                    <label for="nearby_landmark" class="block text-xs font-semibold text-slate-300 mb-1">Nearby Landmark (Optional)</label>
                    <input type="text" id="nearby_landmark" name="nearby_landmark" value="{{ old('nearby_landmark') }}" placeholder="e.g. Across from Abreeza Mall" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>
            </div>

            <!-- Interactive Map Picker -->
            <div class="space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span id="geocode-status" class="text-slate-400 text-[11px] flex items-center gap-1.5">
                        <i class="fa-solid fa-map-pin text-rose-500"></i> Map focused on Davao City. Typing your address will automatically update the pin.
                    </span>
                    <button type="button" onclick="centerOnDavao()" class="text-rose-400 hover:text-rose-300 text-xs font-semibold hover:underline flex items-center gap-1">
                        <i class="fa-solid fa-crosshairs"></i> Reset to Davao City Center
                    </button>
                </div>
                <div id="manager-map-picker" class="w-full h-80 rounded-xl overflow-hidden border border-slate-700 relative z-10"></div>
                <div class="flex items-center justify-between text-[11px] text-slate-400">
                    <span>Double-click or drag the pin to pinpoint the exact property location.</span>
                    <button type="button" onclick="triggerManualGeocode()" class="text-rose-400 hover:underline">
                        <i class="fa-solid fa-arrows-rotate mr-1"></i> Update Pin from Address
                    </button>
                </div>
            </div>

            <!-- Coordinates & Place ID Hidden/Visible Inputs -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                <div>
                    <label for="latitude" class="block text-[11px] font-semibold text-slate-400 mb-1">Latitude</label>
                    <input type="number" step="0.0000001" id="latitude" name="latitude" value="{{ old('latitude', '7.0736') }}" class="w-full px-3 py-2 rounded-lg border border-slate-700 bg-slate-950 text-xs font-mono text-slate-200">
                </div>

                <div>
                    <label for="longitude" class="block text-[11px] font-semibold text-slate-400 mb-1">Longitude</label>
                    <input type="number" step="0.0000001" id="longitude" name="longitude" value="{{ old('longitude', '125.6110') }}" class="w-full px-3 py-2 rounded-lg border border-slate-700 bg-slate-950 text-xs font-mono text-slate-200">
                </div>

                <div>
                    <label for="map_place_id" class="block text-[11px] font-semibold text-slate-400 mb-1">Google Place ID (Optional)</label>
                    <input type="text" id="map_place_id" name="map_place_id" value="{{ old('map_place_id') }}" placeholder="ChIJ..." class="w-full px-3 py-2 rounded-lg border border-slate-700 bg-slate-950 text-xs font-mono text-slate-200">
                </div>
            </div>

            <div>
                <label for="location_notes" class="block text-xs font-semibold text-slate-300 mb-1">Arrival & Direction Notes</label>
                <textarea id="location_notes" name="location_notes" rows="2" placeholder="e.g. Landmarks nearby, gate code, keypad instructions provided to confirmed guests..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">{{ old('location_notes') }}</textarea>
            </div>
        </div>

        <!-- Capacity & Pricing Card -->
        <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                <i class="fa-solid fa-tag"></i> Capacity & Pricing
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div>
                    <label for="capacity" class="block text-xs font-semibold text-slate-300 mb-1">Max Guests *</label>
                    <input type="number" id="capacity" name="capacity" min="1" max="100" required value="{{ old('capacity', 2) }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="bedrooms" class="block text-xs font-semibold text-slate-300 mb-1">Bedrooms *</label>
                    <input type="number" id="bedrooms" name="bedrooms" min="0" max="50" required value="{{ old('bedrooms', 1) }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="beds" class="block text-xs font-semibold text-slate-300 mb-1">Number of Beds *</label>
                    <input type="number" id="beds" name="beds" min="0" max="100" required value="{{ old('beds', 2) }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="bathrooms" class="block text-xs font-semibold text-slate-300 mb-1">Bathrooms *</label>
                    <input type="number" step="0.5" id="bathrooms" name="bathrooms" min="0" max="50" value="{{ old('bathrooms', 1.0) }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="price_per_night" class="block text-xs font-semibold text-slate-300 mb-1">Nightly Rate (PHP) *</label>
                    <input type="number" step="0.01" id="price_per_night" name="price_per_night" min="0" required value="{{ old('price_per_night', 3500) }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs font-bold text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="cleaning_fee" class="block text-xs font-semibold text-slate-300 mb-1">Cleaning Fee (PHP)</label>
                    <input type="number" step="0.01" id="cleaning_fee" name="cleaning_fee" min="0" value="{{ old('cleaning_fee', 0) }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                </div>

                <div>
                    <label for="security_deposit" class="block text-xs font-semibold text-slate-300 mb-1">Security Deposit (PHP)</label>
                    <input type="number" step="0.01" id="security_deposit" name="security_deposit" min="0" value="{{ old('security_deposit', 0) }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                    <p class="text-[10px] text-slate-400 mt-1">Collected with the reservation and returned after check-out. Leave at 0 for no deposit.</p>
                </div>
            </div>
        </div>

        <!-- Stay Schedule & Extra Fees Card -->
        <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                <i class="fa-solid fa-clock"></i> Check-in Schedule & Extra Fees
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="check_in_time" class="block text-xs font-semibold text-slate-300 mb-1">Check-in Time *</label>
                    <input type="time" id="check_in_time" name="check_in_time" required value="{{ old('check_in_time', '14:00') }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                    <span class="text-[10px] text-slate-500 mt-1 block">Defaults to 2:00 PM.</span>
                </div>

                <div>
                    <label for="check_out_time" class="block text-xs font-semibold text-slate-300 mb-1">Check-out Time *</label>
                    <input type="time" id="check_out_time" name="check_out_time" required value="{{ old('check_out_time', '12:00') }}" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                    <span class="text-[10px] text-slate-500 mt-1 block">Defaults to 12:00 PM.</span>
                </div>

                <div>
                    <label for="extra_guest_fee" class="block text-xs font-semibold text-slate-300 mb-1">Extra Guest Fee (PHP, Optional)</label>
                    <input type="number" step="0.01" id="extra_guest_fee" name="extra_guest_fee" min="0" value="{{ old('extra_guest_fee') }}" placeholder="e.g. 500" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">
                    <span class="text-[10px] text-slate-500 mt-1 block">Optional. Displayed on your public listing.</span>
                </div>
            </div>
        </div>

        <!-- Amenities Card -->
        <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                <i class="fa-solid fa-star"></i> Amenities
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($amenities as $key => $amenity)
                    <label for="amenity-{{ $key }}" class="flex items-center gap-2.5 px-3.5 py-3 rounded-xl border border-slate-700 bg-slate-950 hover:border-slate-600 transition-colors cursor-pointer">
                        <input type="checkbox" id="amenity-{{ $key }}" name="amenities[]" value="{{ $key }}" {{ in_array($key, old('amenities', []), true) ? 'checked' : '' }} class="rounded text-rose-600 focus:ring-rose-500 cursor-pointer">
                        <span class="text-xs text-slate-300 flex items-center gap-2 cursor-pointer">
                            <i class="fa-solid {{ $amenity['icon'] }} text-slate-500 w-4 text-center"></i>
                            {{ $amenity['label'] }}
                        </span>
                    </label>
                @endforeach
            </div>

            <div>
                <label for="custom_amenities" class="block text-xs font-semibold text-slate-300 mb-1">Other Custom Amenities</label>
                <textarea id="custom_amenities" name="custom_amenities" rows="2" placeholder="e.g. Standalone generator, karaoke machine, beach umbrellas..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-700 bg-slate-950 text-xs text-white focus:ring-2 focus:ring-rose-500 focus:outline-hidden">{{ old('custom_amenities') }}</textarea>
            </div>
        </div>

        <!-- Property Photos Upload Card -->
        <div class="bg-slate-900/60 rounded-2xl border border-slate-800 p-6 space-y-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-rose-400 flex items-center gap-2">
                <i class="fa-solid fa-images"></i> Upload Property Photos
            </h3>

            <div>
                <label for="unit-images-input" class="block text-xs font-semibold text-slate-300 mb-1">Select Property Images (Max 10 files, up to 10MB each)</label>
                <input type="file" id="unit-images-input" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/jpg" class="w-full px-3 py-2 rounded-xl border border-slate-700 bg-slate-950 text-xs text-slate-300 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-950 file:text-rose-400 hover:file:bg-rose-900 cursor-pointer">
                <span class="text-[10px] text-slate-400 mt-1 block">JPG, PNG, WebP format. Maximum 10MB per photo. First selected image will serve as primary listing cover photo.</span>
                <div id="image-size-warning" class="hidden mt-2 p-2.5 rounded-xl bg-amber-500/10 border border-amber-500/30 text-xs text-amber-300"></div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('manager.units.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors">
                Cancel
            </a>
            <button type="submit" id="save-property-btn" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md shadow-rose-950 transition-all cursor-pointer">
                Save & Create Property
            </button>
        </div>

    </form>

</div>
@endsection

@push('scripts')
<script>
let marker, map;
const defaultLat = parseFloat(document.getElementById('latitude').value) || 7.0736;
const defaultLng = parseFloat(document.getElementById('longitude').value) || 125.6110;
const googleMapsApiKey = @json($googleMapsApiKey);

function updateCoordinates(lat, lng) {
    document.getElementById('latitude').value = parseFloat(lat).toFixed(7);
    document.getElementById('longitude').value = parseFloat(lng).toFixed(7);
}

document.addEventListener('DOMContentLoaded', function() {
    if (googleMapsApiKey && typeof google !== 'undefined' && google.maps) {
        // Google Maps Platform
        const mapOptions = {
            center: { lat: defaultLat, lng: defaultLng },
            zoom: 13,
        };
        map = new google.maps.Map(document.getElementById('manager-map-picker'), mapOptions);
        marker = new google.maps.Marker({
            position: { lat: defaultLat, lng: defaultLng },
            map: map,
            draggable: true,
            title: "Drag to property location"
        });

        marker.addListener('dragend', function() {
            const pos = marker.getPosition();
            updateCoordinates(pos.lat(), pos.lng());
        });

        map.addListener('click', function(e) {
            marker.setPosition(e.latLng);
            updateCoordinates(e.latLng.lat(), e.latLng.lng());
        });
    } else {
        // Leaflet Map Fallback
        map = L.map('manager-map-picker').setView([defaultLat, defaultLng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        marker.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            updateCoordinates(pos.lat, pos.lng);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            updateCoordinates(e.latlng.lat, e.latlng.lng);
        });
    }

    // Auto-Geocoding when user types City or Address
    let geocodeTimer = null;
    function autoGeocode() {
        clearTimeout(geocodeTimer);
        geocodeTimer = setTimeout(triggerManualGeocode, 600);
    }

    const cityInput = document.getElementById('city');
    const addressInput = document.getElementById('address');
    if (cityInput) {
        cityInput.addEventListener('input', autoGeocode);
        cityInput.addEventListener('change', autoGeocode);
    }
    if (addressInput) {
        addressInput.addEventListener('input', autoGeocode);
        addressInput.addEventListener('change', autoGeocode);
    }

    // Client-side file size checker
    const imageInput = document.getElementById('unit-images-input');
    const imageWarning = document.getElementById('image-size-warning');
    const saveBtn = document.getElementById('save-property-btn');

    if (imageInput && imageWarning) {
        imageInput.addEventListener('change', function() {
            let totalSize = 0;
            let hasOversized = false;
            const maxSingle = 10 * 1024 * 1024; // 10MB
            const maxTotal = 60 * 1024 * 1024; // 60MB

            for (let i = 0; i < this.files.length; i++) {
                totalSize += this.files[i].size;
                if (this.files[i].size > maxSingle) {
                    hasOversized = true;
                }
            }

            if (hasOversized || totalSize > maxTotal) {
                imageWarning.classList.remove('hidden');
                imageWarning.innerHTML = `<i class="fa-solid fa-triangle-exclamation mr-1"></i> <strong>Selected images total ${(totalSize / (1024*1024)).toFixed(1)}MB.</strong> Maximum is 10MB per file and 60MB total. Please select smaller photos to prevent upload issues.`;
                if (saveBtn) saveBtn.disabled = true;
            } else {
                imageWarning.classList.add('hidden');
                if (saveBtn) saveBtn.disabled = false;
            }
        });
    }
});

function centerOnDavao() {
    const davaoLat = 7.0736;
    const davaoLng = 125.6110;
    if (map) {
        if (map.setView) {
            map.setView([davaoLat, davaoLng], 13);
            marker.setLatLng([davaoLat, davaoLng]);
        } else {
            map.setCenter({ lat: davaoLat, lng: davaoLng });
            map.setZoom(13);
            marker.setPosition({ lat: davaoLat, lng: davaoLng });
        }
        updateCoordinates(davaoLat, davaoLng);
    }
    const statusEl = document.getElementById('geocode-status');
    if (statusEl) {
        statusEl.innerHTML = `<span class="text-emerald-400 font-semibold"><i class="fa-solid fa-circle-check"></i> Reset to Davao City Center.</span>`;
    }
}

function triggerManualGeocode() {
    const city = document.getElementById('city')?.value.trim();
    const address = document.getElementById('address')?.value.trim();
    const statusEl = document.getElementById('geocode-status');

    if (!city && !address) return;

    let query = '';
    if (address && city) {
        query = `${address}, ${city}, Philippines`;
    } else {
        query = `${address || city}, Philippines`;
    }

    if (statusEl) {
        statusEl.innerHTML = `<span class="text-amber-400"><i class="fa-solid fa-spinner fa-spin"></i> Searching "${query.replace(', Philippines', '')}"...</span>`;
    }

    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1&countrycodes=ph`)
        .then(res => res.json())
        .then(data => {
            if (data && data.length > 0) {
                const lat = parseFloat(data[0].lat);
                const lon = parseFloat(data[0].lon);

                if (map) {
                    if (map.setView) {
                        map.setView([lat, lon], 15);
                        marker.setLatLng([lat, lon]);
                    } else {
                        map.setCenter({ lat: lat, lng: lon });
                        map.setZoom(15);
                        marker.setPosition({ lat: lat, lng: lon });
                    }
                    updateCoordinates(lat, lon);
                }

                if (statusEl) {
                    statusEl.innerHTML = `<span class="text-emerald-400 font-semibold"><i class="fa-solid fa-circle-check"></i> Map pinned to: ${data[0].display_name.split(',')[0]}</span>`;
                }
            } else {
                // Try fallback query with just the city
                if (city && address && query.includes(address)) {
                    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(city + ', Philippines')}&limit=1&countrycodes=ph`)
                        .then(r => r.json())
                        .then(cityData => {
                            if (cityData && cityData.length > 0) {
                                const lat = parseFloat(cityData[0].lat);
                                const lon = parseFloat(cityData[0].lon);
                                if (map.setView) {
                                    map.setView([lat, lon], 13);
                                    marker.setLatLng([lat, lon]);
                                } else {
                                    map.setCenter({ lat, lng: lon });
                                    marker.setPosition({ lat, lng: lon });
                                }
                                updateCoordinates(lat, lon);
                                if (statusEl) {
                                    statusEl.innerHTML = `<span class="text-emerald-400"><i class="fa-solid fa-circle-check"></i> Map centered on ${city}. Drag pin to exact building.</span>`;
                                }
                            }
                        });
                } else if (statusEl) {
                    statusEl.innerHTML = `<span class="text-slate-400"><i class="fa-solid fa-info-circle"></i> Drag or click the map pin to set exact location.</span>`;
                }
            }
        })
        .catch(() => {
            if (statusEl) {
                statusEl.innerHTML = `<span class="text-slate-400"><i class="fa-solid fa-info-circle"></i> Drag pin to pinpoint exact location.</span>`;
            }
        });
}
</script>

@include('manager.units.partials.address-cascade')
@endpush

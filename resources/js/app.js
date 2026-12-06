// Shared client helpers

/**
 * Wire one or more "check my location" buttons to a Leaflet map.
 *
 * options: {
 *   map, lat, lng, label,
 *   buttonId | buttonIds,
 *   statusId,
 *   scrollTargetId
 * }
 */
window.initUserLocation = function (options) {
    const map = options.map;
    const ids = Array.isArray(options.buttonIds) ? options.buttonIds : [options.buttonId];
    const buttons = ids
        .map((id) => document.getElementById(id))
        .filter(Boolean);
    const status = document.getElementById(options.statusId);

    if (!map || buttons.length === 0) {
        return;
    }

    const originals = new WeakMap();
    buttons.forEach((button) => originals.set(button, button.innerHTML));

    let userMarker = null;
    let userCircle = null;
    let isLocating = false;

    const setStatus = (text, isError) => {
        if (!status) {
            return;
        }
        status.textContent = text;
        status.classList.remove('hidden', 'text-rose-600', 'text-[#52796F]');
        status.classList.add(isError ? 'text-rose-600' : 'text-[#52796F]');
    };

    const setBusy = (busy) => {
        buttons.forEach((button) => {
            button.disabled = busy;
            button.innerHTML = busy
                ? '<i class="fa-solid fa-spinner fa-spin"></i><span>Locating...</span>'
                : originals.get(button);
        });
    };

    const locate = (scrollTargetId) => {
        if (isLocating) {
            return;
        }

        if (scrollTargetId) {
            const target = document.getElementById(scrollTargetId);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        if (!navigator.geolocation) {
            setStatus('Geolocation is not supported by your browser.', true);
            return;
        }

        isLocating = true;
        setBusy(true);

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;
                const accuracy = position.coords.accuracy || 0;

                if (userMarker) {
                    userMarker.remove();
                }
                if (userCircle) {
                    userCircle.remove();
                }

                userCircle = L.circle([userLat, userLng], {
                    radius: accuracy,
                    color: '#2563eb',
                    weight: 1,
                    fillColor: '#3b82f6',
                    fillOpacity: 0.15,
                }).addTo(map);

                const userIcon = L.divIcon({
                    className: 'user-pin',
                    html: '<div style="width: 18px; height: 18px; border-radius: 50%; background: #2563eb; border: 3px solid #ffffff; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.35);"></div>',
                    iconSize: [18, 18],
                    iconAnchor: [9, 9],
                });

                userMarker = L.marker([userLat, userLng], { icon: userIcon })
                    .addTo(map)
                    .bindPopup('<b>You are here</b>');

                map.fitBounds(
                    L.latLngBounds([[userLat, userLng], [options.lat, options.lng]]).pad(0.25)
                );

                const distanceKm = map.distance([userLat, userLng], [options.lat, options.lng]) / 1000;
                setStatus('You are about ' + distanceKm.toFixed(1) + ' km from ' + options.label + '.');

                isLocating = false;
                setBusy(false);
            },
            (error) => {
                const messages = {
                    1: 'Location permission denied. Please allow access and try again.',
                    2: 'Your location is currently unavailable.',
                    3: 'Location request timed out. Please try again.',
                };
                setStatus(messages[error.code] || 'Unable to determine your location.', true);
                isLocating = false;
                setBusy(false);
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    };

    buttons.forEach((button, index) => {
        button.addEventListener('click', () => {
            // Only the first configured button honors the scroll target (page-top button)
            locate(index === 0 ? options.scrollTargetId : null);
        });
    });
};

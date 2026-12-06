{{--
    Philippine address cascading dropdowns (Province -> City/Municipality -> Barangay).
    Data source: /data/ph-addresses.json (bundled PSGC dataset).
    Falls back to free-text inputs if the dataset cannot be loaded.
--}}
<script>
(function () {
    const provinceEl = document.getElementById('province');
    const cityEl = document.getElementById('city');
    const barangayEl = document.getElementById('barangay');

    if (!provinceEl || !cityEl || !barangayEl) {
        return;
    }

    const DATA_URL = '{{ asset('data/ph-addresses.json') }}';

    // Fallback: turn a <select> back into a plain text input so the form still
    // works if the dataset fails to load.
    function revertToText(el) {
        if (el.dataset.reverted === '1') return;
        el.dataset.reverted = '1';
        const selected = el.dataset.selected || el.value || '';
        const input = document.createElement('input');
        input.type = 'text';
        input.id = el.id;
        input.name = el.name;
        input.className = el.className;
        input.value = selected;
        if (el.required) input.required = true;
        el.replaceWith(input);
    }

    function fillSelect(el, items, placeholder, selected) {
        el.innerHTML = '';
        const first = document.createElement('option');
        first.value = '';
        first.textContent = placeholder;
        el.appendChild(first);

        items.forEach(function (value) {
            const opt = document.createElement('option');
            opt.value = value;
            opt.textContent = value;
            if (selected && value === selected) {
                opt.selected = true;
            }
            el.appendChild(opt);
        });

        el.disabled = false;
    }

    async function init() {
        let data;
        try {
            const res = await fetch(DATA_URL, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) throw new Error('HTTP ' + res.status);
            data = await res.json();
        } catch (e) {
            revertToText(provinceEl);
            revertToText(cityEl);
            revertToText(barangayEl);
            return;
        }

        const provinces = Object.keys(data).sort();

        const initialProvince = provinceEl.dataset.selected || '';
        const initialCity = cityEl.dataset.selected || '';
        const initialBarangay = barangayEl.dataset.selected || '';

        fillSelect(provinceEl, provinces, 'Select province', initialProvince);

        function refreshCities() {
            const province = provinceEl.value;
            const citySelected = cityEl.value === initialCity ? initialCity : '';

            if (!province || !data[province]) {
                fillSelect(cityEl, [], 'Select province first', '');
                cityEl.value = '';
                cityEl.disabled = true;
                return;
            }

            const cities = Object.keys(data[province]).sort();
            fillSelect(cityEl, cities, 'Select city / municipality', initialCity);
            refreshBarangays();
        }

        function refreshBarangays() {
            const province = provinceEl.value;
            const city = cityEl.value;

            if (!province || !city || !data[province] || !data[province][city]) {
                fillSelect(barangayEl, [], 'Select city first', '');
                barangayEl.value = '';
                barangayEl.disabled = true;
                return;
            }

            const barangays = data[province][city].slice().sort();
            fillSelect(barangayEl, barangays, 'Select barangay', initialBarangay);
        }

        // If editing, preselect the province that contains the saved city.
        if (!initialProvince && initialCity) {
            for (const p of provinces) {
                if (data[p][initialCity]) {
                    provinceEl.value = p;
                    break;
                }
            }
        }

        refreshCities();
        refreshBarangays();

        provinceEl.addEventListener('change', function () {
            // When the province changes, reset downstream selections.
            cityEl.value = '';
            barangayEl.value = '';
            fillSelect(cityEl, [], 'Select city / municipality', '');
            refreshCities();
        });

        cityEl.addEventListener('change', function () {
            barangayEl.value = '';
            refreshBarangays();
        });
    }

    init();
})();
</script>

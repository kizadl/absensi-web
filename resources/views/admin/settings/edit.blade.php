<x-admin-layout :header="'Pengaturan'" title="Pengaturan" :subheader="'Titik kampus, radius geofence, dan jam presensi'">
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <div class="flex items-start gap-2.5">
                <x-icon name="circle-alert" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" />
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        @csrf
        @method('PUT')

        <div class="card space-y-5 p-6">
            <div class="flex items-center gap-2 border-b border-slate-100 pb-4">
                <x-icon name="building-2" class="h-5 w-5 text-blue-600" />
                <h2 class="text-sm font-semibold text-slate-800">Lokasi & Geofence</h2>
            </div>

            <div>
                <label for="campus_name" class="label">Nama Kampus</label>
                <input id="campus_name" type="text" name="campus_name" value="{{ old('campus_name', $setting->campus_name) }}" class="input" />
            </div>

            <div>
                <label for="searchBox" class="label">Cari Lokasi Kampus</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400">
                        <x-icon name="search" class="h-5 w-5" />
                    </span>
                    <input id="searchBox" type="text" autocomplete="off" class="input pl-10" placeholder="cth. Universitas Jember, atau nama jalan…" />
                    <div id="searchResults" class="absolute z-[1000] mt-1 hidden w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg"></div>
                </div>
                <p class="mt-1.5 text-xs text-slate-400">Ketik nama tempat lalu pilih hasilnya — pin di peta otomatis pindah.</p>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="lat" class="label">Latitude</label>
                    <input id="lat" type="text" name="campus_lat" value="{{ old('campus_lat', $setting->campus_lat) }}" class="input" />
                </div>
                <div>
                    <label for="lng" class="label">Longitude</label>
                    <input id="lng" type="text" name="campus_lng" value="{{ old('campus_lng', $setting->campus_lng) }}" class="input" />
                </div>
            </div>
            <div>
                <label for="radius" class="label">Radius Geofence (meter)</label>
                <input id="radius" type="number" name="radius_meters" value="{{ old('radius_meters', $setting->radius_meters) }}" class="input" />
                <p class="mt-1.5 text-xs text-slate-400">Mahasiswa hanya bisa presensi dalam radius ini dari titik kampus.</p>
            </div>

            <div class="flex items-center gap-2 border-t border-slate-100 pt-5">
                <x-icon name="clock" class="h-5 w-5 text-blue-600" />
                <h2 class="text-sm font-semibold text-slate-800">Jam Presensi</h2>
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div>
                    <label for="check_in_start" class="label">Jam Masuk</label>
                    <input id="check_in_start" type="time" name="check_in_start" value="{{ old('check_in_start', \Illuminate\Support\Str::of($setting->check_in_start)->substr(0, 5)) }}" class="input" />
                </div>
                <div>
                    <label for="late_after" class="label">Batas Terlambat</label>
                    <input id="late_after" type="time" name="late_after" value="{{ old('late_after', \Illuminate\Support\Str::of($setting->late_after)->substr(0, 5)) }}" class="input" />
                </div>
                <div>
                    <label for="check_out_start" class="label">Jam Pulang</label>
                    <input id="check_out_start" type="time" name="check_out_start" value="{{ old('check_out_start', \Illuminate\Support\Str::of($setting->check_out_start)->substr(0, 5)) }}" class="input" />
                </div>
            </div>
            <div>
                <label for="timezone" class="label">Timezone</label>
                <input id="timezone" type="text" name="timezone" value="{{ old('timezone', $setting->timezone) }}" class="input" />
            </div>

            <div class="border-t border-slate-100 pt-5">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="save" class="h-5 w-5" /> Simpan Pengaturan
                </button>
            </div>
        </div>

        <div class="card overflow-hidden p-2">
            <p class="flex items-center gap-1.5 px-3 py-2.5 text-xs text-slate-500">
                <x-icon name="locate-fixed" class="h-4 w-4 text-blue-500" />
                Cari di kolom kiri, klik peta, atau geser pin untuk menentukan titik kampus.
            </p>
            <div id="map" class="h-[480px] w-full rounded-xl"></div>
        </div>
    </form>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const latInput = document.getElementById('lat');
        const lngInput = document.getElementById('lng');
        const radiusInput = document.getElementById('radius');
        let lat = parseFloat(latInput.value) || -6.2;
        let lng = parseFloat(lngInput.value) || 106.8;

        const map = L.map('map').setView([lat, lng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        let marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        let circle = L.circle([lat, lng], { radius: parseInt(radiusInput.value) || 100,
            color: '#2563EB', weight: 2, fillColor: '#2563EB', fillOpacity: 0.08 }).addTo(map);

        function setPoint(latlng, recenter) {
            latInput.value = (+latlng.lat).toFixed(7);
            lngInput.value = (+latlng.lng).toFixed(7);
            marker.setLatLng(latlng);
            circle.setLatLng(latlng);
            if (recenter) map.setView(latlng, 17);
        }

        map.on('click', (e) => setPoint(e.latlng));
        marker.on('dragend', (e) => setPoint(e.target.getLatLng()));
        radiusInput.addEventListener('input', () => circle.setRadius(parseInt(radiusInput.value) || 100));

        // --- Location search (free Nominatim geocoder, no API key) ---
        const searchBox = document.getElementById('searchBox');
        const searchResults = document.getElementById('searchResults');
        let searchTimer = null;

        function closeResults() { searchResults.classList.add('hidden'); searchResults.innerHTML = ''; }

        async function runSearch(q) {
            try {
                const url = 'https://nominatim.openstreetmap.org/search?format=json&limit=5&accept-language=id&q=' + encodeURIComponent(q);
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                if (!data.length) {
                    searchResults.innerHTML = '<div class="px-4 py-3 text-sm text-slate-400">Lokasi tidak ditemukan.</div>';
                    searchResults.classList.remove('hidden');
                    return;
                }
                searchResults.innerHTML = data.map((p) =>
                    '<button type="button" data-lat="' + p.lat + '" data-lon="' + p.lon + '" ' +
                    'class="block w-full border-b border-slate-100 px-4 py-2.5 text-left text-sm text-slate-700 last:border-0 hover:bg-blue-50">' +
                    p.display_name.replace(/</g, '&lt;') + '</button>'
                ).join('');
                searchResults.classList.remove('hidden');
                searchResults.querySelectorAll('button').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        setPoint({ lat: parseFloat(btn.dataset.lat), lng: parseFloat(btn.dataset.lon) }, true);
                        searchBox.value = btn.textContent.trim();
                        closeResults();
                    });
                });
            } catch (e) {
                searchResults.innerHTML = '<div class="px-4 py-3 text-sm text-rose-500">Gagal mencari lokasi.</div>';
                searchResults.classList.remove('hidden');
            }
        }

        searchBox.addEventListener('input', () => {
            clearTimeout(searchTimer);
            const q = searchBox.value.trim();
            if (q.length < 3) { closeResults(); return; }
            searchTimer = setTimeout(() => runSearch(q), 450);
        });
        searchBox.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') { e.preventDefault(); clearTimeout(searchTimer); const q = searchBox.value.trim(); if (q.length >= 1) runSearch(q); }
        });
        document.addEventListener('click', (e) => {
            if (!searchResults.contains(e.target) && e.target !== searchBox) closeResults();
        });
    </script>
    @endpush
</x-admin-layout>

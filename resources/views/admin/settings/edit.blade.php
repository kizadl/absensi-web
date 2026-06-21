<x-admin-layout :header="'Pengaturan'" title="Pengaturan">
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}"
        class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @csrf
        @method('PUT')

        <div class="rounded-xl bg-white shadow-sm border border-slate-200 p-5 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Nama Kampus</label>
                <input type="text" name="campus_name" value="{{ old('campus_name', $setting->campus_name) }}"
                    class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Latitude</label>
                    <input type="text" id="lat" name="campus_lat" value="{{ old('campus_lat', $setting->campus_lat) }}"
                        class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Longitude</label>
                    <input type="text" id="lng" name="campus_lng" value="{{ old('campus_lng', $setting->campus_lng) }}"
                        class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Radius (meter)</label>
                <input type="number" id="radius" name="radius_meters" value="{{ old('radius_meters', $setting->radius_meters) }}"
                    class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Jam Masuk</label>
                    <input type="time" name="check_in_start" value="{{ old('check_in_start', \Illuminate\Support\Str::of($setting->check_in_start)->substr(0,5)) }}"
                        class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Batas Terlambat</label>
                    <input type="time" name="late_after" value="{{ old('late_after', \Illuminate\Support\Str::of($setting->late_after)->substr(0,5)) }}"
                        class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Jam Pulang</label>
                    <input type="time" name="check_out_start" value="{{ old('check_out_start', \Illuminate\Support\Str::of($setting->check_out_start)->substr(0,5)) }}"
                        class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Timezone</label>
                <input type="text" name="timezone" value="{{ old('timezone', $setting->timezone) }}"
                    class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <button type="submit"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Simpan Pengaturan
            </button>
        </div>

        <div class="rounded-xl bg-white shadow-sm border border-slate-200 p-2">
            <p class="px-3 py-2 text-xs text-slate-500">Klik peta untuk menentukan titik kampus.</p>
            <div id="map" class="h-[460px] rounded-lg"></div>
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
            color: '#2563EB', fillColor: '#2563EB', fillOpacity: 0.1 }).addTo(map);

        function setPoint(latlng) {
            latInput.value = latlng.lat.toFixed(7);
            lngInput.value = latlng.lng.toFixed(7);
            marker.setLatLng(latlng);
            circle.setLatLng(latlng);
        }

        map.on('click', (e) => setPoint(e.latlng));
        marker.on('dragend', (e) => setPoint(e.target.getLatLng()));
        radiusInput.addEventListener('input', () => circle.setRadius(parseInt(radiusInput.value) || 100));
    </script>
    @endpush
</x-admin-layout>

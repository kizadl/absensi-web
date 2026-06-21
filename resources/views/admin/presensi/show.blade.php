<x-admin-layout :header="'Detail Presensi'" title="Detail Presensi">
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="rounded-xl bg-white shadow-sm border border-slate-200 p-5 space-y-2">
            <h2 class="text-sm font-semibold text-slate-700">Informasi</h2>
            <p class="text-sm text-slate-600">Mahasiswa: <span class="font-medium text-slate-800">{{ $attendance->user?->name }}</span></p>
            <p class="text-sm text-slate-600">Tanggal: {{ \Illuminate\Support\Carbon::parse($attendance->date)->isoFormat('DD MMMM YYYY') }}</p>
            <hr class="my-2">
            <p class="text-sm text-slate-600">Masuk: {{ $attendance->check_in_at ? \Illuminate\Support\Carbon::parse($attendance->check_in_at)->format('H:i') : '-' }}</p>
            <p class="text-xs text-slate-500">{{ $attendance->check_in_address ?? '-' }}</p>
            <p class="text-sm text-slate-600 mt-2">Pulang: {{ $attendance->check_out_at ? \Illuminate\Support\Carbon::parse($attendance->check_out_at)->format('H:i') : '-' }}</p>
            <p class="text-xs text-slate-500">{{ $attendance->check_out_address ?? '-' }}</p>
            <a href="{{ route('admin.presensi.index') }}" class="inline-block mt-3 text-sm text-blue-600 hover:underline">&larr; Kembali</a>
        </div>

        <div class="lg:col-span-2 rounded-xl bg-white shadow-sm border border-slate-200 p-2">
            <div id="map" class="h-[420px] rounded-lg"></div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const campus = [{{ $setting->campus_lat }}, {{ $setting->campus_lng }}];
        const radius = {{ $setting->radius_meters }};
        const map = L.map('map').setView(campus, 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.circle(campus, { radius: radius, color: '#2563EB', fillColor: '#2563EB', fillOpacity: 0.1 }).addTo(map);
        L.marker(campus).addTo(map).bindPopup('Titik Kampus');

        const bounds = [campus];
        @if ($attendance->check_in_lat && $attendance->check_in_lng)
            const inPt = [{{ $attendance->check_in_lat }}, {{ $attendance->check_in_lng }}];
            L.marker(inPt).addTo(map).bindPopup('Check-in');
            bounds.push(inPt);
        @endif
        @if ($attendance->check_out_lat && $attendance->check_out_lng)
            const outPt = [{{ $attendance->check_out_lat }}, {{ $attendance->check_out_lng }}];
            L.marker(outPt).addTo(map).bindPopup('Check-out');
            bounds.push(outPt);
        @endif

        if (bounds.length > 1) {
            map.fitBounds(bounds, { padding: [40, 40] });
        }
    </script>
    @endpush
</x-admin-layout>

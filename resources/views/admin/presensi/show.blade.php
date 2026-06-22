<x-admin-layout :header="'Detail Presensi'" title="Detail Presensi" :subheader="$attendance->user?->name">
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush

    <a href="{{ route('admin.presensi.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition-colors hover:text-slate-700">
        <x-icon name="arrow-right" class="h-4 w-4 rotate-180" /> Kembali ke histori
    </a>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
        <div class="card p-6">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-blue-50 text-sm font-bold text-blue-700">
                    {{ strtoupper(\Illuminate\Support\Str::substr($attendance->user?->name ?? '?', 0, 2)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate font-semibold text-slate-800">{{ $attendance->user?->name }}</p>
                    <p class="text-sm text-slate-500">{{ \Illuminate\Support\Carbon::parse($attendance->date)->isoFormat('dddd, DD MMMM YYYY') }}</p>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2.5">
                <span class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                    <x-icon name="clipboard-list" class="h-4 w-4 text-blue-500" /> Mata Kuliah
                </span>
                <span class="text-right text-sm">
                    @if ($attendance->course)
                        <span class="font-semibold text-slate-800">{{ $attendance->course->name }}</span>
                        <span class="ml-1 text-slate-400">({{ $attendance->course->code }})</span>
                        <span class="mt-0.5 block text-xs text-slate-400">
                            Jam matkul {{ \Illuminate\Support\Str::of($attendance->course->check_in_start)->substr(0, 5) }} ·
                            telat > {{ \Illuminate\Support\Str::of($attendance->course->late_after)->substr(0, 5) }} ·
                            pulang {{ \Illuminate\Support\Str::of($attendance->course->check_out_start)->substr(0, 5) }}
                        </span>
                    @else
                        <span class="text-slate-300">—</span>
                    @endif
                </span>
            </div>

            <div class="mt-5 space-y-5">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                            <x-icon name="log-in" class="h-4 w-4 text-emerald-500" /> Masuk
                        </span>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-slate-800">{{ $attendance->check_in_at ? \Illuminate\Support\Carbon::parse($attendance->check_in_at)->format('H:i') : '—' }}</span>
                            @if ($attendance->check_in_status === 'terlambat')
                                <span class="badge badge-warn">Terlambat</span>
                            @elseif ($attendance->check_in_status === 'tepat_waktu')
                                <span class="badge badge-success">Tepat Waktu</span>
                            @endif
                        </div>
                    </div>
                    <p class="mt-1.5 flex items-start gap-1.5 text-xs text-slate-500">
                        <x-icon name="map-pin" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-500" />
                        {{ $attendance->check_in_address ?? 'Alamat tidak tercatat' }}
                    </p>
                </div>

                <div class="border-t border-slate-100 pt-5">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                            <x-icon name="log-out" class="h-4 w-4 text-blue-500" /> Pulang
                        </span>
                        <span class="font-semibold text-slate-800">{{ $attendance->check_out_at ? \Illuminate\Support\Carbon::parse($attendance->check_out_at)->format('H:i') : '—' }}</span>
                    </div>
                    <p class="mt-1.5 flex items-start gap-1.5 text-xs text-slate-500">
                        <x-icon name="map-pin" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-500" />
                        {{ $attendance->check_out_address ?? 'Belum absen pulang' }}
                    </p>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <p class="mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Keterangan Peta</p>
                    <div class="space-y-1.5 text-xs text-slate-600">
                        <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Lokasi absen masuk</div>
                        <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-blue-600"></span> Lokasi absen pulang</div>
                        <div class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-slate-500"></span> Titik kampus</div>
                        <div class="flex items-center gap-2"><span class="h-3 w-3 rounded-full border-2 border-blue-500 bg-blue-500/10"></span> Radius geofence ({{ $setting->radius_meters }} m)</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card overflow-hidden p-2 lg:col-span-2">
            <div id="map" class="h-[460px] w-full rounded-xl"></div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Teardrop pin in a given color (distinguishes campus / check-in / check-out).
        function pin(color) {
            return L.divIcon({
                className: '',
                iconSize: [30, 30],
                iconAnchor: [15, 29],
                popupAnchor: [0, -27],
                html: '<svg width="30" height="30" viewBox="0 0 24 24" fill="' + color + '" stroke="#ffffff" stroke-width="1.5" style="filter:drop-shadow(0 2px 3px rgba(15,23,42,.35))">'
                    + '<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>'
                    + '<circle cx="12" cy="9" r="2.6" fill="#ffffff" stroke="none"/></svg>',
            });
        }

        const campus = [{{ $setting->campus_lat }}, {{ $setting->campus_lng }}];
        const radius = {{ $setting->radius_meters }};
        const map = L.map('map').setView(campus, 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.circle(campus, { radius: radius, color: '#2563EB', weight: 2, fillColor: '#2563EB', fillOpacity: 0.08 }).addTo(map);
        L.marker(campus, { icon: pin('#64748b') }).addTo(map).bindPopup('Titik Kampus');

        const bounds = [campus];
        @if ($attendance->check_in_lat && $attendance->check_in_lng)
            const inPt = [{{ $attendance->check_in_lat }}, {{ $attendance->check_in_lng }}];
            L.marker(inPt, { icon: pin('#10b981') }).addTo(map).bindPopup('Absen Masuk &middot; {{ $attendance->check_in_at ? \Illuminate\Support\Carbon::parse($attendance->check_in_at)->format('H:i') : '-' }}');
            bounds.push(inPt);
        @endif
        @if ($attendance->check_out_lat && $attendance->check_out_lng)
            const outPt = [{{ $attendance->check_out_lat }}, {{ $attendance->check_out_lng }}];
            L.marker(outPt, { icon: pin('#2563eb') }).addTo(map).bindPopup('Absen Pulang &middot; {{ $attendance->check_out_at ? \Illuminate\Support\Carbon::parse($attendance->check_out_at)->format('H:i') : '-' }}');
            bounds.push(outPt);
        @endif

        if (bounds.length > 1) {
            map.fitBounds(bounds, { padding: [50, 50], maxZoom: 17 });
        }
    </script>
    @endpush
</x-admin-layout>

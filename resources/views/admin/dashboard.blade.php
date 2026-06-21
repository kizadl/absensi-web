<x-admin-layout :header="'Dashboard'" title="Dashboard"
    :subheader="\Illuminate\Support\Carbon::now()->locale('id')->translatedFormat('l, d F Y')">

    @php
        $cards = [
            ['label' => 'Hadir Hari Ini',    'value' => $hadirHariIni,     'icon' => 'user-check',     'tint' => 'bg-emerald-50 text-emerald-600'],
            ['label' => 'Terlambat',         'value' => $terlambatHariIni, 'icon' => 'alarm-clock',    'tint' => 'bg-amber-50 text-amber-600'],
            ['label' => 'Total Mahasiswa',   'value' => $totalMahasiswa,   'icon' => 'graduation-cap', 'tint' => 'bg-blue-50 text-blue-600'],
            ['label' => 'Belum Absen',       'value' => $belumAbsen,       'icon' => 'user-x',         'tint' => 'bg-rose-50 text-rose-600'],
        ];
        $rate = $totalMahasiswa > 0 ? round($hadirHariIni / $totalMahasiswa * 100) : 0;
    @endphp

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $card)
            <div class="card p-5">
                <div class="flex items-center justify-between">
                    <span class="grid h-11 w-11 place-items-center rounded-xl {{ $card['tint'] }}">
                        <x-icon name="{{ $card['icon'] }}" class="h-6 w-6" />
                    </span>
                </div>
                <p class="mt-4 text-3xl font-bold text-slate-900">{{ $card['value'] }}</p>
                <p class="mt-0.5 text-sm text-slate-500">{{ $card['label'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="card p-6 lg:col-span-2">
            <div class="mb-5 flex items-center gap-2">
                <x-icon name="trending-up" class="h-5 w-5 text-blue-600" />
                <h2 class="text-sm font-semibold text-slate-800">Kehadiran 7 Hari Terakhir</h2>
            </div>
            <canvas id="attendanceChart" height="110"></canvas>
        </div>

        <div class="card flex flex-col p-6">
            <div class="mb-4 flex items-center gap-2">
                <x-icon name="circle-check" class="h-5 w-5 text-emerald-600" />
                <h2 class="text-sm font-semibold text-slate-800">Kehadiran Hari Ini</h2>
            </div>

            <div class="flex items-end gap-2">
                <span class="text-4xl font-bold text-slate-900">{{ $rate }}%</span>
                <span class="pb-1 text-sm text-slate-500">hadir</span>
            </div>
            <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-blue-600 transition-[width] duration-500" style="width: {{ $rate }}%"></div>
            </div>

            <dl class="mt-6 space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <dt class="flex items-center gap-2 text-slate-500"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Hadir</dt>
                    <dd class="font-semibold text-slate-800">{{ $hadirHariIni }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="flex items-center gap-2 text-slate-500"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span> Terlambat</dt>
                    <dd class="font-semibold text-slate-800">{{ $terlambatHariIni }}</dd>
                </div>
                <div class="flex items-center justify-between">
                    <dt class="flex items-center gap-2 text-slate-500"><span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span> Belum absen</dt>
                    <dd class="font-semibold text-slate-800">{{ $belumAbsen }}</dd>
                </div>
            </dl>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        const ctx = document.getElementById('attendanceChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Hadir',
                    data: @json($chartData),
                    borderColor: '#2563EB',
                    backgroundColor: 'rgba(37, 99, 235, 0.08)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#2563EB',
                    pointRadius: 3,
                    pointHoverRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0, color: '#94a3b8' }, grid: { color: '#f1f5f9' }, border: { display: false } },
                    x: { ticks: { color: '#94a3b8' }, grid: { display: false }, border: { display: false } }
                },
                plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1e293b', padding: 10, cornerRadius: 8, displayColors: false } }
            }
        });
    </script>
    @endpush
</x-admin-layout>

<x-admin-layout :header="'Dashboard'" title="Dashboard">
    @php
        $cards = [
            ['label' => 'Hadir Hari Ini', 'value' => $hadirHariIni, 'color' => 'bg-blue-600'],
            ['label' => 'Terlambat Hari Ini', 'value' => $terlambatHariIni, 'color' => 'bg-amber-500'],
            ['label' => 'Total Mahasiswa', 'value' => $totalMahasiswa, 'color' => 'bg-slate-700'],
            ['label' => 'Belum Absen', 'value' => $belumAbsen, 'color' => 'bg-rose-500'],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($cards as $card)
            <div class="rounded-xl bg-white shadow-sm border border-slate-200 p-5">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-500">{{ $card['label'] }}</p>
                    <span class="inline-block w-3 h-3 rounded-full {{ $card['color'] }}"></span>
                </div>
                <p class="mt-2 text-3xl font-bold text-slate-800">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 rounded-xl bg-white shadow-sm border border-slate-200 p-5">
        <h2 class="text-sm font-semibold text-slate-700 mb-4">Kehadiran 7 Hari Terakhir</h2>
        <canvas id="attendanceChart" height="100"></canvas>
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
                    backgroundColor: 'rgba(37,99,235,0.1)',
                    fill: true,
                    tension: 0.3,
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                plugins: { legend: { display: false } }
            }
        });
    </script>
    @endpush
</x-admin-layout>

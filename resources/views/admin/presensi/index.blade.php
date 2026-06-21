<x-admin-layout :header="'Histori Presensi'" title="Presensi">
    <form method="GET" class="rounded-xl bg-white shadow-sm border border-slate-200 p-4 mb-4
        grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-slate-500">Dari Tanggal</label>
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500">Sampai Tanggal</label>
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500">Mahasiswa</label>
            <select name="mahasiswa_id"
                class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Semua</option>
                @foreach ($mahasiswaList as $m)
                    <option value="{{ $m->id }}" @selected(request('mahasiswa_id') == $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-slate-500">Status</label>
            <select name="status"
                class="mt-1 w-full rounded-md border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Semua</option>
                <option value="tepat_waktu" @selected(request('status') === 'tepat_waktu')>Tepat Waktu</option>
                <option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Filter</button>
            <a href="{{ route('admin.presensi.index') }}"
                class="rounded-md border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Reset</a>
        </div>
    </form>

    @if (\Illuminate\Support\Facades\Route::has('admin.presensi.export.excel'))
    <div class="flex justify-end gap-2 mb-3">
        <a href="{{ route('admin.presensi.export.excel', request()->query()) }}"
            class="rounded-md bg-green-600 px-3 py-2 text-sm font-medium text-white hover:bg-green-700">Export Excel</a>
        <a href="{{ route('admin.presensi.export.pdf', request()->query()) }}"
            class="rounded-md bg-rose-600 px-3 py-2 text-sm font-medium text-white hover:bg-rose-700">Export PDF</a>
    </div>
    @endif

    <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium">Tanggal</th>
                    <th class="px-4 py-3 font-medium">Mahasiswa</th>
                    <th class="px-4 py-3 font-medium">Masuk</th>
                    <th class="px-4 py-3 font-medium">Pulang</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($presensi as $row)
                    <tr>
                        <td class="px-4 py-3 text-slate-700">{{ \Illuminate\Support\Carbon::parse($row->date)->isoFormat('DD MMM YYYY') }}</td>
                        <td class="px-4 py-3 text-slate-800">{{ $row->user?->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $row->check_in_at ? \Illuminate\Support\Carbon::parse($row->check_in_at)->format('H:i') : '-' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $row->check_out_at ? \Illuminate\Support\Carbon::parse($row->check_out_at)->format('H:i') : '-' }}</td>
                        <td class="px-4 py-3">
                            @if ($row->check_in_status === 'terlambat')
                                <span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-700">Terlambat</span>
                            @elseif ($row->check_in_status === 'tepat_waktu')
                                <span class="inline-flex rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">Tepat Waktu</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.presensi.show', $row) }}" class="text-blue-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Tidak ada data presensi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $presensi->links() }}</div>
</x-admin-layout>

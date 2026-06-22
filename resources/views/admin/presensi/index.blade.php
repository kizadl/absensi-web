<x-admin-layout :header="'Histori Presensi'" title="Presensi" :subheader="'Rekap kehadiran masuk & pulang mahasiswa'">
    <form method="GET" class="card mb-4 p-4">
        <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 lg:grid-cols-6">
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-500">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="input" />
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-500">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="input" />
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-500">Mata Kuliah</label>
                <select name="course_id" class="input">
                    <option value="">Semua Matkul</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>{{ $course->code }} — {{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-500">Mahasiswa</label>
                <div class="relative" id="mahasiswa-autocomplete">
                    <input
                        id="mahasiswaSearch"
                        type="text"
                        autocomplete="off"
                        class="input pr-8"
                        placeholder="Cari nama / NIM mahasiswa…"
                        value="{{ $selectedMahasiswa ? $selectedMahasiswa->name . ' (' . $selectedMahasiswa->nim . ')' : '' }}"
                    />
                    <button
                        type="button"
                        id="mahasiswaClear"
                        class="absolute inset-y-0 right-0 grid w-8 place-items-center text-slate-400 hover:text-slate-600 {{ $selectedMahasiswa ? '' : 'hidden' }}"
                        title="Hapus filter mahasiswa"
                    >
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                    <input type="hidden" name="mahasiswa_id" id="mahasiswaId" value="{{ $selectedMahasiswa?->id ?? '' }}" />
                    <div id="mahasiswaResults" class="absolute z-50 mt-1 hidden w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg"></div>
                </div>
            </div>
            <div>
                <label class="mb-1 block text-xs font-medium text-slate-500">Status</label>
                <select name="status" class="input">
                    <option value="">Semua</option>
                    <option value="tepat_waktu" @selected(request('status') === 'tepat_waktu')>Tepat Waktu</option>
                    <option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1"><x-icon name="list-filter" class="h-5 w-5" /> Filter</button>
                <a href="{{ route('admin.presensi.index') }}" class="btn btn-secondary" title="Reset filter"><x-icon name="refresh-cw" class="h-5 w-5" /></a>
            </div>
        </div>
    </form>

    @push('scripts')
    <script>
        (function () {
            const searchInput  = document.getElementById('mahasiswaSearch');
            const hiddenInput  = document.getElementById('mahasiswaId');
            const clearBtn     = document.getElementById('mahasiswaClear');
            const resultsBox   = document.getElementById('mahasiswaResults');
            const searchUrl    = '{{ route('admin.presensi.mahasiswa-search') }}';
            let   timer        = null;

            function closeResults() {
                resultsBox.classList.add('hidden');
                resultsBox.innerHTML = '';
            }

            function selectMahasiswa(id, label) {
                hiddenInput.value  = id;
                searchInput.value  = label;
                clearBtn.classList.remove('hidden');
                closeResults();
            }

            function clearSelection() {
                hiddenInput.value  = '';
                searchInput.value  = '';
                clearBtn.classList.add('hidden');
                closeResults();
            }

            async function runSearch(q) {
                try {
                    const res  = await fetch(searchUrl + '?q=' + encodeURIComponent(q));
                    const data = await res.json();
                    if (!data.length) {
                        resultsBox.innerHTML = '<div class="px-4 py-3 text-sm text-slate-400">Mahasiswa tidak ditemukan.</div>';
                        resultsBox.classList.remove('hidden');
                        return;
                    }
                    resultsBox.innerHTML = data.map((m) =>
                        '<button type="button" data-id="' + m.id + '" data-label="' + (m.name + ' (' + m.nim + ')').replace(/"/g, '&quot;') + '" ' +
                        'class="block w-full border-b border-slate-100 px-4 py-2.5 text-left text-sm text-slate-700 last:border-0 hover:bg-blue-50">' +
                        '<span class="font-medium">' + m.name.replace(/</g, '&lt;') + '</span>' +
                        ' <span class="text-slate-400">' + (m.nim || '').replace(/</g, '&lt;') + '</span>' +
                        '</button>'
                    ).join('');
                    resultsBox.classList.remove('hidden');
                    resultsBox.querySelectorAll('button').forEach((btn) => {
                        btn.addEventListener('click', () => selectMahasiswa(btn.dataset.id, btn.dataset.label));
                    });
                } catch (e) {
                    resultsBox.innerHTML = '<div class="px-4 py-3 text-sm text-rose-500">Gagal memuat data.</div>';
                    resultsBox.classList.remove('hidden');
                }
            }

            searchInput.addEventListener('input', () => {
                clearTimeout(timer);
                const q = searchInput.value.trim();
                // Clear hidden id if user is typing freely
                if (!q) { clearSelection(); return; }
                hiddenInput.value = '';
                clearBtn.classList.add('hidden');
                if (q.length < 2) { closeResults(); return; }
                timer = setTimeout(() => runSearch(q), 350);
            });

            clearBtn.addEventListener('click', () => clearSelection());

            document.addEventListener('click', (e) => {
                if (!document.getElementById('mahasiswa-autocomplete').contains(e.target)) closeResults();
            });
        })();
    </script>
    @endpush

    @if (\Illuminate\Support\Facades\Route::has('admin.presensi.export.excel'))
        <div class="mb-3 flex justify-end gap-2">
            <a href="{{ route('admin.presensi.export.excel', request()->query()) }}"
               class="btn btn-sm border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100">
                <x-icon name="file-spreadsheet" class="h-4 w-4" /> Export Excel
            </a>
            <a href="{{ route('admin.presensi.export.pdf', request()->query()) }}"
               class="btn btn-sm border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100">
                <x-icon name="file-text" class="h-4 w-4" /> Export PDF
            </a>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Tanggal</th>
                        <th class="th">Mahasiswa</th>
                        <th class="th">Matkul</th>
                        <th class="th">Masuk</th>
                        <th class="th">Pulang</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($presensi as $row)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="td whitespace-nowrap text-slate-700">{{ \Illuminate\Support\Carbon::parse($row->date)->isoFormat('DD MMM YYYY') }}</td>
                            <td class="td font-medium text-slate-800">{{ $row->user?->name }}</td>
                            <td class="td whitespace-nowrap">
                                @if ($row->course)
                                    <span class="badge badge-success">{{ $row->course->code }}</span>
                                    <span class="ml-1 text-slate-600">{{ $row->course->name }}</span>
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
                            <td class="td whitespace-nowrap text-slate-600">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="log-in" class="h-4 w-4 text-emerald-500" />
                                    {{ $row->check_in_at ? \Illuminate\Support\Carbon::parse($row->check_in_at)->format('H:i') : '—' }}
                                </span>
                            </td>
                            <td class="td whitespace-nowrap text-slate-600">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="log-out" class="h-4 w-4 text-slate-400" />
                                    {{ $row->check_out_at ? \Illuminate\Support\Carbon::parse($row->check_out_at)->format('H:i') : '—' }}
                                </span>
                            </td>
                            <td class="td">
                                @if ($row->check_in_status === 'terlambat')
                                    <span class="badge badge-warn"><x-icon name="alarm-clock" class="h-3.5 w-3.5" /> Terlambat</span>
                                @elseif ($row->check_in_status === 'tepat_waktu')
                                    <span class="badge badge-success"><x-icon name="circle-check" class="h-3.5 w-3.5" /> Tepat Waktu</span>
                                @else
                                    <span class="text-slate-300">—</span>
                                @endif
                            </td>
                            <td class="td text-right">
                                <a href="{{ route('admin.presensi.show', $row) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-sm font-medium text-blue-600 transition-colors hover:bg-blue-50">
                                    <x-icon name="eye" class="h-4 w-4" /> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-14">
                                <div class="flex flex-col items-center text-center">
                                    <span class="mb-3 grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-slate-400">
                                        <x-icon name="calendar-check" class="h-6 w-6" />
                                    </span>
                                    <p class="text-sm font-medium text-slate-600">Tidak ada data presensi</p>
                                    <p class="mt-0.5 text-sm text-slate-400">Coba ubah filter atau tunggu mahasiswa melakukan presensi.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($presensi->hasPages())
        <div class="mt-4">{{ $presensi->withQueryString()->links() }}</div>
    @endif
</x-admin-layout>

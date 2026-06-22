<x-admin-layout :header="'Kelola Mata Kuliah'" title="Mata Kuliah" :subheader="'Daftar mata kuliah & jam presensi per matkul'">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" class="relative w-full sm:max-w-xs">
            <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400">
                <x-icon name="search" class="h-5 w-5" />
            </span>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / kode / dosen" class="input pl-10" />
        </form>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary shrink-0">
            <x-icon name="plus" class="h-5 w-5" /> Tambah Matkul
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Kode</th>
                        <th class="th">Mata Kuliah</th>
                        <th class="th">Dosen</th>
                        <th class="th">Jam (Masuk / Terlambat / Pulang)</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($courses as $course)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="td">
                                <span class="badge badge-success">{{ $course->code }}</span>
                            </td>
                            <td class="td font-medium text-slate-800">{{ $course->name }}</td>
                            <td class="td text-slate-600">{{ $course->lecturer }}</td>
                            <td class="td whitespace-nowrap text-slate-600">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="clock" class="h-4 w-4 text-slate-400" />
                                    {{ \Illuminate\Support\Str::of($course->check_in_start)->substr(0, 5) }}
                                    / {{ \Illuminate\Support\Str::of($course->late_after)->substr(0, 5) }}
                                    / {{ \Illuminate\Support\Str::of($course->check_out_start)->substr(0, 5) }}
                                </span>
                            </td>
                            <td class="td">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.courses.edit', $course) }}" title="Edit"
                                       class="grid h-9 w-9 place-items-center rounded-lg text-slate-500 transition-colors hover:bg-blue-50 hover:text-blue-600">
                                        <x-icon name="square-pen" class="h-5 w-5" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="inline" data-confirm-delete data-label="mata kuliah" data-name="{{ $course->name }}" data-note=" beserta semua presensi terkait">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                                class="grid h-9 w-9 place-items-center rounded-lg text-slate-500 transition-colors hover:bg-rose-50 hover:text-rose-600">
                                            <x-icon name="trash-2" class="h-5 w-5" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-14">
                                <div class="flex flex-col items-center text-center">
                                    <span class="mb-3 grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-slate-400">
                                        <x-icon name="clipboard-list" class="h-6 w-6" />
                                    </span>
                                    <p class="text-sm font-medium text-slate-600">Belum ada mata kuliah</p>
                                    <p class="mt-0.5 text-sm text-slate-400">Tambahkan mata kuliah untuk mulai mengatur jam presensi.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($courses->hasPages())
        <div class="mt-4">{{ $courses->withQueryString()->links() }}</div>
    @endif
</x-admin-layout>

<x-admin-layout :header="'Kelola Mahasiswa'" title="Mahasiswa" :subheader="'Akun mahasiswa yang dapat melakukan presensi'">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="GET" class="relative w-full sm:max-w-xs">
            <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400">
                <x-icon name="search" class="h-5 w-5" />
            </span>
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / NIM / username" class="input pl-10" />
        </form>
        <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-primary shrink-0">
            <x-icon name="plus" class="h-5 w-5" /> Tambah Mahasiswa
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Mahasiswa</th>
                        <th class="th">NIM</th>
                        <th class="th">Username</th>
                        <th class="th">Email</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($mahasiswa as $m)
                        <tr class="transition-colors hover:bg-slate-50/70">
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-blue-50 text-xs font-bold text-blue-700">
                                        {{ strtoupper(\Illuminate\Support\Str::substr($m->name, 0, 2)) }}
                                    </span>
                                    <span class="font-medium text-slate-800">{{ $m->name }}</span>
                                </div>
                            </td>
                            <td class="td text-slate-600">{{ $m->nim }}</td>
                            <td class="td text-slate-600">{{ $m->username }}</td>
                            <td class="td text-slate-600">{{ $m->email }}</td>
                            <td class="td">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.mahasiswa.edit', $m) }}" title="Edit"
                                       class="grid h-9 w-9 place-items-center rounded-lg text-slate-500 transition-colors hover:bg-blue-50 hover:text-blue-600">
                                        <x-icon name="square-pen" class="h-5 w-5" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.mahasiswa.reset-password', $m) }}" class="inline" onsubmit="return submitResetPassword(this);">
                                        @csrf
                                        <input type="hidden" name="password" value="">
                                        <input type="hidden" name="password_confirmation" value="">
                                        <button type="submit" title="Reset password"
                                                class="grid h-9 w-9 place-items-center rounded-lg text-slate-500 transition-colors hover:bg-amber-50 hover:text-amber-600">
                                            <x-icon name="key-round" class="h-5 w-5" />
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.mahasiswa.destroy', $m) }}" class="inline" onsubmit="return confirm('Hapus mahasiswa {{ $m->name }}?');">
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
                                        <x-icon name="users" class="h-6 w-6" />
                                    </span>
                                    <p class="text-sm font-medium text-slate-600">Belum ada data mahasiswa</p>
                                    <p class="mt-0.5 text-sm text-slate-400">Tambahkan mahasiswa untuk mulai mencatat presensi.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($mahasiswa->hasPages())
        <div class="mt-4">{{ $mahasiswa->withQueryString()->links() }}</div>
    @endif

    <script>
        function submitResetPassword(form) {
            var pwd = prompt('Masukkan password baru (minimal 8 karakter):');
            if (!pwd || pwd.length < 8) {
                if (pwd !== null) alert('Password minimal 8 karakter.');
                return false;
            }
            var conf = prompt('Konfirmasi password baru:');
            if (pwd !== conf) {
                alert('Password tidak cocok.');
                return false;
            }
            form.querySelector('[name="password"]').value = pwd;
            form.querySelector('[name="password_confirmation"]').value = conf;
            return true;
        }
    </script>
</x-admin-layout>

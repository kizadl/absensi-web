<x-admin-layout :header="'Kelola Mahasiswa'" title="Mahasiswa">
    <div class="flex items-center justify-between mb-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / NIM / username"
                class="rounded-md border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
            <button type="submit"
                class="rounded-md bg-slate-700 px-3 py-2 text-sm text-white hover:bg-slate-800">Cari</button>
        </form>
        <a href="{{ route('admin.mahasiswa.create') }}"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            + Tambah Mahasiswa
        </a>
    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm border border-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3 font-medium">Nama</th>
                    <th class="px-4 py-3 font-medium">NIM</th>
                    <th class="px-4 py-3 font-medium">Username</th>
                    <th class="px-4 py-3 font-medium">Email</th>
                    <th class="px-4 py-3 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($mahasiswa as $m)
                    <tr>
                        <td class="px-4 py-3 text-slate-800">{{ $m->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $m->nim }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $m->username }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $m->email }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('admin.mahasiswa.edit', $m) }}"
                                class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.mahasiswa.reset-password', $m) }}"
                                class="inline ml-2"
                                onsubmit="return submitResetPassword(this);">
                                @csrf
                                <input type="hidden" name="password" value="">
                                <input type="hidden" name="password_confirmation" value="">
                                <button type="submit" class="text-amber-600 hover:underline">Reset Pwd</button>
                            </form>
                            <form method="POST" action="{{ route('admin.mahasiswa.destroy', $m) }}"
                                class="inline ml-2"
                                onsubmit="return confirm('Hapus mahasiswa ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-400">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $mahasiswa->links() }}</div>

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

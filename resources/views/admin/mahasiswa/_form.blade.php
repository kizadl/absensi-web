@php $editing = isset($mahasiswa); @endphp

@if ($errors->any())
    <div class="mb-4 rounded-md bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700">Nama</label>
        <input type="text" name="name" value="{{ old('name', $mahasiswa->name ?? '') }}"
            class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700">NIM</label>
        <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim ?? '') }}"
            class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700">Username</label>
        <input type="text" name="username" value="{{ old('username', $mahasiswa->username ?? '') }}"
            class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700">Email</label>
        <input type="email" name="email" value="{{ old('email', $mahasiswa->email ?? '') }}"
            class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700">No. HP</label>
        <input type="text" name="phone" value="{{ old('phone', $mahasiswa->phone ?? '') }}"
            class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
    </div>
    @unless ($editing)
        <div>
            <label class="block text-sm font-medium text-slate-700">Password</label>
            <input type="password" name="password"
                class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>
    @endunless
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit"
        class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        {{ $editing ? 'Simpan Perubahan' : 'Tambah Mahasiswa' }}
    </button>
    <a href="{{ route('admin.mahasiswa.index') }}"
        class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
        Batal
    </a>
</div>

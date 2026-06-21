@php $editing = isset($mahasiswa); @endphp

@if ($errors->any())
    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <div class="flex items-start gap-2.5">
            <x-icon name="circle-alert" class="mt-0.5 h-5 w-5 shrink-0 text-rose-500" />
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="label">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name', $mahasiswa->name ?? '') }}" class="input" placeholder="cth. Aditya Pratama" />
    </div>
    <div>
        <label for="nim" class="label">NIM</label>
        <input id="nim" type="text" name="nim" value="{{ old('nim', $mahasiswa->nim ?? '') }}" class="input" placeholder="cth. 2024010001" />
    </div>
    <div>
        <label for="username" class="label">Username</label>
        <input id="username" type="text" name="username" value="{{ old('username', $mahasiswa->username ?? '') }}" class="input" placeholder="dipakai untuk login mobile" />
    </div>
    <div>
        <label for="email" class="label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $mahasiswa->email ?? '') }}" class="input" placeholder="cth. adit@student.kampus.ac.id" />
    </div>
    <div>
        <label for="phone" class="label">No. HP</label>
        <input id="phone" type="text" name="phone" value="{{ old('phone', $mahasiswa->phone ?? '') }}" class="input" placeholder="cth. 081234567890" />
    </div>
    @unless ($editing)
        <div>
            <label for="password" class="label">Password</label>
            <input id="password" type="password" name="password" class="input" placeholder="minimal 8 karakter" />
        </div>
        <div>
            <label for="password_confirmation" class="label">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input" placeholder="ulangi password" />
        </div>
    @endunless
</div>

<div class="mt-7 flex items-center gap-3 border-t border-slate-100 pt-5">
    <button type="submit" class="btn btn-primary">
        <x-icon name="save" class="h-5 w-5" /> {{ $editing ? 'Simpan Perubahan' : 'Tambah Mahasiswa' }}
    </button>
    <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
</div>

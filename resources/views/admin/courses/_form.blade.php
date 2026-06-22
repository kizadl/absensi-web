@php $editing = isset($course); @endphp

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
        <label for="name" class="label">Nama Mata Kuliah</label>
        <input id="name" type="text" name="name" value="{{ old('name', $course->name ?? '') }}" class="input" placeholder="cth. Pemrograman Web" />
    </div>
    <div>
        <label for="code" class="label">Kode Matkul</label>
        <input id="code" type="text" name="code" value="{{ old('code', $course->code ?? '') }}" class="input" placeholder="cth. IF301" />
    </div>
    <div class="md:col-span-2">
        <label for="lecturer" class="label">Dosen Pengampu</label>
        <input id="lecturer" type="text" name="lecturer" value="{{ old('lecturer', $course->lecturer ?? '') }}" class="input" placeholder="cth. Budi Santoso, M.Kom." />
    </div>
</div>

<div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-5">
    <x-icon name="clock" class="h-5 w-5 text-blue-600" />
    <h2 class="text-sm font-semibold text-slate-800">Jam Presensi Mata Kuliah</h2>
</div>
<div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
    <div>
        <label for="check_in_start" class="label">Jam Masuk</label>
        <input id="check_in_start" type="time" name="check_in_start" value="{{ old('check_in_start', isset($course) ? \Illuminate\Support\Str::of($course->check_in_start)->substr(0, 5) : '') }}" class="input" />
    </div>
    <div>
        <label for="late_after" class="label">Batas Terlambat</label>
        <input id="late_after" type="time" name="late_after" value="{{ old('late_after', isset($course) ? \Illuminate\Support\Str::of($course->late_after)->substr(0, 5) : '') }}" class="input" />
    </div>
    <div>
        <label for="check_out_start" class="label">Jam Pulang</label>
        <input id="check_out_start" type="time" name="check_out_start" value="{{ old('check_out_start', isset($course) ? \Illuminate\Support\Str::of($course->check_out_start)->substr(0, 5) : '') }}" class="input" />
    </div>
</div>

<div class="mt-7 flex items-center gap-3 border-t border-slate-100 pt-5">
    <button type="submit" class="btn btn-primary">
        <x-icon name="save" class="h-5 w-5" /> {{ $editing ? 'Simpan Perubahan' : 'Tambah Matkul' }}
    </button>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Batal</a>
</div>

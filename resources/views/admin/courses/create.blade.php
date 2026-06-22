<x-admin-layout :header="'Tambah Mata Kuliah'" title="Tambah Mata Kuliah" :subheader="'Buat mata kuliah baru beserta jam presensinya'">
    <a href="{{ route('admin.courses.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition-colors hover:text-slate-700">
        <x-icon name="arrow-right" class="h-4 w-4 rotate-180" /> Kembali ke daftar
    </a>
    <div class="card max-w-2xl p-6 sm:p-7">
        <form method="POST" action="{{ route('admin.courses.store') }}">
            @csrf
            @include('admin.courses._form')
        </form>
    </div>
</x-admin-layout>

<x-admin-layout :header="'Tambah Mahasiswa'" title="Tambah Mahasiswa">
    <div class="max-w-2xl rounded-xl bg-white shadow-sm border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.mahasiswa.store') }}">
            @csrf
            @include('admin.mahasiswa._form')
        </form>
    </div>
</x-admin-layout>

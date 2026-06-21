<x-admin-layout :header="'Edit Mahasiswa'" title="Edit Mahasiswa">
    <div class="max-w-2xl rounded-xl bg-white shadow-sm border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.mahasiswa.update', $mahasiswa) }}">
            @csrf
            @method('PUT')
            @include('admin.mahasiswa._form')
        </form>
    </div>
</x-admin-layout>

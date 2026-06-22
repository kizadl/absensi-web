<x-admin-layout :header="'Edit Mata Kuliah'" title="Edit Mata Kuliah" :subheader="$course->name">
    <a href="{{ route('admin.courses.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 transition-colors hover:text-slate-700">
        <x-icon name="arrow-right" class="h-4 w-4 rotate-180" /> Kembali ke daftar
    </a>
    <div class="card max-w-2xl p-6 sm:p-7">
        <form method="POST" action="{{ route('admin.courses.update', $course) }}">
            @csrf
            @method('PUT')
            @include('admin.courses._form')
        </form>
    </div>
</x-admin-layout>

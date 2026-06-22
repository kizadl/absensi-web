@php
    $nav = [
        ['route' => 'admin.dashboard',       'match' => 'admin.dashboard',   'label' => 'Dashboard',  'icon' => 'layout-dashboard'],
        ['route' => 'admin.mahasiswa.index', 'match' => 'admin.mahasiswa.*', 'label' => 'Mahasiswa',  'icon' => 'graduation-cap'],
        ['route' => 'admin.courses.index',   'match' => 'admin.courses.*',   'label' => 'Mata Kuliah', 'icon' => 'clipboard-list'],
        ['route' => 'admin.presensi.index',  'match' => 'admin.presensi.*',  'label' => 'Presensi',   'icon' => 'calendar-check'],
        ['route' => 'admin.settings.edit',   'match' => 'admin.settings.*',  'label' => 'Pengaturan', 'icon' => 'settings'],
    ];
    $user = auth()->user();
@endphp
<aside class="flex h-full flex-col bg-blue-700 text-white">
    <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/15">
            <x-icon name="map-pin" class="h-5 w-5 text-white" />
        </span>
        <div class="leading-tight">
            <p class="text-base font-bold">E-Presensi</p>
            <p class="text-[11px] text-blue-200">Panel Dosen</p>
        </div>
    </div>

    <nav class="flex-1 space-y-1 px-3 py-4">
        @foreach ($nav as $item)
            @php $active = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               @class([
                   'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                   'bg-white text-blue-700 shadow-sm' => $active,
                   'text-blue-100 hover:bg-white/10 hover:text-white' => ! $active,
               ])>
                <x-icon name="{{ $item['icon'] }}" @class(['h-5 w-5', 'text-blue-600' => $active]) />
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="border-t border-white/10 p-3">
        <div class="flex items-center gap-3 rounded-xl px-2 py-1.5">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/15 text-sm font-bold">
                {{ strtoupper(\Illuminate\Support\Str::substr($user->name, 0, 2)) }}
            </span>
            <div class="min-w-0 leading-tight">
                <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                <p class="truncate text-[11px] text-blue-200">{{ $user->email }}</p>
            </div>
        </div>
    </div>
</aside>

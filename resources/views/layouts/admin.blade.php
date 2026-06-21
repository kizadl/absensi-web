<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'E-Presensi Admin' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="h-full bg-slate-50 font-sans">
    <div x-data="{ sidebar: false }" class="min-h-full">
        {{-- Mobile overlay --}}
        <div x-show="sidebar" x-cloak @click="sidebar = false"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"></div>

        {{-- Sidebar --}}
        <div :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
             class="fixed inset-y-0 left-0 z-40 w-64 transition-transform duration-200 ease-out lg:translate-x-0">
            @include('admin.partials.sidebar')
        </div>

        {{-- Content column --}}
        <div class="flex min-h-full flex-col lg:pl-64">
            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/80 px-4 backdrop-blur sm:px-6">
                <button @click="sidebar = true" class="-ml-1 rounded-lg p-1.5 text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-700 lg:hidden">
                    <x-icon name="menu" class="h-6 w-6" />
                </button>
                <div class="min-w-0 flex-1">
                    <h1 class="truncate text-base font-semibold text-slate-900">{{ $header ?? 'Dashboard' }}</h1>
                    @if ($subheader)
                        <p class="truncate text-xs text-slate-500">{{ $subheader }}</p>
                    @endif
                </div>

                <div x-data="{ menu: false }" class="relative">
                    <button @click="menu = !menu"
                            class="flex items-center gap-2 rounded-full py-1 pl-1 pr-2.5 transition-colors hover:bg-slate-100">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-blue-600 text-xs font-bold text-white">
                            {{ strtoupper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 2)) }}
                        </span>
                        <span class="hidden text-sm font-medium text-slate-700 sm:block">{{ auth()->user()->name }}</span>
                        <x-icon name="chevron-down" class="h-4 w-4 text-slate-400" />
                    </button>
                    <div x-show="menu" x-cloak @click.outside="menu = false"
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-56 origin-top-right rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg shadow-slate-900/5">
                        <div class="border-b border-slate-100 px-3 py-2">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="pt-1">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-rose-600 transition-colors hover:bg-rose-50">
                                <x-icon name="log-out" class="h-4 w-4" /> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            @if (session('success') || session('status'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        <x-icon name="circle-check" class="h-5 w-5 text-emerald-600" /> {{ session('success') ?? session('status') }}
                    </div>
                </div>
            @endif
            @if (session('error'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                        <x-icon name="circle-x" class="h-5 w-5 text-rose-600" /> {{ session('error') }}
                    </div>
                </div>
            @endif

            <main class="animate-rise flex-1 p-4 sm:p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>

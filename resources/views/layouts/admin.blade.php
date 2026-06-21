<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'E-Presensi Admin' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="h-full">
    <div class="min-h-full flex">
        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white shadow-sm border-b border-slate-200">
                <div class="px-6 py-4 flex items-center justify-between">
                    <h1 class="text-lg font-semibold text-slate-800">{{ $header ?? '' }}</h1>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="text-sm text-slate-600 hover:text-blue-600">
                            Keluar ({{ auth()->user()->name }})
                        </button>
                    </form>
                </div>
            </header>

            @if (session('status'))
                <div class="mx-6 mt-4 rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <main class="flex-1 p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>

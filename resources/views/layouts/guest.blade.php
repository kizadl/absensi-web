<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'E-Presensi') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-sans">
    <div class="relative flex min-h-full items-center justify-center overflow-hidden p-4">
        {{-- soft brand accents --}}
        <div class="pointer-events-none absolute -right-28 -top-28 h-80 w-80 rounded-full bg-blue-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-28 h-80 w-80 rounded-full bg-blue-300/30 blur-3xl"></div>
        <div class="relative w-full max-w-md">
            {{ $slot }}
        </div>
    </div>
</body>
</html>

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
    {{-- SweetAlert2 — konfirmasi seragam (hapus & reset password) menggantikan dialog native. --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .swal2-popup { border-radius: 1rem; font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif; padding: 1.75rem; }
        .swal2-title { font-size: 1.125rem; color: #1e293b; }
        .swal2-html-container { color: #475569; font-size: 0.925rem; }
        .swal2-actions { gap: 0.5rem; }
        .swal2-confirm, .swal2-cancel { border-radius: 0.625rem !important; font-weight: 600; box-shadow: none !important; padding: 0.55rem 1.1rem; }
        .swal2-input { border-radius: 0.625rem; border-color: #e2e8f0; box-shadow: none; }
        .swal2-input:focus { border-color: #2563EB; box-shadow: 0 0 0 3px rgba(37,99,235,.15); }
        .swal2-validation-message { border-radius: 0.625rem; }
    </style>
    <script>
        // Konfirmasi terpusat untuk seluruh panel admin. Tandai form dengan data-attribute:
        //   Hapus        : data-confirm-delete data-label="mahasiswa" data-name="..." [data-note="..."]
        //   Reset password: data-reset-password data-name="..."
        // Nama di-render sebagai teks (auto-escape SweetAlert) sehingga aman dari karakter kutip.
        (function () {
            function escapeHtml(s) {
                return String(s).replace(/[&<>"']/g, function (c) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
                });
            }

            document.addEventListener('submit', function (e) {
                var form = e.target;
                if (typeof Swal === 'undefined' || !form.matches) return;

                if (form.matches('[data-confirm-delete]')) {
                    e.preventDefault();
                    var name = form.dataset.name || '';
                    var label = form.dataset.label || 'data ini';
                    var note = form.dataset.note || '';
                    Swal.fire({
                        icon: 'warning',
                        title: 'Hapus ' + label + '?',
                        text: (name ? '"' + name + '"' : 'Data ini') + ' akan dihapus permanen' + note + '.',
                        showCancelButton: true,
                        reverseButtons: true,
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#e11d48',
                        cancelButtonColor: '#64748b',
                    }).then(function (r) { if (r.isConfirmed) form.submit(); });
                    return;
                }

                if (form.matches('[data-reset-password]')) {
                    e.preventDefault();
                    var who = form.dataset.name || 'mahasiswa';
                    Swal.fire({
                        title: 'Reset Password',
                        html: '<p style="margin:0 0 .75rem;color:#475569;font-size:.9rem">Password baru untuk <b>' + escapeHtml(who) + '</b></p>'
                            + '<input id="swalPw1" type="password" class="swal2-input" placeholder="Password baru (min. 8 karakter)" autocomplete="new-password">'
                            + '<input id="swalPw2" type="password" class="swal2-input" placeholder="Ulangi password baru" autocomplete="new-password">',
                        focusConfirm: false,
                        showCancelButton: true,
                        reverseButtons: true,
                        confirmButtonText: 'Simpan',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#2563EB',
                        cancelButtonColor: '#64748b',
                        preConfirm: function () {
                            var p1 = document.getElementById('swalPw1').value;
                            var p2 = document.getElementById('swalPw2').value;
                            if (!p1 || p1.length < 8) { Swal.showValidationMessage('Password minimal 8 karakter'); return false; }
                            if (p1 !== p2) { Swal.showValidationMessage('Password tidak cocok'); return false; }
                            return p1;
                        },
                    }).then(function (r) {
                        if (r.isConfirmed) {
                            form.querySelector('[name="password"]').value = r.value;
                            form.querySelector('[name="password_confirmation"]').value = r.value;
                            form.submit();
                        }
                    });
                    return;
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>

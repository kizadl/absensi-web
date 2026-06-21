<x-guest-layout>
    <div class="card animate-rise p-8" x-data="{ show: false }">
        <div class="mb-7 flex flex-col items-center text-center">
            <span class="mb-4 grid h-16 w-16 place-items-center rounded-2xl bg-blue-600 shadow-lg shadow-blue-600/30">
                <x-icon name="map-pin" class="h-8 w-8 text-white" />
            </span>
            <h1 class="text-2xl font-bold text-slate-900">E-Presensi</h1>
            <p class="mt-1 text-sm text-slate-500">Masuk ke panel admin untuk mengelola presensi.</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        @if ($errors->any())
            <div class="mb-5 flex items-center gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                <x-icon name="circle-alert" class="h-5 w-5 shrink-0 text-rose-500" />
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="label">Email</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400">
                        <x-icon name="mail" class="h-5 w-5" />
                    </span>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           class="input pl-10" placeholder="admin@kampus.ac.id" />
                </div>
            </div>

            <div>
                <label for="password" class="label">Password</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 grid w-10 place-items-center text-slate-400">
                        <x-icon name="lock" class="h-5 w-5" />
                    </span>
                    <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="current-password"
                           class="input px-10" placeholder="••••••••" />
                    <button type="button" @click="show = !show" tabindex="-1"
                            class="absolute inset-y-0 right-0 grid w-10 place-items-center text-slate-400 transition-colors hover:text-slate-600">
                        <x-icon name="eye" x-show="!show" class="h-5 w-5" />
                        <x-icon name="eye-off" x-show="show" x-cloak class="h-5 w-5" />
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2">
                    <input id="remember_me" type="checkbox" name="remember"
                           class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500/40">
                    <span class="text-sm text-slate-600">Ingat saya</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lupa password?</a>
                @endif
            </div>

            <button type="submit" class="btn btn-primary w-full">
                <x-icon name="log-in" class="h-5 w-5" /> Masuk
            </button>
        </form>

        <div class="mt-6 rounded-xl bg-slate-50 px-4 py-3 text-center text-xs text-slate-500">
            Demo: <span class="font-semibold text-slate-700">admin@kampus.ac.id</span> &middot; <span class="font-semibold text-slate-700">password</span>
        </div>
    </div>
</x-guest-layout>

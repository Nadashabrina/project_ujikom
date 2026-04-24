<x-guest-layout>
<div class="min-h-screen flex bg-gradient-to-br from-slate-100 to-slate-200">

    <!-- LEFT SIDE -->
    <div class="hidden lg:flex w-1/2 items-center justify-center relative overflow-hidden">

        <!-- Background Gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-teal-600 to-emerald-500"></div>

        <!-- Glow Effect -->
        <div class="absolute w-96 h-96 bg-white/20 rounded-full blur-3xl top-10 left-10"></div>
        <div class="absolute w-96 h-96 bg-white/20 rounded-full blur-3xl bottom-10 right-10"></div>

        <div class="relative z-10 text-white text-center px-12">
            <h1 class="text-5xl font-extrabold tracking-wide leading-tight">
                INVENTARIS ALAT
            </h1>

            <p class="mt-4 text-lg opacity-90">
                Sistem Peminjaman & Pengembalian  
                Sarana Prasarana Sekolah
            </p>

            <div class="mt-8 bg-white/20 backdrop-blur-lg px-6 py-4 rounded-2xl shadow-lg border border-white/30">
                <p class="text-sm tracking-wide">
                    Kelola • Pinjam • Kembalikan • Monitoring
                </p>
            </div>
        </div>
    </div>

    <!-- RIGHT SIDE -->
    <div class="flex w-full lg:w-1/2 items-center justify-center px-6 py-12">

        <div class="w-full max-w-md">

            <!-- Card -->
            <div class="bg-white/70 backdrop-blur-xl border border-white/40 shadow-2xl rounded-3xl p-8">

                <!-- Title -->
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-extrabold text-gray-800">
                        Selamat Datang 👋
                    </h2>
                    <p class="text-gray-500 mt-2 text-sm">
                        Silakan login untuk melanjutkan
                    </p>
                </div>

                <!-- Session -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- EMAIL -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">
                            Email
                        </label>

                        <input id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required autofocus autocomplete="username"
                            class="mt-2 w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition shadow-sm"
                            placeholder="Masukkan email">

                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label class="text-sm font-semibold text-gray-700">
                            Password
                        </label>

                        <input id="password"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            class="mt-2 w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 outline-none transition shadow-sm"
                            placeholder="Masukkan password">

                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                    </div>

                    <!-- REMEMBER -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center text-gray-600">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                            <span class="ml-2">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-teal-600 hover:underline"
                               href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <!-- BUTTON -->
                   <!-- BUTTON -->
<button type="submit"
    class="w-full bg-gradient-to-r from-teal-200 to-emerald-200 hover:from-teal-300 hover:to-emerald-300 text-gray-800 font-bold py-3 rounded-xl transition shadow-lg">
    Masuk
</button>
                </form>

                <!-- REGISTER -->
                <p class="text-center text-sm text-gray-600 mt-6">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                       class="text-teal-600 font-semibold hover:underline">
                       Daftar sekarang
                    </a>
                </p>

            </div>

        </div>
    </div>

</div>
</x-guest-layout>
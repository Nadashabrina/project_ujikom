<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-2xl bg-white shadow-xl rounded-2xl overflow-hidden">
            <!-- Top - Registration Icon -->
            <div class="flex items-center justify-center bg-gradient-to-r from-teal-50 to-blue-50 p-6 sm:p-8 h-40 sm:h-48">
                <svg class="w-24 h-24 sm:w-32 sm:h-32 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>

            <!-- Bottom - Form -->
            <div class="px-6 py-8 sm:px-12 sm:py-10">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">DAFTAR AKUN</h1>
                    <p class="text-sm text-gray-600 mt-2">Buat akun baru untuk meminjam buku</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                <svg class="w-5 h-5 text-teal-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                            </span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent text-base transition" />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                <svg class="w-5 h-5 text-teal-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                </svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Masukkan email aktif" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent text-base transition" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Kelas -->
                    <div>
                        <label for="kelas" class="block text-sm font-semibold text-gray-700 mb-2">Kelas</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                <svg class="w-5 h-5 text-teal-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                                </svg>
                            </span>
                           <select id="kelas" name="kelas" required class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent text-base transition appearance-none">
    
    <option value="" disabled {{ old('kelas') ? '' : 'selected' }}>Pilih Kelas</option>

    <!-- PPLG -->
    <option value="10 PPLG 1" {{ old('kelas') == '10 PPLG 1' ? 'selected' : '' }}>10 PPLG 1</option>
    <option value="10 PPLG 2" {{ old('kelas') == '10 PPLG 2' ? 'selected' : '' }}>10 PPLG 2</option>
    <option value="10 PPLG 3" {{ old('kelas') == '10 PPLG 3' ? 'selected' : '' }}>10 PPLG 3</option>
    <option value="11 PPLG 1" {{ old('kelas') == '11 PPLG 1' ? 'selected' : '' }}>11 PPLG 1</option>
    <option value="11 PPLG 2" {{ old('kelas') == '11 PPLG 2' ? 'selected' : '' }}>11 PPLG 2</option>
    <option value="11 PPLG 3" {{ old('kelas') == '11 PPLG 3' ? 'selected' : '' }}>11 PPLG 3</option>
    <option value="12 PPLG 1" {{ old('kelas') == '12 PPLG 1' ? 'selected' : '' }}>12 PPLG 1</option>
    <option value="12 PPLG 2" {{ old('kelas') == '12 PPLG 2' ? 'selected' : '' }}>12 PPLG 2</option>
    <option value="12 PPLG 3" {{ old('kelas') == '12 PPLG 3' ? 'selected' : '' }}>12 PPLG 3</option>

   <!-- TEKNIK OTOMOTIF -->
<option value="10 TO 1" {{ old('kelas') == '10 TO 1' ? 'selected' : '' }}>10 TO 1</option>
<option value="10 TO 2" {{ old('kelas') == '10 TO 2' ? 'selected' : '' }}>10 TO 2</option>
<option value="11 TO 1" {{ old('kelas') == '11 TO 1' ? 'selected' : '' }}>11 TO 1</option>
<option value="11 TO 2" {{ old('kelas') == '11 TO 2' ? 'selected' : '' }}>11 TO 2</option>
<option value="12 TO 1" {{ old('kelas') == '12 TO 1' ? 'selected' : '' }}>12 TO 1</option>
<option value="12 TO 2" {{ old('kelas') == '12 TO 2' ? 'selected' : '' }}>12 TO 2</option>

<!-- BROADCASTING -->
<option value="10 BC 1" {{ old('kelas') == '10 BC 1' ? 'selected' : '' }}>10 BC 1</option>
<option value="10 BC 2" {{ old('kelas') == '10 BC 2' ? 'selected' : '' }}>10 BC 2</option>
<option value="11 BC 1" {{ old('kelas') == '11 BC 1' ? 'selected' : '' }}>11 BC 1</option>
<option value="11 BC 2" {{ old('kelas') == '11 BC 2' ? 'selected' : '' }}>11 BC 2</option>
<option value="12 BC 1" {{ old('kelas') == '12 BC 1' ? 'selected' : '' }}>12 BC 1</option>
<option value="12 BC 2" {{ old('kelas') == '12 BC 2' ? 'selected' : '' }}>12 BC 2</option>

<!-- ANIMASI -->
<option value="10 ANM 1" {{ old('kelas') == '10 ANM 1' ? 'selected' : '' }}>10 ANM 1</option>
<option value="10 ANM 2" {{ old('kelas') == '10 ANM 2' ? 'selected' : '' }}>10 ANM 2</option>
<option value="11 ANM 1" {{ old('kelas') == '11 ANM 1' ? 'selected' : '' }}>11 ANM 1</option>
<option value="11 ANM 2" {{ old('kelas') == '11 ANM 2' ? 'selected' : '' }}>11 ANM 2</option>
<option value="12 ANM 1" {{ old('kelas') == '12 ANM 1' ? 'selected' : '' }}>12 ANM 1</option>
<option value="12 ANM 2" {{ old('kelas') == '12 ANM 2' ? 'selected' : '' }}>12 ANM 2</option>

<!-- TEKNIK PENGELASAN -->
<option value="10 TPFL 1" {{ old('kelas') == '10 TPFL 1' ? 'selected' : '' }}>10 TPFL 1</option>
<option value="10 TPFL 2" {{ old('kelas') == '10 TPFL 2' ? 'selected' : '' }}>10 TPFL 2</option>

<option value="11 TPFL 1" {{ old('kelas') == '11 TPFL 1' ? 'selected' : '' }}>11 TPFL 1</option>
<option value="11 TPFL 2" {{ old('kelas') == '11 TPFL 2' ? 'selected' : '' }}>11 TPFL 2</option>

<option value="12 TPFL 1" {{ old('kelas') == '12 TPFL 1' ? 'selected' : '' }}>12 TPFL 1</option>
</select>
                        </div>
                        <x-input-error :messages="$errors->get('kelas')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                <svg class="w-5 h-5 text-teal-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                </svg>
                            </span>
                            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent text-base transition" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                <svg class="w-5 h-5 text-teal-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                                </svg>
                            </span>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulang password" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent text-base transition" />
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-600 text-sm" />
                    </div>

                    <!-- Info Text -->
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-blue-800">
                            <span class="font-semibold">💡 Tip:</span> Gunakan email dan password yang mudah diingat. Password harus minimal 8 karakter.
                        </p>
                    </div>

                    <!-- Role (Hidden - Default to Siswa) -->
                    <input type="hidden" name="role" value="siswa">

                    <!-- Register Button -->
                    <button type="submit" class="w-full bg-teal-600 text-white font-bold py-3 rounded-lg hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-600 transition mt-6 text-lg">
                        DAFTAR
                    </button>
                </form>

                <!-- Login Link -->
                <div class="text-center mt-6 border-t pt-6">
                    <p class="text-sm text-gray-700">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-teal-600 hover:text-teal-700 font-bold">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>

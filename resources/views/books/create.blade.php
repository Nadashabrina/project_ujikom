@extends('layouts.admin')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('books.index') }}" class="p-2 bg-white rounded-full shadow-sm border border-gray-100 text-gray-500 hover:text-gray-700 transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
    <h1 class="text-3xl font-bold text-gray-800">Tambah Buku Baru</h1>
</div>

<div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <form action="{{ route('books.store') }}" method="POST" class="p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Judul Buku -->
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-2">Judul Buku</label>
                <input type="text" name="judul_buku" value="{{ old('judul_buku') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Contoh: Belajar Laravel 11">
                @error('judul_buku') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Penulis -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Penulis</label>
                <input type="text" name="penulis" value="{{ old('penulis') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Nama penulis">
                @error('penulis') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Penerbit -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Penerbit</label>
                <input type="text" name="penerbit" value="{{ old('penerbit') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Nama penerbit">
                @error('penerbit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Tahun Terbit -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Terbit</label>
                <input type="text" name="tahun_terbit" value="{{ old('tahun_terbit') }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Contoh: 2024">
                @error('tahun_terbit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                <select name="category_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    <option value="" disabled selected>Pilih Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Stok -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Stok Awal</label>
                <input type="number" name="stok" value="{{ old('stok', 1) }}" required min="1"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                @error('stok') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Harga Buku (Untuk Denda) -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Harga Buku (Rp)</label>
                <input type="number" name="harga_buku" value="{{ old('harga_buku') }}" required min="0"
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Contoh: 85000">
                <p class="text-xs text-gray-500 mt-1">* Digunakan sebagai dasar perhitungan denda hilang/rusak.</p>
                @error('harga_buku') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-6 border-t flex gap-4">
            <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                Simpan Buku
            </button>
            <a href="{{ route('books.index') }}" class="flex-1 bg-gray-100 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-200 transition text-center">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

@extends('layouts.siswa')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('loans.index') }}" class="p-2 bg-white rounded-full shadow-sm border border-gray-100 text-gray-500 hover:text-gray-700 transition">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </a>
    <h1 class="text-3xl font-bold text-gray-800">Ajukan Peminjaman Buku</h1>
</div>

@if(session('error'))
<div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
    {{ session('error') }}
</div>
@endif

<div class="max-w-2xl bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
    <div class="p-8">
        <form action="{{ route('loans.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Pilih Buku -->
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Buku</label>
                <select name="book_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                    <option value="" disabled selected>-- Cari Judul Buku --</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->judul_buku }} (Tersedia: {{ $book->stok }})
                        </option>
                    @endforeach
                </select>
                @error('book_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Jumlah -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Jumlah Pinjam</label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                    @error('jumlah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Tanggal Pinjam -->
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                    @error('tanggal_pinjam') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="bg-blue-50 p-4 rounded-xl border border-blue-100 flex gap-3">
                <div class="text-blue-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="text-xs text-blue-700 leading-relaxed">
                    <strong>Catatan:</strong> Pengajuan Anda akan ditinjau oleh Admin. Jika disetujui, Anda wajib mengembalikan buku tepat waktu sesuai batas yang ditentukan untuk menghindari denda keterlambatan.
                </div>
            </div>

            <div class="pt-4 flex gap-4">
                <button type="submit" class="flex-1 bg-emerald-600 text-white font-bold py-4 rounded-xl hover:bg-emerald-700 transition shadow-lg shadow-emerald-100">
                    Kirim Pengajuan
                </button>
                <a href="{{ route('loans.index') }}" class="flex-1 bg-gray-100 text-gray-700 font-bold py-4 rounded-xl hover:bg-gray-200 transition text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

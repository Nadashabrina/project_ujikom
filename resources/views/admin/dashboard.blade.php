@extends('layouts.admin')

@section('content')

<!-- Welcome Banner -->
<div class="mb-8 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-8 shadow-xl text-white">
    <h1 class="text-3xl font-bold">
        Halo, {{ auth()->user()->name }} 👋
    </h1>
    <p class="mt-2 opacity-90">
        Selamat datang di Perpustakaan Digital. Kelola buku, peminjaman, dan siswa dengan mudah hari ini.
    </p>
</div>

<!-- STATISTICS -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

    <!-- Total Buku -->
    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-500 hover:shadow-xl transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Total Buku</p>
                <h2 class="text-3xl font-extrabold text-gray-800 mt-2">
                    {{ \App\Models\Book::count() }}
                </h2>
            </div>
            <div class="text-4xl">📖</div>
        </div>
    </div>

    <!-- Total Peminjaman -->
    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-green-500 hover:shadow-xl transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Total Peminjaman</p>
                <h2 class="text-3xl font-extrabold text-gray-800 mt-2">
                    {{ \App\Models\Loan::count() }}
                </h2>
            </div>
            <div class="text-4xl">🔄</div>
        </div>
    </div>

    <!-- Sedang Dipinjam -->
    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-xl transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Sedang Dipinjam</p>
                <h2 class="text-3xl font-extrabold text-gray-800 mt-2">
                    {{ \App\Models\Loan::where('status', 'approved')->count() }}
                </h2>
            </div>
            <div class="text-4xl">⏳</div>
        </div>
    </div>

    <!-- Total User -->
    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-purple-500 hover:shadow-xl transition">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm font-bold uppercase tracking-wider">Total Siswa</p>
                <h2 class="text-3xl font-extrabold text-gray-800 mt-2">
                    {{ \App\Models\User::where('role', 'siswa')->count() }}
                </h2>
            </div>
            <div class="text-4xl">👥</div>
        </div>
    </div>

</div>


<!-- CONTENT -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-3">

    <!-- Peminjaman Terbaru -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">

        <div class="flex justify-between items-center mb-5">
            <h2 class="text-lg font-bold text-gray-800">
                Peminjaman Terbaru
            </h2>
        </div>

        @php
            $loans = \App\Models\Loan::with(['user', 'book'])->latest()->take(10)->get();
        @endphp

        <div class="space-y-3 max-h-[400px] overflow-y-auto pr-2">

            @forelse($loans as $loan)
            <div class="flex justify-between items-center p-4 rounded-xl border border-gray-50 hover:bg-gray-50 transition">

                <div>
                    <p class="font-bold text-gray-800">
                        {{ $loan->user->name ?? 'User' }}
                    </p>
                    <p class="text-sm text-blue-600 font-medium">
                        {{ $loan->book->judul_buku ?? 'Buku' }}
                    </p>
                </div>

                <div>
                    @if($loan->status === 'returned')
                        <span class="text-[10px] font-extrabold px-3 py-1 rounded-full bg-green-100 text-green-700 uppercase tracking-tighter">
                            Dikembalikan
                        </span>
                    @elseif($loan->status === 'approved')
                        <span class="text-[10px] font-extrabold px-3 py-1 rounded-full bg-blue-100 text-blue-700 uppercase tracking-tighter">
                            Dipinjam
                        </span>
                    @else
                        <span class="text-[10px] font-extrabold px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 uppercase tracking-tighter">
                            Pending
                        </span>
                    @endif
                </div>

            </div>
            @empty
                <div class="flex flex-col items-center py-10">
                    <div class="text-4xl mb-2 opacity-20">📭</div>
                    <p class="text-center text-gray-400">Belum ada peminjaman</p>
                </div>
            @endforelse

        </div>

    </div>


    <!-- Buku Terpopuler / Tersedia -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">

        <div class="flex justify-between items-center mb-5">
            <h2 class="text-lg font-bold text-gray-800">
                Koleksi Buku Terbaru
            </h2>
        </div>

        @php
            $books = \App\Models\Book::latest()->take(10)->get();
        @endphp

        <div class="space-y-3 max-h-[400px] overflow-y-auto pr-2">

            @forelse($books as $book)
            <div class="flex justify-between items-center p-4 rounded-xl border border-gray-50 hover:bg-gray-50 transition">

                <div>
                    <p class="font-bold text-gray-800">
                        {{ $book->judul_buku }}
                    </p>
                    <p class="text-sm text-gray-500">
                        Stok: <span class="font-bold text-gray-700">{{ $book->stok }}</span>
                    </p>
                </div>

                <div class="text-xs font-bold text-gray-400">
                    {{ $book->kode_buku }}
                </div>

            </div>
            @empty
                <div class="flex flex-col items-center py-10">
                    <div class="text-4xl mb-2 opacity-20">📚</div>
                    <p class="text-center text-gray-400">Tidak ada buku tersedia</p>
                </div>
            @endforelse

        </div>

    </div>

</div>

@endsection

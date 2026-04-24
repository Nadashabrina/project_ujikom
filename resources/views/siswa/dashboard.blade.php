@extends('layouts.siswa')

@section('content')

<!-- Header -->
<div class="mb-8 rounded-3xl p-8 shadow-lg bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-500 text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-white/10 backdrop-blur-sm"></div>
    <div class="relative z-10">
        <h1 class="text-4xl font-extrabold">
            Halo, {{ auth()->user()->name }} 👋
        </h1>
        <p class="mt-2 text-sm opacity-90">
            Selamat datang di Perpustakaan Digital. Jelajahi dan pinjam buku favoritmu 📚
        </p>
    </div>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <!-- Card -->
    <div class="bg-white rounded-3xl p-6 shadow hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500 font-semibold">Peminjaman Aktif</p>
            <span class="text-2xl">📚</span>
        </div>
        <p class="text-4xl font-extrabold text-gray-800 mt-4">
            {{ \App\Models\Loan::where('user_id', auth()->id())
                ->whereIn('status', ['pending', 'approved'])
                ->count() }}
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500 font-semibold">Total Peminjaman</p>
            <span class="text-2xl">📊</span>
        </div>
        <p class="text-4xl font-extrabold text-gray-800 mt-4">
            {{ \App\Models\Loan::where('user_id', auth()->id())->count() }}
        </p>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500 font-semibold">Denda Pending</p>
            <span class="text-2xl">💰</span>
        </div>
        <p class="text-3xl font-extrabold text-red-500 mt-4">
            Rp {{ number_format(\App\Models\Loan::where('user_id', auth()->id())->where('denda', '>', 0)->where('denda_status', '!=', 'lunas')->sum('denda'), 0, ',', '.') }}
        </p>
    </div>

</div>

<!-- PINJAMAN AKTIF -->
<div class="bg-white rounded-3xl shadow border border-gray-100 overflow-hidden">

    <!-- Header -->
    <div class="px-6 py-5 flex justify-between items-center border-b">
        <h2 class="text-lg font-bold text-gray-800">📌 Pinjaman Aktif</h2>
        <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-emerald-600 hover:underline">
            Lihat Semua →
        </a>
    </div>

    @php
        $activeLoans = \App\Models\Loan::where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'approved'])
            ->with('book')
            ->latest()
            ->take(5)
            ->get();
    @endphp

    @if($activeLoans->count())
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">Buku</th>
                        <th class="px-6 py-4 text-center">Jumlah</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($activeLoans as $loan)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-semibold text-gray-800">
                            {{ $loan->book->judul_buku ?? '-' }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            {{ $loan->jumlah }}
                        </td>

                        <td class="px-6 py-4 text-gray-500">
                            {{ $loan->tanggal_pinjam }}
                        </td>

                        <td class="px-6 py-4">
                            @if($loan->status == 'approved')
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-600">
                                    ✔ Dipinjam
                                </span>
                            @elseif($loan->status == 'rejected')
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-600">
                                    ✖ Ditolak
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-600">
                                    ⏳ Menunggu
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="py-12 text-center">
            <div class="text-5xl opacity-20 mb-3">📚</div>
            <p class="text-gray-400">Belum ada peminjaman aktif</p>
            <a href="{{ route('loans.create') }}"
               class="inline-block mt-4 px-5 py-2 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition">
               Pinjam Buku
            </a>
        </div>
    @endif

</div>

@endsection
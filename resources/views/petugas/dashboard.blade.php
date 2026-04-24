@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard Petugas</h1>
    <p class="text-gray-500">Selamat datang di panel petugas perpustakaan.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div class="flex items-center gap-4 mb-4">
            <div class="p-3 bg-orange-100 text-orange-600 rounded-xl">
                <i class="fas fa-undo-alt fa-2x"></i>
            </div>
            <div>
                <h3 class="text-gray-400 text-sm font-bold uppercase tracking-wider">Menunggu Validasi</h3>
                <p class="text-2xl font-black text-gray-800">{{ \App\Models\Loan::where('status', 'return_pending')->count() }}</p>
            </div>
        </div>
        <a href="{{ route('petugas.loans.index') }}" class="text-sm text-orange-600 font-bold hover:underline">Lihat Semua &rarr;</a>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
    <img src="https://illustrations.popsy.co/amber/work-from-home.svg" alt="Petugas" class="w-64 mx-auto mb-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-2">Siap Melayani?</h2>
    <p class="text-gray-500 max-w-md mx-auto">Silakan periksa daftar pengajuan pengembalian buku dari siswa untuk divalidasi sebelum dikonfirmasi oleh admin.</p>
</div>
@endsection

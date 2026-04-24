@extends('layouts.admin')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Validasi Pengembalian</h1>
        <p class="text-gray-500">Daftar buku yang diajukan pengembaliannya oleh siswa.</p>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Siswa</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Buku</th>
                <th class="px-6 py-4 text-center font-bold text-gray-700 uppercase text-[10px] tracking-widest">Jumlah</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Diajukan pada</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Status</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($loans as $loan)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                    <p class="font-bold text-gray-800">{{ $loan->user->name ?? '-' }}</p>
                    <p class="text-[10px] text-gray-500">{{ $loan->user->kelas ?? '-' }}</p>
                </td>
                <td class="px-6 py-4 font-medium text-blue-600">{{ $loan->book->judul_buku ?? '-' }}</td>
                <td class="px-6 py-4 text-center font-medium">{{ $loan->jumlah }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    <span class="flex items-center gap-1">
                        <i class="far fa-clock text-gray-400"></i>
                        {{ $loan->return_request_at ? $loan->return_request_at->format('d M Y, H:i') : '-' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($loan->status == 'return_pending')
                        <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-[10px] font-extrabold uppercase">Menunggu Validasi</span>
                    @elseif($loan->status == 'return_validated')
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-[10px] font-extrabold uppercase">Sudah Divalidasi</span>
                    @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-[10px] font-extrabold uppercase">{{ $loan->status }}</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($loan->status == 'return_pending')
                        <form action="{{ route('petugas.loans.validate', $loan->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition" onclick="return confirm('Validasi pengembalian buku ini?')">
                                <i class="fas fa-check-double mr-1"></i> Validasi
                            </button>
                        </form>
                    @else
                        <span class="text-gray-400 text-xs font-bold italic">Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-10 text-center text-gray-400">Tidak ada pengajuan pengembalian yang perlu divalidasi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $loans->links() }}
</div>
@endsection

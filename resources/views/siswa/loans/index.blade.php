@extends('layouts.siswa')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Pinjaman Saya</h1>
        <p class="text-gray-500">Daftar buku yang Anda pinjam atau ajukan.</p>
    </div>
    <a href="{{ route('loans.create') }}" class="px-6 py-2 bg-emerald-600 text-white rounded-xl font-bold shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition">
        + Pinjam Buku
    </a>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Buku</th>
                <th class="px-6 py-4 text-center font-bold text-gray-700 uppercase text-[10px] tracking-widest">Jumlah</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Tgl Pinjam</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Batas Kembali</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Pengembalian</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Status</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Denda</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($loans as $loan)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-bold text-gray-800">{{ $loan->book->judul_buku ?? '-' }}</td>
                <td class="px-6 py-4 text-center font-medium">{{ $loan->jumlah }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    <span class="flex items-center gap-1">
                        <i class="far fa-calendar-alt text-gray-400"></i>
                        {{ $loan->tanggal_pinjam->format('d M Y') }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm {{ $loan->tanggal_kembali_target && $loan->tanggal_kembali_target->isPast() && !$loan->tanggal_kembali ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                    <span class="flex items-center gap-1">
                        <i class="far fa-clock {{ $loan->tanggal_kembali_target && $loan->tanggal_kembali_target->isPast() && !$loan->tanggal_kembali ? 'text-red-400' : 'text-gray-400' }}"></i>
                        {{ $loan->tanggal_kembali_target ? $loan->tanggal_kembali_target->format('d M Y') : '-' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    @if($loan->tanggal_kembali)
                        <span class="flex items-center gap-1 text-emerald-600 font-bold" title="Tanggal pengembalian asli">
                            <i class="fas fa-check-circle"></i>
                            {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') }}
                        </span>
                    @else
                        <span class="text-gray-400 italic">Belum dikembalikan</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($loan->status == 'pending')
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-[10px] font-extrabold uppercase">Menunggu</span>
                    @elseif($loan->status == 'approved')
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-[10px] font-extrabold uppercase">Dipinjam</span>
                    @elseif($loan->status == 'return_pending')
                        <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-[10px] font-extrabold uppercase">Menunggu Konfirmasi Admin</span>
                    @elseif($loan->status == 'returned')
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-extrabold uppercase">Sudah Dikembalikan</span>
                    @elseif($loan->status == 'rejected')
                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-[10px] font-extrabold uppercase">Ditolak</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($loan->denda > 0)
                        <div class="flex flex-col">
                            <span class="text-red-600 font-bold text-sm">Rp {{ number_format($loan->denda, 0, ',', '.') }}</span>
                            <span class="text-[9px] font-bold {{ $loan->denda_status == 'lunas' ? 'text-green-500' : 'text-red-400' }} uppercase">{{ $loan->denda_status }}</span>
                            @if($loan->denda_status == 'menunggu_pembayaran')
                                <a href="{{ route('siswa.payments.index') }}" class="text-[10px] text-blue-600 font-bold hover:underline">Bayar Sekarang</a>
                            @endif
                        </div>
                    @else
                        <span class="text-gray-400 text-xs font-bold">-</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($loan->status == 'approved')
                        <form action="{{ route('siswa.request-return', $loan->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition" onclick="return confirm('Apakah Anda yakin ingin mengajukan pengembalian buku ini?')">
                                Ajukan Pengembalian
                            </button>
                        </form>
                    @else
                        <span class="text-gray-400 text-xs">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-10 text-center text-gray-400">Anda belum memiliki data peminjaman.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $loans->links() }}
</div>
@endsection

@extends('layouts.siswa')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Pembayaran Denda</h1>
    <p class="text-gray-500">Bayar denda keterlambatan, kerusakan, atau kehilangan buku.</p>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- DAFTAR DENDA -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-bold text-gray-800">Denda Perlu Dibayar</h2>
            </div>
            
            @php
                $unpaidLoans = \App\Models\Loan::where('user_id', auth()->id())
                    ->where('denda', '>', 0)
                    ->where('denda_status', 'menunggu_pembayaran')
                    ->with('book')
                    ->get();
            @endphp

            <table class="w-full text-left">
                <thead class="bg-gray-50 text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b">
                    <tr>
                        <th class="px-6 py-4">Buku</th>
                        <th class="px-6 py-4 text-center">Denda</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($unpaidLoans as $loan)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-800 text-sm">{{ $loan->book->judul_buku ?? '-' }}</p>
                            <p class="text-[10px] text-gray-400 font-medium italic">{{ $loan->alasan_denda }}</p>
                        </td>
                        <td class="px-6 py-4 text-center font-extrabold text-red-600">Rp {{ number_format($loan->denda, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            <button onclick="openUploadModal({{ $loan->id }}, {{ $loan->denda }})" 
                                class="px-4 py-1.5 bg-blue-600 text-white rounded-lg font-bold text-[10px] hover:bg-blue-700 transition">
                                Bayar (Upload Bukti)
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-10 text-center text-gray-400">Tidak ada denda aktif.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- RIWAYAT PEMBAYARAN -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="text-lg font-bold text-gray-800">Riwayat Pembayaran</h2>
            </div>
            <div class="divide-y divide-gray-50 max-h-[500px] overflow-y-auto">
                @forelse($payments as $payment)
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-[10px] font-bold text-gray-400">#{{ $payment->id }} - {{ $payment->tanggal_pembayaran }}</span>
                        @if($payment->status == 'menunggu_verifikasi')
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-600 rounded text-[9px] font-extrabold uppercase">Pending</span>
                        @elseif($payment->status == 'terverifikasi')
                            <span class="px-2 py-0.5 bg-green-100 text-green-600 rounded text-[9px] font-extrabold uppercase">Lunas</span>
                        @else
                            <span class="px-2 py-0.5 bg-red-100 text-red-600 rounded text-[9px] font-extrabold uppercase">Ditolak</span>
                        @endif
                    </div>
                    <p class="text-sm font-bold text-gray-800">Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</p>
                    <p class="text-[10px] text-gray-500 truncate">{{ $payment->loan->book->judul_buku ?? 'Buku' }}</p>
                    @if($payment->catatan_petugas)
                        <p class="mt-1 p-2 bg-red-50 text-red-600 text-[9px] rounded font-medium italic border border-red-100">Alasan: {{ $payment->catatan_petugas }}</p>
                    @endif
                </div>
                @empty
                <div class="p-8 text-center text-gray-400 text-sm italic">Belum ada riwayat.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal Upload -->
<div id="uploadModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-sm w-full mx-4">
        <h3 class="text-xl font-bold text-gray-900 mb-2">Upload Bukti Bayar</h3>
        <p class="text-sm text-gray-500 mb-6">Silakan transfer sebesar <span id="displayAmount" class="font-extrabold text-red-600"></span> ke rekening perpustakaan.</p>
        
        <form id="uploadForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-6">
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Pilih Foto Bukti (JPG/PNG)</label>
                <input type="file" name="bukti_pembayaran" required accept="image/*"
                    class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeUploadModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg font-bold shadow-lg shadow-blue-100">Kirim Bukti</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openUploadModal(loanId, amount) {
        document.getElementById('displayAmount').textContent =
            'Rp ' + amount.toLocaleString('id-ID');

        // gunakan route Laravel
        let url = "{{ route('siswa.payments.store', ':id') }}";
        url = url.replace(':id', loanId);

        document.getElementById('uploadForm').action = url;

        document.getElementById('uploadModal').classList.remove('hidden');
    }

    function closeUploadModal() {
        document.getElementById('uploadModal').classList.add('hidden');
    }
</script>
@endsection

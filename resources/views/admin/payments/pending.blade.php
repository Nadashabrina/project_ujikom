@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Verifikasi Pembayaran Denda</h1>
    <p class="text-gray-500">Tinjau bukti pembayaran transfer dari siswa.</p>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-xs">Siswa</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-xs">Buku</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-xs text-center">Jumlah Denda</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-xs">Bukti</th>
                <th class="px-6 py-4 text-center font-bold text-gray-700 uppercase text-xs">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($payments as $payment)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                    <p class="font-bold text-gray-800">{{ $payment->loan->user->name ?? '-' }}</p>
                    <p class="text-xs text-gray-500">{{ $payment->loan->user->kelas ?? '-' }}</p>
                </td>
                <td class="px-6 py-4 font-medium text-gray-600 text-sm">{{ $payment->loan->book->judul_buku ?? '-' }}</td>
                <td class="px-6 py-4 text-center font-bold text-red-600">Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</td>
                <td class="px-6 py-4">
                    @if($payment->bukti_pembayaran)
                        <a href="{{ asset('storage/' . $payment->bukti_pembayaran) }}" target="_blank" class="text-blue-600 font-bold text-xs hover:underline flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2" stroke-linecap="round"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Lihat Bukti
                        </a>
                    @else
                        <span class="text-gray-400 italic text-xs">Tanpa bukti</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <form action="{{ route('admin.payments.verify', $payment->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded font-bold text-xs hover:bg-green-700 transition">Setujui</button>
                        </form>
                        <button onclick="openRejectModal({{ $payment->id }})" class="px-3 py-1 bg-red-600 text-white rounded font-bold text-xs hover:bg-red-700 transition">Tolak</button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-400 font-medium">Tidak ada pembayaran menunggu verifikasi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Reject -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-sm w-full mx-4">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Tolak Pembayaran</h3>
        <form id="rejectForm" method="POST">
            @csrf
            <input type="hidden" name="action" value="reject">
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Alasan Penolakan</label>
                <textarea name="catatan" rows="3" required placeholder="Contoh: Bukti tidak terbaca / palsu"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeRejectModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg font-bold">Kirim</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(id) {
        document.getElementById('rejectForm').action = `/admin/payments/${id}/verify`;
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
</script>
@endsection

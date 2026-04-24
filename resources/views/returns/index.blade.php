@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Proses Pengembalian</h1>
    <p class="text-gray-500">Input data pengembalian buku dan hitung denda otomatis.</p>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
    {{ session('error') }}
</div>
@endif

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-xs">Siswa</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-xs">Buku</th>
                <th class="px-6 py-4 text-center font-bold text-gray-700 uppercase text-xs">Jumlah</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-xs">Batas Kembali</th>
                <th class="px-6 py-4 text-center font-bold text-gray-700 uppercase text-xs">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($loans as $loan)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-bold text-gray-800">{{ $loan->user->name ?? '-' }}</td>
                <td class="px-6 py-4 font-medium text-blue-600">{{ $loan->book->judul_buku ?? '-' }}</td>
                <td class="px-6 py-4 text-center font-bold">{{ $loan->jumlah }}</td>
                <td class="px-6 py-4 text-sm text-gray-600 font-mono">{{ $loan->tanggal_kembali_target }}</td>
                <td class="px-6 py-4 text-center">
                    <button type="button"
                        onclick="openReturnModal({{ $loan->id }}, {{ $loan->jumlah }}, '{{ addslashes($loan->user->name ?? '-') }}', '{{ addslashes($loan->book->judul_buku ?? '-') }}')"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition">
                        Input Pengembalian
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-400 font-medium">Tidak ada peminjaman aktif yang perlu dikembalikan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Return -->
<div id="returnModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-lg w-full mx-4">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">Validasi Pengembalian</h3>
            <button type="button" onclick="closeReturnModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>

        <form id="returnForm" method="POST">
            @csrf
            <div class="mb-6 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <p class="text-xs text-gray-500 uppercase font-bold tracking-widest mb-1">Peminjam</p>
                <p id="modalUserName" class="font-bold text-gray-800"></p>
                <p class="text-xs text-gray-500 uppercase font-bold tracking-widest mt-3 mb-1">Buku</p>
                <p id="modalBookTitle" class="font-bold text-blue-600"></p>
                <p class="mt-2 text-sm text-gray-600">Total Pinjam: <span id="modalTotalAmount" class="font-bold text-gray-900"></span> buku</p>
            </div>

            <div class="space-y-4">
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1 text-center">Kondisi Baik</label>
                        <input type="number" name="jumlah_kembali_baik" id="inputBaik" value="0" min="0" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center font-bold focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1 text-center">Kondisi Rusak</label>
                        <input type="number" name="jumlah_kembali_rusak" id="inputRusak" value="0" min="0" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center font-bold focus:ring-2 focus:ring-yellow-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1 text-center">Hilang</label>
                        <input type="number" name="jumlah_kembali_hilang" id="inputHilang" value="0" min="0" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center font-bold focus:ring-2 focus:ring-red-500">
                    </div>
                </div>
                <p class="text-[10px] text-gray-400 font-medium italic text-center">* Total input harus sama dengan total pinjam.</p>
            </div>

            <div class="mt-8 flex gap-3">
                <button type="button" onclick="closeReturnModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold transition">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 transition">Proses Kembali</button>
            </div>
        </form>
    </div>
</div>

<script>
    const returnBaseUrl = "{{ route('returns.process', '__ID__') }}";

    function openReturnModal(id, jumlah, userName, bookTitle) {
        document.getElementById('modalUserName').textContent = userName || '-';
        document.getElementById('modalBookTitle').textContent = bookTitle || '-';
        document.getElementById('modalTotalAmount').textContent = jumlah;
        document.getElementById('inputBaik').value = jumlah;
        document.getElementById('inputRusak').value = 0;
        document.getElementById('inputHilang').value = 0;

        document.getElementById('returnForm').action = returnBaseUrl.replace('__ID__', id);
        document.getElementById('returnModal').classList.remove('hidden');
    }

    function closeReturnModal() {
        document.getElementById('returnModal').classList.add('hidden');
    }
</script>
@endsection

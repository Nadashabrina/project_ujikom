@extends('layouts.admin')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Pengajuan Pengembalian</h1>
        <p class="text-gray-500">Daftar pengajuan pengembalian buku dari siswa.</p>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded">
    {{ session('error') }}
</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Siswa</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Buku</th>
                <th class="px-6 py-4 text-center font-bold text-gray-700 uppercase text-[10px] tracking-widest">Jumlah</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Waktu Pengajuan</th>
                <th class="px-6 py-4 font-bold text-gray-700 uppercase text-[10px] tracking-widest">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($loans as $loan)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-bold text-gray-800">{{ $loan->user->name ?? '-' }}</td>
                <td class="px-6 py-4 font-medium text-blue-600">{{ $loan->book->judul_buku ?? '-' }}</td>
                <td class="px-6 py-4 text-center font-medium">{{ $loan->jumlah }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">{{ $loan->return_request_at ? $loan->return_request_at->format('d M Y') : '-' }}</td>
                <td class="px-6 py-4">
                    <button onclick="openReturnModal({{ $loan->id }}, '{{ $loan->book->judul_buku }}', {{ $loan->jumlah }}, '{{ route('admin.loans.return', $loan->id) }}')" class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-bold text-xs hover:bg-emerald-700 transition">
                        <i class="fas fa-check-circle mr-1"></i> Konfirmasi Selesai
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-400">Tidak ada pengajuan pengembalian yang perlu diproses.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $loans->links() }}
</div>

<!-- Modal Return (Kondisi Barang) -->
<div id="returnModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-gray-900 mb-2">Proses Pengembalian</h3>
        <p class="text-gray-500 mb-6">Input kondisi barang untuk <span id="returnBookTitle" class="font-bold text-gray-800"></span>. <br>
        <span class="text-xs font-bold text-blue-600">Total Pinjam: <span id="returnTotalPinjam"></span></span></p>
        
        <form id="returnForm" method="POST">
            @csrf
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div>
                    <label class="block text-[10px] font-bold text-gray-700 mb-1 uppercase">Kondisi Baik</label>
                    <input type="number" name="jumlah_baik" id="jumlah_baik" value="0" min="0" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-700 mb-1 uppercase">Rusak</label>
                    <input type="number" name="jumlah_rusak" id="jumlah_rusak" value="0" min="0" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-700 mb-1 uppercase">Hilang</label>
                    <input type="number" name="jumlah_hilang" id="jumlah_hilang" value="0" min="0" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                </div>
            </div>

            <div id="validationError" class="hidden mb-4 p-2 bg-red-100 text-red-700 text-[10px] font-bold rounded">
                Jumlah tidak sesuai dengan total pinjaman!
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeReturnModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold">Batal</button>
                <button type="submit" id="submitReturn" class="flex-1 px-4 py-2 bg-emerald-600 text-white rounded-lg font-bold shadow-lg shadow-emerald-200">Konfirmasi</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openReturnModal(id, title, total, actionUrl) {
        document.getElementById('returnBookTitle').textContent = title;
        document.getElementById('returnTotalPinjam').textContent = total;
        document.getElementById('jumlah_baik').value = total;
        document.getElementById('jumlah_rusak').value = 0;
        document.getElementById('jumlah_hilang').value = 0;
        document.getElementById('returnForm').action = actionUrl;
        document.getElementById('returnModal').classList.remove('hidden');
        validateReturnSum();
    }

    function closeReturnModal() {
        document.getElementById('returnModal').classList.add('hidden');
    }

    function validateReturnSum() {
        const total = parseInt(document.getElementById('returnTotalPinjam').textContent);
        const baik = parseInt(document.getElementById('jumlah_baik').value) || 0;
        const rusak = parseInt(document.getElementById('jumlah_rusak').value) || 0;
        const hilang = parseInt(document.getElementById('jumlah_hilang').value) || 0;
        
        const sum = baik + rusak + hilang;
        const errorDiv = document.getElementById('validationError');
        const submitBtn = document.getElementById('submitReturn');

        if (sum !== total) {
            errorDiv.classList.remove('hidden');
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            errorDiv.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }

    ['jumlah_baik', 'jumlah_rusak', 'jumlah_hilang'].forEach(id => {
        document.getElementById(id).addEventListener('input', validateReturnSum);
    });
</script>
@endsection

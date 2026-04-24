@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Manajemen Peminjaman</h1>
    <p class="text-gray-500">Kelola permintaan peminjaman buku dari siswa.</p>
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
                <th class="px-6 py-4 font-bold text-gray-700">Peminjam</th>
                <th class="px-6 py-4 font-bold text-gray-700">Buku</th>
                <th class="px-6 py-4 text-center font-bold text-gray-700">Jumlah</th>
                <th class="px-6 py-4 font-bold text-gray-700">Tgl Pinjam</th>
                <th class="px-6 py-4 font-bold text-gray-700">Deadline</th>
                <th class="px-6 py-4 font-bold text-gray-700">Tanggal Kembali</th>
                <th class="px-6 py-4 font-bold text-gray-700">Status</th>
                <th class="px-6 py-4 text-center font-bold text-gray-700">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($loans as $loan)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                    <p class="font-bold text-gray-800">{{ $loan->user->name ?? '-' }}</p>
                    <p class="text-xs text-gray-500">{{ $loan->user->kelas ?? '-' }}</p>
                </td>
                <td class="px-6 py-4 font-medium text-blue-600">{{ $loan->book->judul_buku ?? '-' }}</td>
                <td class="px-6 py-4 text-center">{{ $loan->jumlah }}</td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    {{ $loan->tanggal_pinjam ? $loan->tanggal_pinjam->format('d M Y') : '-' }}
                </td>
                <td class="px-6 py-4 text-sm {{ $loan->tanggal_kembali_target && $loan->tanggal_kembali_target->isPast() && !$loan->tanggal_kembali ? 'text-red-600' : 'text-gray-600' }}">
                    <div class="flex flex-col">
                        <span>{{ $loan->tanggal_kembali_target ? $loan->tanggal_kembali_target->format('d M Y') : '-' }}</span>
                        @if($loan->tanggal_kembali_target && $loan->tanggal_kembali_target->isPast() && !$loan->tanggal_kembali)
                            <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-[9px] font-bold uppercase w-fit mt-1">Terlambat</span>
                        @endif
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    @if($loan->tanggal_kembali)
                        <span class="flex items-center gap-1 text-emerald-600 font-bold" title="Tanggal pengembalian asli">
                            <i class="fas fa-calendar-check"></i>
                            {{ $loan->tanggal_kembali->format('d M Y') }}
                        </span>
                    @else
                        <span class="text-gray-400 italic">Belum dikembalikan</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($loan->status == 'pending')
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-[10px] font-extrabold uppercase">Pending</span>
                    @elseif($loan->status == 'approved')
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-[10px] font-extrabold uppercase">Dipinjam</span>
                    @elseif($loan->status == 'return_pending')
                        <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-[10px] font-extrabold uppercase">Menunggu Konfirmasi</span>
                    @elseif($loan->status == 'returned')
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-extrabold uppercase">Selesai</span>
                    @elseif($loan->status == 'rejected')
                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-[10px] font-extrabold uppercase">Rejected</span>
                    @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-[10px] font-extrabold uppercase">{{ $loan->status }}</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    @if($loan->status == 'pending')
                    <div class="flex justify-center gap-2">
                        <button onclick="openApproveModal({{ $loan->id }}, '{{ $loan->user->name }}')" class="px-3 py-1 bg-green-600 text-white rounded font-bold text-xs hover:bg-green-700 transition">
                            Setujui
                        </button>
                        <form action="{{ route('admin.loans.reject', $loan->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded font-bold text-xs hover:bg-red-700 transition">
                                Tolak
                            </button>
                        </form>
                    </div>
                    @elseif($loan->status == 'approved')
                        <button onclick="openReturnModal({{ $loan->id }}, '{{ $loan->book->judul_buku }}', {{ $loan->jumlah }}, '{{ route('loans.direct-return', $loan->id) }}')" class="px-3 py-1 bg-blue-600 text-white rounded font-bold text-xs hover:bg-blue-700 transition">
                            Pengembalian Langsung
                        </button>
                    @elseif($loan->status == 'return_pending')
                        <button onclick="openReturnModal({{ $loan->id }}, '{{ $loan->book->judul_buku }}', {{ $loan->jumlah }}, '{{ route('admin.loans.return', $loan->id) }}')" class="px-3 py-1 bg-emerald-600 text-white rounded font-bold text-xs hover:bg-emerald-700 transition">
                            Konfirmasi Kembali
                        </button>
                    @else
                        <span class="text-gray-400 text-xs font-bold italic">Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-10 text-center text-gray-400">Tidak ada data peminjaman.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $loans->links() }}
</div>

<!-- Modal Approve -->
<div id="approveModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-sm w-full mx-4">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Setujui Peminjaman</h3>
        <p class="text-gray-500 mb-6">Tentukan durasi peminjaman untuk <span id="approveName" class="font-bold text-gray-800"></span>.</p>
        
        <form id="approveForm" method="POST">
            @csrf
            <div class="mb-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">Durasi Pinjam (Hari)</label>
                <input type="number" name="durasi_hari" value="7" min="1" max="30" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <p class="text-[10px] text-gray-400 mt-1">* Default 7 hari.</p>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeApproveModal()" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg font-bold shadow-lg shadow-blue-200">Setujui</button>
            </div>
        </form>
    </div>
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
    function openApproveModal(id, name) {
        document.getElementById('approveName').textContent = name;
        document.getElementById('approveForm').action = "{{ route('admin.loans.approve', ':id') }}".replace(':id', id);
        document.getElementById('approveModal').classList.remove('hidden');
    }
    function closeApproveModal() {
        document.getElementById('approveModal').classList.add('hidden');
    }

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

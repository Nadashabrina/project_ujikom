<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\DendaPayment;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Siswa: Daftar denda saya
    public function index()
    {
        $payments = DendaPayment::whereHas('loan', function ($q) {
            $q->where('user_id', auth()->id());
        })->latest()->paginate(10);

        return view('siswa.payments.index', compact('payments'));
    }

    // Siswa: Upload bukti pembayaran
    public function store(Request $request, Loan $loan)
    {
        // 🔒 pastikan loan milik user
        if ($loan->user_id !== auth()->id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        // 🔒 pastikan ada denda
        if ($loan->denda <= 0) {
            return back()->with('error', 'Tidak ada denda.');
        }

        // validasi
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            // upload file
            if (!$request->hasFile('bukti_pembayaran')) {
                return back()->with('error', 'File tidak ditemukan.');
            }

            $file = $request->file('bukti_pembayaran');

            $filename = $file->hashName();
            $path = 'bukti_pembayaran/' . $filename;
            \Illuminate\Support\Facades\Storage::disk('public')->put($path, file_get_contents($file->getPathname()));

            // simpan pembayaran
            DendaPayment::create([
                'loan_id' => $loan->id,
                'jumlah_denda' => $loan->denda,
                'jumlah_bayar' => $loan->denda,
                'sisa_denda' => 0,
                'metode_pembayaran' => 'transfer',
                'bukti_pembayaran' => $path,
                'status' => 'menunggu_verifikasi',
                'tanggal_pembayaran' => now(),
            ]);

            // update status loan
            $loan->update([
                'denda_status' => 'menunggu_verifikasi'
            ]);

            ActivityHelper::log(
                'PAYMENT_UPLOAD',
                "Siswa upload bukti pembayaran denda untuk loan #{$loan->id}"
            );

            return back()->with('success', 'Bukti pembayaran berhasil dikirim!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal upload: ' . $e->getMessage());
        }
    }

    // Admin: Daftar pembayaran yang perlu diverifikasi
    public function pendingList()
    {
        $payments = DendaPayment::where('status', 'menunggu_verifikasi')
            ->with(['loan.user', 'loan.book'])
            ->latest()
            ->paginate(10);
        return view('admin.payments.pending', compact('payments'));
    }

    // Admin: Verifikasi pembayaran (Approve/Reject)
    public function verify(Request $request, $id)
    {
        $payment = DendaPayment::findOrFail($id);
        $action = $request->action; // approve / reject

        if ($action === 'approve') {
            $payment->update([
                'status' => 'terverifikasi',
                'tanggal_verifikasi' => now(),
                'petugas_verifikasi_id' => auth()->id()
            ]);

            $payment->loan->update([
                'denda' => 0,
                'denda_status' => 'lunas'
            ]);

            ActivityHelper::log('PAYMENT_VERIFY', "Admin menyetujui pembayaran denda #{$payment->id}");
        } else {
            $payment->update([
                'status' => 'ditolak',
                'catatan_petugas' => $request->catatan
            ]);

            $payment->loan->update(['denda_status' => 'menunggu_pembayaran']);

            ActivityHelper::log('PAYMENT_REJECT', "Admin menolak pembayaran denda #{$payment->id}");
        }

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    // Admin: Bayar Tunai (Offline)
    public function payCash($loanId)
    {
        $loan = Loan::findOrFail($loanId);

        DendaPayment::create([
            'loan_id' => $loan->id,
            'jumlah_denda' => $loan->denda,
            'jumlah_bayar' => $loan->denda,
            'sisa_denda' => 0,
            'metode_pembayaran' => 'tunai',
            'status' => 'terverifikasi',
            'tanggal_pembayaran' => now(),
            'tanggal_verifikasi' => now(),
            'petugas_verifikasi_id' => auth()->id()
        ]);

        $loan->update([
            'denda' => 0,
            'denda_status' => 'lunas'
        ]);

        ActivityHelper::log('PAYMENT_CASH', "Admin memproses pembayaran tunai untuk pinjaman #{$loan->id}");

        return back()->with('success', 'Denda berhasil dibayar tunai.');
    }

    public function payCashUser($loanId)
{
    $loan = Loan::findOrFail($loanId);

    if ($loan->denda <= 0) {
        return back()->with('error', 'Tidak ada denda.');
    }

    DendaPayment::create([
        'loan_id' => $loan->id,
        'jumlah_denda' => $loan->denda,
        'jumlah_bayar' => $loan->denda,
        'sisa_denda' => 0,
        'metode_pembayaran' => 'tunai',
        'status' => 'terverifikasi',
        'tanggal_pembayaran' => now(),
        'tanggal_verifikasi' => now(),
        'petugas_verifikasi_id' => auth()->id()
    ]);

    $loan->update([
        'denda' => 0,
        'denda_status' => 'lunas'
    ]);

    return back()->with('success', 'Denda berhasil dibayar tunai.');
}
}

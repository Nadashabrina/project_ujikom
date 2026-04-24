<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Helpers\DendaHelper;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReturnController extends Controller
{
    public function index()
    {
        $loans = Loan::where('status', 'approved')
            ->with(['user', 'book'])
            ->latest()
            ->paginate(10);
        return view('returns.index', compact('loans'));
    }

    public function process(Request $request, Loan $loan)
    {
        $request->validate([
            'jumlah_kembali_baik'   => 'required|integer|min:0',
            'jumlah_kembali_rusak'  => 'required|integer|min:0',
            'jumlah_kembali_hilang' => 'required|integer|min:0',
        ]);

        $baik   = (int) $request->jumlah_kembali_baik;
        $rusak  = (int) $request->jumlah_kembali_rusak;
        $hilang = (int) $request->jumlah_kembali_hilang;

        $totalKembali = $baik + $rusak + $hilang;

        if ($totalKembali != $loan->jumlah) {
            return back()->with('error', "Total buku ({$totalKembali}) tidak sesuai dengan jumlah pinjam ({$loan->jumlah}).");
        }

        $book        = $loan->book;
        $hargaBuku   = $book->harga_buku;
        $tanggalKembali = now();
        $totalDenda  = 0;
        $keteranganDenda = [];

        // 1. Denda Rusak (50%)
        if ($rusak > 0) {
            $dendaRusak = $rusak * $hargaBuku * 0.5;
            $totalDenda += $dendaRusak;
            $keteranganDenda[] = "Rusak: Rp " . number_format($dendaRusak, 0, ',', '.');
        }

        // 2. Denda Hilang (100%)
        if ($hilang > 0) {
            $dendaHilang = $hilang * $hargaBuku;
            $totalDenda += $dendaHilang;
            $keteranganDenda[] = "Hilang: Rp " . number_format($dendaHilang, 0, ',', '.');
        }

        // 3. Denda Terlambat (hanya untuk buku kondisi baik)
        if ($baik > 0) {
            $calc = DendaHelper::hitungDenda('baik', $hargaBuku, $loan->tanggal_kembali_target, $tanggalKembali);
            if ($calc['total'] > 0) {
                $totalDenda += $calc['total'];
                $keteranganDenda[] = "Terlambat: " . $calc['keterangan'];
            }
        }

        $loan->update([
            'status'               => 'returned',
            'tanggal_kembali'      => $tanggalKembali,
            'jumlah_kembali_baik'  => $baik,
            'jumlah_kembali_rusak' => $rusak,
            'jumlah_kembali_hilang'=> $hilang,
            'denda'                => $totalDenda,
            'denda_status'         => $totalDenda > 0 ? 'menunggu_pembayaran' : 'tidak_ada_denda',
            'alasan_denda'         => implode("; ", $keteranganDenda) ?: 'Tidak ada denda',
        ]);

        // Stok bertambah hanya untuk buku kondisi baik
        if ($baik > 0) {
            $book->increment('stok', $baik);
        }

        ActivityHelper::log('RETURN_BOOK', "Admin memproses pengembalian buku #{$loan->id}. Denda: Rp " . number_format($totalDenda, 0, ',', '.'));

        return redirect()->route('returns.index')->with('success', 'Pengembalian berhasil diproses.');
    }
}

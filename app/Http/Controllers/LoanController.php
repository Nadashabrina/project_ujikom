<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['book', 'user']);

        if (auth()->user()->role === 'admin') {
            $loans = $query->latest()->paginate(10);
            return view('admin.loans.index', compact('loans'));
        }

        if (auth()->user()->role === 'petugas') {
            $loans = $query->whereIn('status', ['return_pending', 'return_validated'])
                           ->latest('return_request_at')
                           ->paginate(10);
            return view('petugas.loans.index', compact('loans'));
        }

        $loans = $query->where('user_id', auth()->id())->latest()->paginate(10);
        return view('siswa.loans.index', compact('loans'));
    }

    public function create()
    {
        $books = Book::where('stok', '>', 0)->get();
        return view('loans.create', compact('books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date'
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($request->jumlah > $book->stok) {
            return back()->with('error', 'Stok tidak cukup');
        }

        Loan::create([
            'nama_peminjam' => auth()->user()->name,
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'pending'
        ]);

        ActivityHelper::log('CREATE_LOAN', "Mengajukan peminjaman buku: {$book->judul_buku}");

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil diajukan, menunggu persetujuan Admin.');
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'durasi_hari' => 'required|integer|min:1|max:30'
        ]);

        $loan = Loan::findOrFail($id);
        $book = $loan->book;

        if ($loan->status !== 'pending') {
            return back()->with('error', 'Peminjaman sudah diproses.');
        }

        if ($loan->jumlah > $book->stok) {
            return back()->with('error', 'Stok tidak cukup');
        }

        $tanggal_pinjam = Carbon::parse($loan->tanggal_pinjam);
        $tanggal_kembali_target = $tanggal_pinjam->copy()->addDays((int) $request->durasi_hari);

        $loan->update([
            'status' => 'approved',
            'tanggal_kembali_target' => $tanggal_kembali_target
        ]);

        $book->decrement('stok', $loan->jumlah);

        ActivityHelper::log('APPROVE_LOAN', "Admin menyetujui peminjaman buku #{$loan->id}");

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject($id)
    {
        $loan = Loan::findOrFail($id);
        
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Peminjaman sudah diproses.');
        }

        $loan->update(['status' => 'rejected']);

        ActivityHelper::log('REJECT_LOAN', "Admin menolak peminjaman buku #{$loan->id}");

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function userLoans()
{
    $loans = \App\Models\Loan::where('user_id', auth()->id())->get();
    return view('user.loans', compact('loans'));
}

public function requestReturn(Loan $loan)
{

    if ($loan->status !== 'approved') {
        return back()->with('error', 'Hanya peminjaman yang disetujui yang dapat diajukan pengembaliannya.');
    }

    $loan->update([
        'status' => 'return_pending',
        'return_request_at' => now()
    ]);

    ActivityHelper::log('REQUEST_RETURN', "Siswa mengajukan pengembalian buku: {$loan->book->judul_buku}");

    return back()->with('success', 'Pengajuan pengembalian berhasil dikirim, menunggu konfirmasi petugas');
}

public function returnBook(Request $request, $id)
{
    $loan = Loan::findOrFail($id);

    if ($loan->status !== 'return_pending') {
        return back()->with('error', 'Peminjaman tidak dalam status pengajuan pengembalian.');
    }

    $request->validate([
        'jumlah_baik' => 'required|integer|min:0',
        'jumlah_rusak' => 'required|integer|min:0',
        'jumlah_hilang' => 'required|integer|min:0',
    ]);

    if (($request->jumlah_baik + $request->jumlah_rusak + $request->jumlah_hilang) != $loan->jumlah) {
        return back()->with('error', "Jumlah ({$request->jumlah_baik} baik, {$request->jumlah_rusak} rusak, {$request->jumlah_hilang} hilang) tidak sesuai dengan total pinjaman ({$loan->jumlah}).");
    }

    // Hitung Denda
    $denda_rusak = $request->jumlah_rusak * 50000;
    $denda_hilang = $request->jumlah_hilang * 100000;
    $total_denda = $denda_rusak + $denda_hilang;

    $loan->update([
        'jumlah_baik' => $request->jumlah_baik,
        'jumlah_rusak' => $request->jumlah_rusak,
        'jumlah_hilang' => $request->jumlah_hilang,
        'denda' => $total_denda,
        'denda_status' => $total_denda > 0 ? 'belum_lunas' : 'lunas',
        'tanggal_kembali' => now(),
        'status' => 'returned'
    ]);

    // tambah stok buku (hanya yang baik)
    $loan->book->increment('stok', $request->jumlah_baik);

    ActivityHelper::log('APPROVE_RETURN', "Admin mengkonfirmasi pengembalian buku: {$loan->book->judul_buku}");

    return redirect()->back()->with('success', 'Buku berhasil dikembalikan' . ($total_denda > 0 ? " dengan denda Rp " . number_format($total_denda, 0, ',', '.') : ''));
}

public function directReturn(Request $request, Loan $loan)
{
    if ($loan->status !== 'approved') {
        return back()->with('error', 'Hanya peminjaman aktif yang dapat dikembalikan langsung.');
    }

    $request->validate([
        'jumlah_baik' => 'required|integer|min:0',
        'jumlah_rusak' => 'required|integer|min:0',
        'jumlah_hilang' => 'required|integer|min:0',
    ]);

    if (($request->jumlah_baik + $request->jumlah_rusak + $request->jumlah_hilang) != $loan->jumlah) {
        return back()->with('error', "Jumlah tidak sesuai dengan total pinjaman ({$loan->jumlah}).");
    }

    // Hitung Denda
    $denda_rusak = $request->jumlah_rusak * 50000;
    $denda_hilang = $request->jumlah_hilang * 100000;
    $total_denda = $denda_rusak + $denda_hilang;

    $loan->update([
        'jumlah_baik' => $request->jumlah_baik,
        'jumlah_rusak' => $request->jumlah_rusak,
        'jumlah_hilang' => $request->jumlah_hilang,
        'denda' => $total_denda,
        'denda_status' => $total_denda > 0 ? 'belum_lunas' : 'lunas',
        'tanggal_kembali' => now(),
        'status' => 'returned'
    ]);

    // tambah stok buku (hanya yang baik)
    $loan->book->increment('stok', $request->jumlah_baik);

    ActivityHelper::log('DIRECT_RETURN', "Admin melakukan pengembalian langsung buku: {$loan->book->judul_buku}");

    return redirect()->back()->with('success', 'Pengembalian langsung berhasil' . ($total_denda > 0 ? " dengan denda Rp " . number_format($total_denda, 0, ',', '.') : ''));
}

public function returnRequests()
{
    $loans = Loan::with(['user', 'book'])
        ->where('status', 'return_pending')
        ->latest('return_request_at')
        ->paginate(10);
    return view('admin.loans.return_requests', compact('loans'));
}

}

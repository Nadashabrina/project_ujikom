<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        // 🔍 Search (judul / penulis / kode)
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul_buku', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_buku', 'like', '%' . $request->search . '%');
            });
        }

        // 🏷️ Filter kategori
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $categories = Category::all();

        if (auth()->user()->role === 'siswa') {
            $books = $query->latest()->paginate(12);
            return view('siswa.books.index', compact('books', 'categories'));
        }

        $books = $query->latest()->get();
        return view('books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

   public function store(Request $request)
{
    $request->validate([
        'judul_buku' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'stok' => 'required|integer',
        'category_id' => 'required'
    ]);

    // Ambil kategori
    $category = \App\Models\Category::findOrFail($request->category_id);

    // Mapping prefix
   $prefixMap = [
    'fiksi' => 'FK',
    'non fiksi' => 'NF',
    'teknologi' => 'TK',
    'sains' => 'SN',
    'sejarah' => 'SJ',
    'agama' => 'AG',
];

$prefix = $prefixMap[strtolower($category->nama_kategori)] ?? 'BK';

    // Hitung jumlah buku di kategori tersebut
    $count = \App\Models\Book::where('category_id', $category->id)->count() + 1;

    // Format angka (001, 002, dst)
    $kode_buku = $prefix . str_pad($count, 3, '0', STR_PAD_LEFT);

    // Simpan
    Book::create([
        'kode_buku' => $kode_buku,
        'judul_buku' => $request->judul_buku,
        'penulis' => $request->penulis,
        'penerbit' => $request->penerbit,
        'tahun_terbit' => $request->tahun_terbit,
        'stok' => $request->stok,
        'category_id' => $request->category_id,
    ]);

    return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan');
}

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $judul = $book->judul_buku;
        $book->delete();
        
        ActivityHelper::log(auth()->user(), 'DELETE_BOOK', "Hapus buku: {$judul}");

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
    }

    public function edit($id)
{
    $book = \App\Models\Book::findOrFail($id);
    $categories = \App\Models\Category::all();

    return view('books.edit', compact('book', 'categories'));
}public function update(Request $request, $id)
{
    $request->validate([
        'judul_buku' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'stok' => 'required|integer',
        'category_id' => 'required'
    ]);

    $book = \App\Models\Book::findOrFail($id);

    $book->update([
        'judul_buku' => $request->judul_buku,
        'penulis' => $request->penulis,
        'penerbit' => $request->penerbit,
        'tahun_terbit' => $request->tahun_terbit,
        'stok' => $request->stok,
        'category_id' => $request->category_id,
    ]);

    return redirect()->route('books.index')
        ->with('success', 'Buku berhasil diupdate');
}


}

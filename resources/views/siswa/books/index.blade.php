@extends('layouts.siswa')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Daftar Koleksi Buku</h1>
    <p class="text-gray-500">Cari dan temukan buku favoritmu untuk dipinjam.</p>
</div>

<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
    <form method="GET" action="{{ route('siswa.books.index') }}" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-[250px]">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari judul, penulis..."
                class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
        </div>

        <select name="category_id" class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="px-8 py-2 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 transition">
            Cari
        </button>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($books as $book)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col">
        <div class="p-6 flex-1">
            <div class="flex justify-between items-start mb-4">
                <span class="px-2 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold uppercase rounded">{{ $book->category->nama_kategori ?? 'Umum' }}</span>
                <span class="text-[10px] font-mono text-gray-400">{{ $book->kode_buku }}</span>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1 leading-tight">{{ $book->judul_buku }}</h3>
            <p class="text-sm text-gray-500 mb-4">Penulis: <span class="font-medium text-gray-700">{{ $book->penulis }}</span></p>
            
            <div class="grid grid-cols-2 gap-2 text-[11px]">
                <div class="bg-gray-50 p-2 rounded-lg">
                    <p class="text-gray-400 uppercase font-bold tracking-tighter">Penerbit</p>
                    <p class="text-gray-700 font-bold truncate">{{ $book->penerbit }}</p>
                </div>
                <div class="bg-gray-50 p-2 rounded-lg">
                    <p class="text-gray-400 uppercase font-bold tracking-tighter">Tahun</p>
                    <p class="text-gray-700 font-bold">{{ $book->tahun_terbit }}</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
            <div class="flex flex-col">
                <span class="text-[10px] font-bold text-gray-400 uppercase">Tersedia</span>
                <span class="text-lg font-extrabold {{ $book->stok > 0 ? 'text-emerald-600' : 'text-red-500' }}">{{ $book->stok }}</span>
            </div>
            @if($book->stok > 0)
                <a href="{{ route('loans.create', ['book_id' => $book->id]) }}" class="px-4 py-2 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition">
                    Pinjam Buku
                </a>
            @else
                <button disabled class="px-4 py-2 bg-gray-300 text-white text-xs font-bold rounded-lg cursor-not-allowed">
                    Habis
                </button>
            @endif
        </div>
    </div>
    @empty
    <div class="col-span-full py-20 text-center">
        <p class="text-gray-400 font-medium">Buku tidak ditemukan.</p>
    </div>
    @endforelse
</div>

<div class="mt-8">
    {{ $books->links() }}
</div>
@endsection

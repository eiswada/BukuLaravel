<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // MODUL (Pagination): Mengganti Book::all() menjadi paginate()
    public function index()
    {
        $batas = 10; // Menampilkan data per halaman
        $books = Book::orderBy('id', 'desc')->paginate($batas);
        
        return view('book.index', compact('books'));
    }

    public function create()
    {
        return view('book.create');
    }

    // MODUL & TUGAS 1: Menambahkan Validasi Input + Flash Message (Store)
    public function store(Request $request)
    {
        // 1. Validasi Input 
        $request->validate([
            'judul'      => 'required|string',
            'penulis'    => 'required|string',
            'harga'      => 'required|numeric',
            'tgl_terbit' => 'required|date'
        ]);

        $book = new Book();
        $book->judul = $request->judul;
        $book->penulis = $request->penulis;
        $book->harga = $request->harga;
        $book->tgl_terbit = $request->tgl_terbit;
        $book->save();

        // 2. Flash Message 
        return redirect()->route('book.index')->with('pesan', 'Data buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $book = Book::find($id);
        return view('book.edit', compact('book'));
    }

    // MODUL & TUGAS 1: Menambahkan Validasi Input + Flash Message (Update)
    public function update(Request $request, $id)
    {
        // Validasi Input saat Edit
        $request->validate([
            'judul'      => 'required|string',
            'penulis'    => 'required|string',
            'harga'      => 'required|numeric',
            'tgl_terbit' => 'required|date'
        ]);

        $book = Book::find($id);
        $book->judul = $request->judul;
        $book->penulis = $request->penulis;
        $book->harga = $request->harga;
        $book->tgl_terbit = $request->tgl_terbit;
        $book->save();

        // Flash Message saat Berhasil Update (Tugas Praktikum 1)
        return redirect()->route('book.index')->with('pesan', 'Data buku berhasil diubah!');
    }

    // TUGAS 1: Menambahkan Flash Message saat Hapus Data (Destroy)
    public function destroy($id)
    {
        $book = Book::find($id);
        $book->delete();

        // Flash Message saat Berhasil Hapus (Tugas Praktikum 1)
        return redirect()->route('book.index')->with('pesan', 'Data buku berhasil dihapus!');
    }

    // TUGAS 3: Function Search (Pencarian Data Buku)
    public function search(Request $request)
    {
        $batas = 5;
        $cari  = $request->kata;

        // Mencari buku berdasarkan judul atau penulis yang mirip kata kunci
        $books = Book::where('judul', 'like', "%" . $cari . "%")
                     ->orWhere('penulis', 'like', "%" . $cari . "%")
                     ->paginate($batas);

        $jumlah_buku = $books->total();
        $no          = $batas * ($books->currentPage() - 1);

        return view('book.search', compact('books', 'no', 'cari', 'jumlah_buku'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->input('search');
        $penerbit = $request->input('penerbit');

        $books = Book::when($search, function ($query, $search) {
                $query->where('kode_buku', 'like', "%{$search}%")
                      ->orWhere('judul', 'like', "%{$search}%")
                      ->orWhere('pengarang', 'like', "%{$search}%");
            })
            ->when($penerbit, function ($query, $penerbit) {
                $query->where('penerbit', $penerbit);
            })
            ->latest()
            ->paginate(10);

        // Daftar penerbit unik untuk dropdown filter
        $penerbits = Book::select('penerbit')->distinct()->pluck('penerbit');

        return view('admin.books.index', compact('books', 'penerbits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_buku'    => 'required|unique:books,kode_buku',
            'judul'        => 'required|string|max:255',
            'pengarang'    => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric|min:0',
        ]);

        Book::create($request->all());

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan ke database!');
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'kode_buku'    => 'required|unique:books,kode_buku,' . $book->id,
            'judul'        => 'required|string|max:255',
            'pengarang'    => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric|min:0',
        ]);

        $book->update($request->all());

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }
}
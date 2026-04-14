<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
public function index(Request $request)
{
    $search = $request->query('search');

    // TABEL DATA BUKU (PINJAM)
    $books = Book::when($search, function ($query, $search) {
        $query->where('judul', 'like', "%{$search}%")
              ->orWhere('penulis', 'like', "%{$search}%");
    })->get();

    // TABEL KATALOG (EDIT & HAPUS)
    $katalog = Book::all();

    return view('books.index', compact('books', 'katalog'));
}

    public function create()
    {
        return view('books.create');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, $id)
{
    $book = \App\Models\Book::findOrFail($id);

    $fileName = $book->cover;

    if ($request->hasFile('cover')) {
        $fileName = $request->file('cover')->store('covers', 'public');
    }

    $book->update([
        'judul' => $request->judul,
        'penulis' => $request->penulis,
        'penerbit' => $request->penerbit,
        'kategori' => $request->kategori,
        'halaman' => $request->halaman,
        'deskripsi' => $request->deskripsi,
        'stok' => $request->stok,
        'cover' => $fileName,
    ]);

    return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diupdate');
}

    public function store(Request $request)
{
    $fileName = null;

    if ($request->hasFile('cover')) {
        $fileName = $request->file('cover')->store('covers', 'public');
    }

    \App\Models\Book::create([
        'judul' => $request->judul,
        'penulis' => $request->penulis,
        'penerbit' => $request->penerbit,
        'kategori' => $request->kategori,
        'cover' => $fileName,
        'halaman' => $request->halaman,
        'deskripsi' => $request->deskripsi,
        'stok' => $request->stok,
    ]);

    return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan');
}

    public function katalog(Request $request)
{
    $search = $request->query('search');

    $books = Book::when($search, function ($query, $search) {
        $query->where('judul', 'like', "%{$search}%")
              ->orWhere('penulis', 'like', "%{$search}%");
    })->paginate(10);

    return view('books.katalog', compact('books'));
}

public function show($id)
{
    $book = \App\Models\Book::findOrFail($id);

    return view('books.show', compact('book'));
}

}
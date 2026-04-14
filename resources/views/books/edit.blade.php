@extends('layouts.app')

@section('content')
<h2>Edit Buku</h2>

<form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- JUDUL -->
    <label>Judul Buku</label><br>
    <input type="text" name="judul" value="{{ $book->judul }}" required><br><br>

    <!-- PENULIS -->
    <label>Penulis</label><br>
    <input type="text" name="penulis" value="{{ $book->penulis }}"><br><br>

    <!-- PENERBIT -->
    <label>Penerbit</label><br>
    <input type="text" name="penerbit" value="{{ $book->penerbit }}"><br><br>

    <!-- KATEGORI -->
    <label>Kategori</label><br>
    <input type="text" name="kategori" value="{{ $book->kategori }}"><br><br>

    <!-- HALAMAN -->
    <label>Jumlah Halaman</label><br>
    <input type="number" name="halaman" value="{{ $book->halaman }}"><br><br>

    <!-- DESKRIPSI -->
    <label>Deskripsi</label><br>
    <textarea name="deskripsi">{{ $book->deskripsi }}</textarea><br><br>

    <!-- COVER -->
    <label>Cover</label><br>
    @if($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" width="80"><br>
    @endif
    <input type="file" name="cover"><br><br>

    <!-- STOK -->
    <label>Stok</label><br>
    <input type="number" name="stok" value="{{ $book->stok }}" required><br><br>

    <button type="submit">Update</button>
</form>
@endsection
@extends('layouts.app')

@section('content')
<form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Judul</label>
    <input type="text" name="judul" required>

    <label>Penulis</label>
    <input type="text" name="penulis" required>

    <label>Penerbit</label>
    <input type="text" name="penerbit" required>

    <label>Kategori</label>
    <input type="text" name="kategori" required>

    <label>Cover</label>
    <input type="file" name="cover">

    <label>Halaman</label>
    <input type="number" name="halaman" required>

    <label>Deskripsi</label>
    <textarea name="deskripsi" required></textarea>

    <label>Stok</label>
    <input type="number" name="stok" required>

    <button type="submit" class="btn">Simpan</button>
</form>
@endsection
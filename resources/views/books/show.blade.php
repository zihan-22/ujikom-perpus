@extends('layouts.app')

@section('content')
<div class="container">
    <h3>📖 Detail Buku</h3>

    <div style="display:flex; gap:20px;">
        
        <!-- COVER -->
        <div>
            <img src="{{ asset('storage/' . $book->cover) }}" width="200">
        </div>

        <!-- DETAIL -->
        <div>
            <p><b>Judul:</b> {{ $book->judul }}</p>
            <p><b>Penulis:</b> {{ $book->penulis }}</p>
            <p><b>Penerbit:</b> {{ $book->penerbit }}</p>
            <p><b>Halaman:</b> {{ $book->halaman }}</p>
            <p><b>Stok:</b> {{ $book->stok }}</p>
            <p><b>Deskripsi:</b></p>
            <p>{{ $book->deskripsi }}</p>
        </div>

    </div>

    <br>
    <a href="{{ route('admin.books.index') }}" class="btn btn-primary">Kembali</a>
</div>
@endsection
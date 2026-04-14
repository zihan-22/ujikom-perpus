@extends('layouts.siswa')

@section('content')
<div class="card">
    <h3>📝 Form Peminjaman</h3>

    <p><b>Judul Buku:</b> {{ $book->judul }}</p>

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf
        <input type="hidden" name="book_id" value="{{ $book->id }}">

        <label>Tanggal Pinjam</label><br>
        <input type="date" name="tanggal_pinjam" required><br><br>

        <button class="btn">Pinjam Buku</button>
    </form>
</div>
@endsection
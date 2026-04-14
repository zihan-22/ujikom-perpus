@extends('layouts.siswa')

@section('content')
<div class="dashboard">

    <h2>Selamat Datang, {{ auth()->user()->name }} 👋</h2>

    <!-- CARDS -->
    <div class="dashboard-cards">
        <div class="dashboard-card card-books">
            <h3>{{ $totalBuku }}</h3>
            <p>Total Buku</p>
        </div>
        <div class="dashboard-card card-loans">
            <h3>{{ $totalPinjam }}</h3>
            <p>Total Peminjaman Anda</p>
        </div>
    </div>

    <!-- BUKU TERBARU -->
    <h3>Riwayat Peminjaman</h3>
    <table class="dashboard-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Halaman</th>
                <th>Deskripsi</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bukuTerbaru as $index => $book)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $book->judul }}</td>
                <td>{{ $book->penulis }}</td>
                <td>{{ $book->penerbit }}</td>
                <td>{{ $book->halaman }}</td>
                <td>{{ $book->deskripsi }}</td>
                <td>{{ $book->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
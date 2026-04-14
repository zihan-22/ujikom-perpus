@extends('layouts.app')

@section('content')
<h2>Dashboard Admin</h2>

<!-- STATISTIK KOTAK -->
<div class="dashboard-cards">
    <div class="dashboard-card card-books">
        <h3>{{ $booksCount }}</h3>
        <p>Total Buku</p>
    </div>
    <div class="dashboard-card card-loans">
        <h3>{{ $loansCount }}</h3>
        <p>Total Peminjaman</p>
    </div>
    <div class="dashboard-card card-members">
        <h3>{{ $membersCount }}</h3>
        <p>Total Anggota</p>
    </div>
</div>

<!-- BUKU TERBARU -->
<h3>5 Buku Terbaru</h3>
<table class="dashboard-table">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Jumlah Halaman</th>
        <th>Deskripsi</th>
        <th>Stok</th>
    </tr>
    @foreach($latestBooks as $book)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $book->judul }}</td>
        <td>{{ $book->penulis }}</td>
        <td>{{ $book->penerbit }}</td>
        <td>{{ $book->halaman }}</td>
        <td>{{ $book->deskripsi }}</td>
        <td>{{ $book->stok }}</td>
    </tr>
    @endforeach
</table>

@endsection
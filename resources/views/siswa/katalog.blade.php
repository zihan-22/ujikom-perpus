@extends('layouts.siswa')

@section('content')
<h3>📖 Katalog Buku</h3>

<table>
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Halaman</th>
        <th>Deskripsi</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    @foreach ($books as $book)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $book->judul }}</td>
        <td>{{ $book->penulis }}</td>
        <td>{{ $book->penerbit }}</td>
        <td>{{ $book->halaman }}</td>
        <td>{{ $book->deskripsi }}</td>
        <td>{{ $book->stok }}</td>
        <td>
            @if ($book->stok > 0)
    <form action="{{ route('siswa.pinjam', $book->id) }}" method="POST" style="display:inline;">
        @csrf
        <button type="submit" class="btn">Pinjam</button>
    </form>
@else
    <span style="color:red;">Habis</span>
@endif
        </td>
    </tr>
    @endforeach
</table>
@endsection
@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">📄 Data Buku</h3>

    <form action="{{ route('admin.books.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                   placeholder="Cari buku..."
                   value="{{ request('search') }}">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
        + Tambah Buku
    </a>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Penulis</th> <!-- 🔥 TAMBAH -->
            <th>Penerbit</th> <!-- 🔥 TAMBAH -->
            <th>Kategori</th> <!-- 🔥 TAMBAH -->
            <th>Cover</th>
            <th>Halaman</th>
            <th>Deskripsi</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach ($books as $book)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <!-- JUDUL -->
            <td>{{ $book->judul }}</td>

            <!-- PENULIS -->
            <td>{{ $book->penulis ?? '-' }}</td>

            <!-- PENERBIT -->
            <td>{{ $book->penerbit ?? '-' }}</td>

            <!-- KATEGORI -->
            <td>{{ $book->kategori ?? '-' }}</td>

            <!-- COVER -->
            <td>
                @if($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}" width="60">
                @else
                    <span>Tidak ada</span>
                @endif
            </td>

            <!-- HALAMAN -->
            <td>{{ $book->halaman ?? '-' }}</td>

            <!-- DESKRIPSI -->
            <td>
                {{ Str::limit($book->deskripsi, 50) }}
            </td>

            <!-- STOK -->
            <td>{{ $book->stok }}</td>

            <!-- AKSI -->
            <td>
                <a href="{{ route('admin.books.show', $book->id) }}" class="btn btn-info">Detail</a>
                
                <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-edit">Edit</a>

                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-hapus">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection